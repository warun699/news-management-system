<?php
require __DIR__ . '/includes/news.php';

$pageTitle = 'Latest News';
$activePage = 'home';
$latest = latestArticles(null, 6);
$featured = $latest[0] ?? null;
$topStories = [];
foreach (['world', 'sports', 'tech'] as $slug) {
    $top = latestArticles($slug, 1);
    if ($top !== []) {
        $topStories[] = $top[0];
    }
}

require __DIR__ . '/includes/header.php';
breakingBanner($featured);
?>
<main id="main-content" class="container my-5">
    <section class="bg-white rounded shadow-sm p-4 mb-5">
        <?php if ($featured !== null): ?>
            <span class="badge text-bg-danger mb-3">TOP HEADLINE</span>
            <?php $featureImage = articleImage($featured); ?>
            <div class="row align-items-center g-4">
                <div class="<?= $featureImage !== null ? 'col-lg-7' : 'col-12' ?>">
                    <h1 class="display-5 fw-bold story-title"><?= e($featured['title']) ?></h1>
                    <?php articleMeta($featured); ?>
                    <p class="lead text-secondary story-summary"><?= e($featured['summary']) ?></p>
                    <a class="btn btn-primary" href="<?= e(articleUrl($featured)) ?>">Read More</a>
                </div>
                <?php if ($featureImage !== null): ?>
                    <div class="col-lg-5">
                        <img class="article-image rounded" src="<?= e($featureImage) ?>" alt="">
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <h1 class="display-5 fw-bold">Latest News</h1>
            <p class="lead text-secondary mb-0">There are no published articles yet. Check back soon.</p>
        <?php endif; ?>
    </section>

    <section class="mb-5" aria-labelledby="top-stories">
        <h2 id="top-stories" class="fw-bold border-bottom pb-2 mb-4">Top Stories</h2>
        <div class="row g-4">
            <?php foreach ($topStories as $story): ?>
                <div class="col-md-4"><?php articleCard($story); ?></div>
            <?php endforeach; ?>
            <?php if ($topStories === []): ?>
                <p class="text-secondary">Top stories will appear when articles are published.</p>
            <?php endif; ?>
        </div>
    </section>

    <section aria-labelledby="latest">
        <h2 id="latest" class="fw-bold border-bottom pb-2 mb-4">Latest News</h2>
        <div class="list-group shadow-sm">
            <?php storyList($latest, 'No published stories yet.'); ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
