<?php
$topic = inputText($_GET, 'topic');
if (!in_array($topic, $topics, true)) {
    $topic = '';
}

$activePage = $slug;
$categoryLink = categoryUrl($slug);
$stories = latestArticles($slug, 12, $topic);
$headline = $topic === '' ? ($stories[0] ?? null) : (latestArticles($slug, 1)[0] ?? null);
$featured = in_array($slug, ['sports', 'tech'], true) && $topic === '' ? $headline : null;
if ($featured !== null && count($stories) > 1) {
    array_shift($stories);
}
$trending = db()->execute_query(
    PUBLIC_ARTICLES . ' AND a.category = ? ORDER BY a.view_count DESC, public_date DESC, a.id DESC LIMIT 3',
    [$slug]
)->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/header.php';
?>
<header class="bg-white border-bottom py-5">
    <div class="container">
        <h1 class="display-4 fw-bold"><?= e($pageTitle) ?></h1>
        <p class="lead text-secondary mb-0"><?= e($description) ?></p>
    </div>
</header>
<?php breakingBanner($headline); ?>
<main id="main-content" class="container my-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <?php if ($featured !== null): ?>
                <section class="bg-white rounded shadow-sm p-4 mb-4" aria-labelledby="featured-story">
                    <p class="text-danger small fw-bold text-uppercase mb-2">Featured story</p>
                    <?php $image = articleImage($featured); ?>
                    <?php if ($image !== null): ?>
                        <img class="article-image rounded mb-3" src="<?= e($image) ?>" alt="">
                    <?php endif; ?>
                    <h2 id="featured-story" class="fw-bold story-title"><?= e($featured['title']) ?></h2>
                    <?php articleMeta($featured); ?>
                    <p class="text-secondary story-summary"><?= e($featured['summary']) ?></p>
                    <a class="btn btn-primary" href="<?= e(articleUrl($featured)) ?>">Read More</a>
                </section>
            <?php endif; ?>

            <section aria-labelledby="category-latest">
                <h2 id="category-latest" class="fw-bold border-bottom pb-2 mb-4"><?= e($latestHeading) ?></h2>
                <?php if ($topic !== ''): ?>
                    <p>Showing stories about <strong><?= e($topic) ?></strong>.
                        <a href="<?= e($categoryLink) ?>">Clear topic filter</a>
                    </p>
                <?php endif; ?>
                <?php foreach ($stories as $story): ?>
                    <div class="mb-4"><?php articleCard($story); ?></div>
                <?php endforeach; ?>
                <?php if ($stories === []): ?>
                    <div class="bg-white rounded shadow-sm text-secondary p-4">No published stories match this section yet.</div>
                <?php endif; ?>
            </section>
        </div>

        <aside class="col-lg-4">
            <section class="card shadow-sm mb-4" aria-labelledby="trending">
                <div class="card-header bg-dark text-white">
                    <h2 id="trending" class="h5 mb-0 py-1">Trending</h2>
                </div>
                <div class="list-group list-group-flush">
                    <?php storyList($trending, 'Trending stories will appear here.'); ?>
                </div>
            </section>
            <section class="card shadow-sm" aria-labelledby="topics">
                <div class="card-header bg-dark text-white">
                    <h2 id="topics" class="h5 mb-0 py-1">Topics</h2>
                </div>
                <div class="card-body d-flex flex-wrap gap-2">
                    <?php foreach ($topics as $item): ?>
                        <?php $separator = str_contains($categoryLink, '?') ? '&' : '?'; ?>
                        <a class="btn <?= $topic === $item ? 'btn-secondary' : 'btn-outline-secondary' ?>"
                           <?= $topic === $item ? 'aria-current="true"' : '' ?>
                           href="<?= e($categoryLink . $separator . 'topic=' . rawurlencode($item)) ?>"><?= e($item) ?></a>
                    <?php endforeach; ?>
                </div>
            </section>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
