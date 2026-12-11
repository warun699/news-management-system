<?php
$navUser = empty($hideAccount) ? currentUser() : null;
$dashboard = $navUser === null ? null : dashboardUrl($navUser);
$activePage = $activePage ?? '';
$links = [
    'home' => ['index.php', 'Home'],
    'world' => ['category_page.php', 'World'],
    'sports' => ['sports_page.php', 'Sports'],
    'tech' => ['tech_page.php', 'Tech'],
];
if ($navUser === null) {
    $links['login'] = ['login.php', 'Login'];
    $links['register'] = ['register.php', 'Register'];
} elseif ($dashboard !== null) {
    $links['dashboard'] = [$dashboard, 'Dashboard'];
}
$notice = empty($hideAccount) ? takeFlash() : null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NEWS | <?= e($pageTitle) ?></title>
    <link href="assets/vendor/bootstrap-5.3.8/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/css/site.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<a class="visually-hidden-focusable px-3 py-2" href="#main-content">Skip to content</a>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">NEWS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav me-auto mb-3 mb-lg-0">
                <?php foreach ($links as $key => [$url, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $activePage === $key ? ' active' : '' ?>"
                           <?= $activePage === $key ? 'aria-current="page"' : '' ?>
                           href="<?= e($url) ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
                <?php if ($navUser !== null): ?>
                    <li class="nav-item">
                        <form method="post" action="logout.php">
                            <?php csrfField(); ?>
                            <button class="nav-link" type="submit">Logout</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
            <form class="d-flex gap-2 mb-3 mb-lg-0" action="search_results.php" method="get" role="search">
                <input class="form-control" type="search" name="q" maxlength="120"
                       placeholder="Search news" aria-label="Search news" value="<?= e($searchQuery ?? '') ?>">
                <button class="btn btn-outline-light" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>
<?php if ($notice !== null): ?>
    <div class="container pt-3">
        <div role="status" class="alert alert-<?= e($notice['type']) ?> mb-0"><?= e($notice['message']) ?></div>
    </div>
<?php endif; ?>
