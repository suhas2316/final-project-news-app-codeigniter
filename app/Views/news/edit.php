<section class="form-box">
    <h2><?= esc($title) ?></h2>

    <?= validation_list_errors() ?>

    <?= form_open('news/update/' . $news['id']) ?>

        <p>
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="<?= old('title', $news['title']) ?>" required>
        </p>

        <p>
            <label for="category">Category</label>
            <select name="category" id="category" required>
                <?php foreach (($categories ?? ['TECHNOLOGY', 'SCIENCE', 'GADGETS', 'SCI-TECH', 'HEALTH']) as $cat): ?>
                    <option value="<?= esc($cat) ?>" <?= old('category', $news['category'] ?? 'TECHNOLOGY') === $cat ? 'selected' : '' ?>>
                        <?= esc($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="image_url">Image URL (optional)</label>
            <input type="url" name="image_url" id="image_url" value="<?= old('image_url', $news['image_url'] ?? '') ?>" placeholder="https://example.com/image.jpg">
        </p>

        <p>
            <label for="body">Article Content</label>
            <textarea name="body" id="body" rows="6" required><?= old('body', $news['body']) ?></textarea>
        </p>

        <div class="form-actions">
            <button type="submit" class="btn-basic">UPDATE ARTICLE</button>
            <a href="<?= site_url('news/' . urlencode($news['slug'])) ?>" class="btn-basic">CANCEL</a>
        </div>

    <?= form_close() ?>
</section>
