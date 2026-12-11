<?php
require __DIR__ . '/includes/news.php';

$id = positiveId($_GET['id'] ?? null);
$article = $id === null ? null : db()->execute_query(
    "SELECT a.*, c.name AS category_name, u.username AS author,
            COALESCE(a.published_at, a.created_at) AS public_date
     FROM articles a
     JOIN categories c ON c.slug = a.category
     JOIN users u ON u.id = a.author_id
     WHERE a.id = ? AND a.status = 'published'",
    [$id]
)->fetch_assoc();

if ($article === null) {
    showError(404, 'Article not found', 'This story is unavailable. Browse the latest published news from the homepage.');
}

// A headline's view count determines its place in the category's Trending list.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    db()->execute_query(
        "UPDATE articles SET view_count = view_count + 1
         WHERE id = ? AND status = 'published' AND view_count < 4294967295",
        [$id]
    );
}

$pageTitle = $article['title'];
$image = articleImage($article);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="container my-5">
    <nav aria-label="Article breadcrumb" class="mb-3">
        <a href="<?= e(categoryUrl($article['category'])) ?>">Back to <?= e($article['category_name']) ?> News</a>
    </nav>
    <article class="bg-white rounded shadow-sm p-4 p-md-5">
        <h1 class="display-5 fw-bold story-title"><?= e($article['title']) ?></h1>
        <?php articleMeta($article); ?>
        <p class="lead text-secondary story-summary"><?= e($article['summary']) ?></p>
        <?php if ($image !== null): ?>
            <img class="article-detail-image rounded mb-4" src="<?= e($image) ?>" alt="">
        <?php endif; ?>
        <div class="article-copy fs-5"><?= e($article['content']) ?></div>
    </article>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
