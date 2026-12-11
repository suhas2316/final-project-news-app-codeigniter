<?php
$hasFilter = ! empty($search) || ! empty($active_category);
?>

<?php if ($hasFilter): ?>
    <div class="filter-status">
        <span>
            Showing articles
            <?php if (! empty($active_category)): ?>
                in <strong><?= esc($active_category) ?></strong>
            <?php endif; ?>
            <?php if (! empty($search)): ?>
                matching "<strong><?= esc($search) ?></strong>"
            <?php endif; ?>
        </span>
        <a href="<?= site_url('news') ?>" class="btn-basic">CLEAR</a>
    </div>
<?php endif; ?>

<?php if (! empty($news_list)): ?>

    <?php if (! $hasFilter): ?>
        <?php $headline = $news_list[0]; ?>
        <section class="headline-section">
            <h2 class="section-title">HEADLINE</h2>

            <div class="headline-box">
                <div class="headline-image">
                    <?php if (! empty($headline['image_url'])): ?>
                        <img src="<?= esc($headline['image_url']) ?>" alt="<?= esc($headline['title']) ?>">
                    <?php else: ?>
                        <div class="image-placeholder">TECHNEWS</div>
                    <?php endif; ?>
                </div>

                <div class="headline-content">
                    <p class="article-date">
                        <?= ! empty($headline['created_at']) ? esc(date('j F Y', strtotime($headline['created_at']))) : esc(date('j F Y')) ?>
                    </p>
                    <p class="article-meta">
                        <?= esc($headline['category'] ?? 'TECHNOLOGY') ?> &middot; Sample article
                    </p>
                    <h3><?= esc($headline['title']) ?></h3>
                    <p class="headline-body"><?= esc($headline['body']) ?></p>
                    <a href="<?= site_url('news/' . urlencode($headline['slug'])) ?>" class="btn-basic">READ MORE</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="recommendations-section">
        <h2 class="section-title"><?= $hasFilter ? 'Search Results' : 'Recommendations' ?></h2>

        <div class="cards-grid">
            <?php foreach ($news_list as $news_item): ?>
                <article class="news-card">
                    <div class="card-image">
                        <?php if (! empty($news_item['image_url'])): ?>
                            <img src="<?= esc($news_item['image_url']) ?>" alt="<?= esc($news_item['title']) ?>">
                        <?php else: ?>
                            <div class="image-placeholder">TECHNEWS</div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body">
                        <p class="article-meta">
                            <?= esc($news_item['category'] ?? 'TECHNOLOGY') ?> &middot; Sample article
                        </p>
                        <h3><?= esc($news_item['title']) ?></h3>
                        <p class="card-excerpt">
                            <?= esc(mb_strimwidth(strip_tags($news_item['body']), 0, 160, '...')) ?>
                        </p>
                        <a href="<?= site_url('news/' . urlencode($news_item['slug'])) ?>" class="btn-basic">READ MORE</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

<?php else: ?>

    <section class="empty-state">
        <h2>No Articles Found</h2>
        <p>No matching articles were found. Try another search or post a new article.</p>
        <p>
            <a href="<?= site_url('news') ?>" class="btn-basic">VIEW ALL</a>
            <a href="<?= site_url('news/new') ?>" class="btn-basic">POST ARTICLE</a>
        </p>
    </section>

<?php endif; ?>
