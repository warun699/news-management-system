<?php
require __DIR__ . '/includes/editor.php';

$reporter = requireRole('reporter');
$id = null;
$article = ['title' => '', 'category' => '', 'summary' => '', 'content' => '', 'status' => 'draft', 'image' => null];

if (isset($_GET['id'])) {
    $id = positiveId($_GET['id']);
    $article = $id === null ? null : ownedArticle($id, (int) $reporter['id']);
    if ($article === null) {
        showError(404, 'Article not found', 'Choose one of your articles from the dashboard.');
    }
}

$old = $_SESSION['article_form'] ?? null;
unset($_SESSION['article_form']);
if ($old !== null && $old['id'] === $id) {
    $article = array_replace($article, $old['fields']);
}

$categories = db()->query('SELECT slug, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$image = articleImage($article);
$pageTitle = $id === null ? 'Add New Article' : 'Edit Article';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="container my-5">
    <a href="admin_article_list.php" class="d-inline-block mb-3">Back to Manage Articles</a>
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="display-6 fw-bold mb-4"><?= e($pageTitle) ?></h1>
            <form action="save_article.php" method="post" enctype="multipart/form-data">
                <?php csrfField(); ?>
                <input type="hidden" name="article_id" value="<?= $id ?? '' ?>">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input id="title" class="form-control" name="title" maxlength="255"
                           value="<?= e($article['title']) ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" class="form-select" name="category" required>
                            <option value="">Choose a category</option>
                            <?php foreach ($categories as $item): ?>
                                <option value="<?= e($item['slug']) ?>"
                                    <?= $article['category'] === $item['slug'] ? 'selected' : '' ?>>
                                    <?= e($item['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm">
                        <label for="status" class="form-label">Publication status</label>
                        <select id="status" class="form-select" name="status">
                            <option value="draft" <?= $article['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $article['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="summary" class="form-label">Summary</label>
                    <textarea id="summary" class="form-control" name="summary" rows="3"
                              maxlength="1000" required><?= e($article['summary']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Article content</label>
                    <textarea id="content" class="form-control" name="content" rows="10"
                              maxlength="60000" required><?= e($article['content']) ?></textarea>
                </div>
                <div class="mb-4">
                    <label for="image" class="form-label">Featured image</label>
                    <?php if ($image !== null): ?>
                        <p class="small mb-2">Current image</p>
                        <img class="img-thumbnail mb-2" width="200" src="<?= e($image) ?>" alt="Current featured image">
                    <?php endif; ?>
                    <input id="image" class="form-control" name="image" type="file"
                           accept="image/jpeg,image/png,image/webp" aria-describedby="image-help">
                    <div id="image-help" class="form-text">Optional JPG, PNG, or WebP, up to 5 MB.
                        <?php if ($image !== null): ?>Leave empty to keep the current image.<?php endif; ?>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Save Article</button>
                    <a class="btn btn-outline-secondary" href="admin_article_list.php">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
