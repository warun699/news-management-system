<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

const PUBLIC_ARTICLES = "
    SELECT a.id, a.category, a.title, a.summary, a.image, a.sample_key, a.published_at,
           COALESCE(a.published_at, a.created_at) AS public_date,
           c.name AS category_name, u.username AS author
    FROM articles a
    JOIN categories c ON c.slug = a.category
    JOIN users u ON u.id = a.author_id
    WHERE a.status = 'published'";

const LATEST_FIRST = ' ORDER BY public_date DESC, a.id DESC';

function articleUrl(array $article): string
{
    return 'article_page.php?id=' . (int) $article['id'];
}

function categoryUrl(string $slug): string
{
    return match ($slug) {
        'world' => 'category_page.php',
        'sports' => 'sports_page.php',
        'tech' => 'tech_page.php',
        default => 'category_page.php?category=' . rawurlencode($slug),
    };
}

function articleDate(string $date): string
{
    return date('M j, Y', strtotime($date));
}

function likeTerm(string $term): string
{
    // Treat wildcards typed into a search box as literal characters.
    return '%' . strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
}

function latestArticles(?string $category, int $limit, string $topic = ''): array
{
    $sql = PUBLIC_ARTICLES;
    $params = [];
    if ($category !== null) {
        $sql .= ' AND a.category = ?';
        $params[] = $category;
    }
    if ($topic !== '') {
        $sql .= " AND (a.title LIKE ? ESCAPE '!' OR a.content LIKE ? ESCAPE '!')";
        $params[] = likeTerm($topic);
        $params[] = likeTerm($topic);
    }
    $params[] = $limit;
    return db()->execute_query($sql . LATEST_FIRST . ' LIMIT ?', $params)->fetch_all(MYSQLI_ASSOC);
}

function uploadPath(?string $name): ?string
{
    // Only image basenames are allowed, including names saved by the old form.
    if ($name === null || !preg_match('/\A[a-z0-9_-]+\.(?:jpe?g|png|webp)\z/i', $name)) {
        return null;
    }
    return dirname(__DIR__) . '/uploads/' . $name;
}

function articleImage(array $article): ?string
{
    $path = uploadPath($article['image']);
    return $path !== null && is_file($path) ? 'media.php?id=' . (int) $article['id'] : null;
}

function articleMeta(array $article): void
{
    $badgeColors = ['world' => 'primary', 'sports' => 'success', 'tech' => 'info', 'environment' => 'secondary'];
    $badge = $badgeColors[$article['category']] ?? 'secondary';
    ?>
    <div class="d-flex flex-wrap gap-2 mb-2">
        <span class="badge text-bg-<?= e($badge) ?>"><?= e($article['category_name']) ?></span>
        <?php if ($article['sample_key'] !== null): ?>
            <span class="badge text-bg-light border">Sample content</span>
        <?php endif; ?>
    </div>
    <p class="small text-secondary mb-2"><?= e($article['author']) ?> &middot;
        <time datetime="<?= e(substr($article['public_date'], 0, 10)) ?>"><?= e(articleDate($article['public_date'])) ?></time>
    </p>
    <?php
}

function articleCard(array $article): void
{
    $image = articleImage($article);
    ?>
    <article class="card h-100 shadow-sm">
        <?php if ($image !== null): ?>
            <img class="card-img-top article-image" src="<?= e($image) ?>" alt="" loading="lazy">
        <?php endif; ?>
        <div class="card-body p-4 d-flex flex-column align-items-start">
            <?php articleMeta($article); ?>
            <h3 class="card-title h5 story-title"><?= e($article['title']) ?></h3>
            <p class="card-text text-secondary story-summary"><?= e($article['summary']) ?></p>
            <a class="btn btn-outline-primary btn-sm mt-auto" href="<?= e(articleUrl($article)) ?>"
               aria-label="<?= e('Read more about ' . $article['title']) ?>">Read More</a>
        </div>
    </article>
    <?php
}

function breakingBanner(?array $story): void
{
    ?>
    <div class="bg-danger text-white py-2">
        <div class="container">
            <strong class="me-2">BREAKING NEWS</strong>
            <?php if ($story !== null): ?>
                <a class="link-light story-title" href="<?= e(articleUrl($story)) ?>"><?= e($story['title']) ?></a>
                <?php if ($story['sample_key'] !== null): ?>
                    <span class="small ms-1">(Sample content)</span>
                <?php endif; ?>
            <?php else: ?>
                <span>No headlines yet. Check back soon.</span>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

function storyList(array $stories, string $emptyMessage): void
{
    if ($stories === []) {
        ?>
        <p class="list-group-item py-3 mb-0 text-secondary"><?= e($emptyMessage) ?></p>
        <?php
    }
    foreach ($stories as $story) {
        ?>
        <a class="list-group-item list-group-item-action p-3 story-title" href="<?= e(articleUrl($story)) ?>">
            <?= e($story['title']) ?>
            <?php if ($story['sample_key'] !== null): ?>
                <span class="badge text-bg-light border ms-1">Sample content</span>
            <?php endif; ?>
        </a>
        <?php
    }
}
