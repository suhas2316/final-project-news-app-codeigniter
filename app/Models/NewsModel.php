<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table = 'news';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'slug',
        'category',
        'body',
        'image_url',
        'created_at',
    ];

    public function getNews($slug = false, ?string $search = null, ?string $category = null)
    {
        if ($slug !== false) {
            return $this->where('slug', $slug)->first();
        }

        $builder = $this->orderBy('id', 'DESC');

        if ($category !== null && trim($category) !== '' && strtoupper(trim($category)) !== 'ALL') {
            $builder->where('UPPER(category)', strtoupper(trim($category)));
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $builder->groupStart()
                ->like('title', $term)
                ->orLike('body', $term)
                ->orLike('category', $term)
                ->groupEnd();
        }

        return $builder->findAll();
    }

    public function createUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = url_title($title, '-', true);
        if ($baseSlug === '') {
            $baseSlug = 'article';
        }

        $slug    = $baseSlug;
        $counter = 2;

        while (true) {
            $query = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $query->where('id !=', $ignoreId);
            }
            if (! $query->first()) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
    }
}
