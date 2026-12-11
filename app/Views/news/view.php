<article class="article-detail">
    <p class="article-meta">
        <?= esc($news['category'] ?? 'TECHNOLOGY') ?>
        <?php if (! empty($news['created_at'])): ?>
            &middot; <?= esc(date('j F Y', strtotime($news['created_at']))) ?>
        <?php endif; ?>
    </p>

    <h2><?= esc($news['title']) ?></h2>

    <?php if (! empty($news['image_url'])): ?>
        <div class="detail-image">
            <img src="<?= esc($news['image_url']) ?>" alt="<?= esc($news['title']) ?>">
        </div>
    <?php endif; ?>

    <div class="detail-body">
        <?= nl2br(esc($news['body'])) ?>
    </div>

    <div class="detail-actions">
        <a href="<?= site_url('news') ?>" class="btn-basic">BACK TO NEWS</a>

        <?php if (session()->get('isLoggedIn')): ?>
            <a href="<?= site_url('news/edit/' . $news['id']) ?>" class="btn-basic">EDIT</a>
            <form action="<?= site_url('news/delete/' . $news['id']) ?>" method="post" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this article?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn-basic">DELETE</button>
            </form>
        <?php endif; ?>
    </div>
</article>
