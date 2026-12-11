<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    private const CATEGORIES = ['TECHNOLOGY', 'SCIENCE', 'GADGETS', 'SCI-TECH', 'HEALTH'];

    public function index()
    {
        $model    = model(NewsModel::class);
        $search   = trim((string) $this->request->getGet('q'));
        $category = trim((string) $this->request->getGet('category'));

        $data = [
            'news_list'       => $model->getNews(false, $search, $category),
            'title'           => 'TECHNEWS',
            'search'          => $search,
            'active_category' => strtoupper($category),
        ];

        return view('templates/header', $data)
            . view('news/index', $data)
            . view('templates/footer');
    }

    public function show($slug = null)
    {
        $model = new NewsModel();
        $news = $model->getNews($slug);

        if (! $news) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $news['title'],
            'news' => $news
        ];

        return view('templates/header', $data)
            . view('news/view', $data)
            . view('templates/footer');
    }

    public function new()
    {
        helper('form');

        $data = [
            'title'      => 'Post Article',
            'categories' => self::CATEGORIES,
        ];

        return view('templates/header', $data)
            . view('news/create', $data)
            . view('templates/footer');
    }

    public function create()
    {
        helper(['form', 'url']);

        $data = $this->request->getPost(['title', 'category', 'image_url', 'body']);

        if (! $this->validateData($data, [
            'title'     => 'required|min_length[3]|max_length[128]',
            'category'  => 'required|in_list[TECHNOLOGY,SCIENCE,GADGETS,SCI-TECH,HEALTH]',
            'image_url' => 'permit_empty|valid_url|max_length[1000]',
            'body'      => 'required|min_length[10]|max_length[5000]',
        ])) {
            return $this->new();
        }

        $post  = $this->validator->getValidated();
        $model = new NewsModel();

        $model->save([
            'title'      => trim($post['title']),
            'slug'       => $model->createUniqueSlug($post['title']),
            'category'   => strtoupper($post['category']),
            'image_url'  => trim((string) ($post['image_url'] ?? '')),
            'body'       => trim($post['body']),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/news')->with('message', 'Article published.');
    }

    public function edit($id)
    {
        helper('form');

        $model = new NewsModel();
        $news = $model->find($id);

        if (! $news) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'      => 'Edit Article',
            'news'       => $news,
            'categories' => self::CATEGORIES,
        ];

        return view('templates/header', $data)
            . view('news/edit', $data)
            . view('templates/footer');
    }

    public function update($id)
    {
        helper(['form', 'url']);

        $model = new NewsModel();
        $news = $model->find($id);

        if (! $news) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = $this->request->getPost(['title', 'category', 'image_url', 'body']);

        if (! $this->validateData($data, [
            'title'     => 'required|min_length[3]|max_length[128]',
            'category'  => 'required|in_list[TECHNOLOGY,SCIENCE,GADGETS,SCI-TECH,HEALTH]',
            'image_url' => 'permit_empty|valid_url|max_length[1000]',
            'body'      => 'required|min_length[10]|max_length[5000]',
        ])) {
            return redirect()->back()->withInput();
        }

        $post = $this->validator->getValidated();

        $model->update($id, [
            'title'     => trim($post['title']),
            'slug'      => $model->createUniqueSlug($post['title'], (int) $id),
            'category'  => strtoupper($post['category']),
            'image_url' => trim((string) ($post['image_url'] ?? '')),
            'body'      => trim($post['body']),
        ]);

        return redirect()->to('/news')->with('message', 'Article updated.');
    }

    public function delete($id)
    {
        $model = new NewsModel();

        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->delete($id);

        return redirect()->to('/news')->with('message', 'Article deleted.');
    }
}
