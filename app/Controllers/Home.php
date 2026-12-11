<?php

namespace App\Controllers;

use App\Models\NewsModel;

class Home extends BaseController
{
    public function index()
    {
        $model    = new NewsModel();
        $search   = trim((string) $this->request->getGet('q'));
        $category = trim((string) $this->request->getGet('category'));

        $data = [
            'title'           => 'TECHNEWS',
            'news_list'       => $model->getNews(false, $search, $category),
            'search'          => $search,
            'active_category' => strtoupper($category),
        ];

        return view('templates/header', $data)
            . view('news/index', $data)
            . view('templates/footer');
    }
}
