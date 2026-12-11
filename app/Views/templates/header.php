<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'TECHNEWS') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<div class="page-wrapper">
    <header class="site-header">
        <a href="<?= site_url('/') ?>" class="logo">TECHNEWS</a>

        <div class="header-actions">
            <?php if (session()->get('isLoggedIn')): ?>
                <span class="user-greeting">Welcome, <strong><?= esc(session()->get('user_name')) ?></strong></span>
                <a href="<?= site_url('logout') ?>" class="btn-basic">LOGOUT</a>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="btn-basic">LOGIN</a>
                <a href="<?= site_url('register') ?>" class="btn-basic">CREATE ACCOUNT</a>
            <?php endif; ?>

            <a href="<?= site_url('news/new') ?>" class="btn-basic">POST ARTICLE</a>

            <form action="<?= site_url('news') ?>" method="get" class="search-form">
                <?php if (! empty($active_category)): ?>
                    <input type="hidden" name="category" value="<?= esc($active_category) ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?= esc($search ?? '') ?>" placeholder="Search articles..." aria-label="Search articles">
                <button type="submit" class="btn-basic">SEARCH</button>
            </form>
        </div>
    </header>

    <nav class="category-bar" aria-label="Categories">
        <?php
        $navCategories = ['SCI-TECH', 'SCIENCE', 'TECHNOLOGY', 'HEALTH', 'GADGETS'];
        $currentCat    = strtoupper((string) ($active_category ?? ''));
        ?>
        <a href="<?= site_url('news') ?>" class="<?= $currentCat === '' ? 'active-cat' : '' ?>">ALL</a>
        <?php foreach ($navCategories as $cat): ?>
            <span class="cat-sep">/</span>
            <a href="<?= site_url('news?category=' . urlencode($cat)) ?>" class="<?= $currentCat === $cat ? 'active-cat' : '' ?>">
                <?= esc($cat) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <main class="main-container">
        <?php if (session()->getFlashdata('success')): ?>
            <p class="flash-msg flash-success"><?= esc(session()->getFlashdata('success')) ?></p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="flash-msg flash-error"><?= esc(session()->getFlashdata('error')) ?></p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('message')): ?>
            <p class="flash-msg flash-success"><?= esc(session()->getFlashdata('message')) ?></p>
        <?php endif; ?>
