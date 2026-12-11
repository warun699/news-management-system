<?php
require __DIR__ . '/includes/news.php';

$pageTitle = 'Search Results';
$searchQuery = trim(inputText($_GET, 'q'));
$category = inputText($_GET, 'category');
$sort = inputText($_GET, 'sort') === 'latest' ? 'latest' : 'relevance';
$categories = db()->query('SELECT slug, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
if (!in_array($category, array_column($categories, 'slug'), true)) {
    $category = '';
}

$results = [];
$queryTooLong = mb_strlen($searchQuery) > 120;
if ($searchQuery !== '' && !$queryTooLong) {
    $match = likeTerm($searchQuery);
    $sql = PUBLIC_ARTICLES . " AND (a.title LIKE ? ESCAPE '!' OR a.content LIKE ? ESCAPE '!')";
    $params = [$match, $match];
    if ($category !== '') {
        $sql .= ' AND a.category = ?';
        $params[] = $category;
    }
    if ($sort === 'latest') {
        $sql .= LATEST_FIRST;
    } else {
        $sql .= " ORDER BY (a.title LIKE ? ESCAPE '!') DESC, public_date DESC, a.id DESC";
        $params[] = $match;
    }
    $results = db()->execute_query($sql, $params)->fetch_all(MYSQLI_ASSOC);
}

$count = count($results);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="container my-5">
    <h1 class="display-5 fw-bold mb-4">Search Results</h1>
    <form class="row g-3 align-items-end bg-white rounded shadow-sm p-3 mx-0 mb-4"
          action="search_results.php" method="get" aria-label="Filter search results">
        <div class="col-lg">
            <label for="search-query" class="form-label">Search news</label>
            <input id="search-query" class="form-control" type="search" name="q" maxlength="120"
                   value="<?= e($searchQuery) ?>">
        </div>
        <div class="col-sm col-lg-3">
            <label for="search-category" class="form-label">Category</label>
            <select id="search-category" class="form-select" name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $item): ?>
                    <option value="<?= e($item['slug']) ?>" <?= $category === $item['slug'] ? 'selected' : '' ?>>
                        <?= e($item['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm col-lg-2">
            <label for="search-sort" class="form-label">Sort by</label>
            <select id="search-sort" class="form-select" name="sort">
                <option value="relevance" <?= $sort === 'relevance' ? 'selected' : '' ?>>Most relevant</option>
                <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Latest</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <?php if ($queryTooLong): ?>
        <p class="alert alert-warning">Use 120 characters or fewer to search.</p>
    <?php elseif ($searchQuery === ''): ?>
        <p class="alert alert-light border">Enter a word or phrase to search published articles.</p>
    <?php else: ?>
        <p class="story-summary"><strong><?= $count ?> <?= $count === 1 ? 'result' : 'results' ?></strong>
            for “<?= e($searchQuery) ?>”</p>
        <?php if ($count === 0): ?>
            <p class="alert alert-light border">No published articles match this search. Try a different word or category.</p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($results as $article): ?>
            <div class="col-md-6 col-lg-4"><?php articleCard($article); ?></div>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
