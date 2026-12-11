<section class="welcome-section">
    <p class="eyebrow">YOUR DAILY TECHNOLOGY UPDATE</p>

    <h1>Stay informed.<br>Explore what is next.</h1>

    <p class="welcome-description">
        Discover the latest stories in technology, science,
        gadgets, health and innovation.
    </p>

    <a href="#latest-news" class="black-button">EXPLORE NEWS</a>
</section>

<section class="content-section" id="latest-news">

    <div class="section-heading">
        <div>
            <p class="eyebrow">RECENT UPDATES</p>
            <h2>Latest News</h2>
        </div>

        <a href="<?= site_url('news') ?>" class="text-link">
            VIEW ALL NEWS →
        </a>
    </div>

    <div class="news-grid">

        <?php if (! empty($news_list)): ?>

            <?php foreach ($news_list as $news): ?>

                <article class="news-card">
                    <p class="article-label">TECHNOLOGY / NEWS</p>

                    <h3><?= esc($news['title']) ?></h3>

                    <p class="article-excerpt">
                        <?= esc(substr(strip_tags($news['body']), 0, 150)) ?>...
                    </p>

                    <a href="<?= site_url('news/' . $news['slug']) ?>">
                        READ FULL ARTICLE →
                    </a>
                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No news articles available yet.</p>

        <?php endif; ?>

    </div>
</section>

<section class="manage-section">

    <div class="section-heading">
        <div>
            <p class="eyebrow">CONTENT MANAGEMENT</p>
            <h2>Manage Posts</h2>
        </div>

        <a href="<?= site_url('news/new') ?>" class="black-button">
            + ADD POST
        </a>
    </div>

    <div class="table-wrapper">
        <table class="posts-table">
            <thead>
                <tr>
                    <th>Sl No</th>
                    <th>Article Title</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (! empty($news_list)): ?>

                    <?php $i = 1; ?>

                    <?php foreach ($news_list as $news): ?>
                        <tr>
                            <td><?= $i++ ?></td>

                            <td>
                                <a class="post-title"
                                   href="<?= site_url('news/' . $news['slug']) ?>">
                                    <?= esc($news['title']) ?>
                                </a>
                            </td>

                            <td class="action-cell">
                                <a class="outline-button"
                                   href="<?= site_url('news/edit/' . $news['id']) ?>">
                                    EDIT
                                </a>

                                <form
                                    action="<?= site_url('news/delete/' . $news['id']) ?>"
                                    method="post"
                                    onsubmit="return confirm('Are you sure you want to delete this article?');">

                                    <?= csrf_field() ?>

                                    <button type="submit" class="outline-button">
                                        DELETE
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3">No posts available.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p class="table-note">
        Showing the latest <?= count($news_list) ?> articles.
    </p>

</section>
