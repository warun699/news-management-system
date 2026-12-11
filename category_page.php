<?php
require __DIR__ . '/includes/news.php';

$requested = inputText($_GET, 'category');
if (in_array($requested, ['sports', 'tech'], true)) {
    $topic = inputText($_GET, 'topic');
    $suffix = $topic === '' ? '' : '?topic=' . rawurlencode($topic);
    redirect(categoryUrl($requested) . $suffix, 302);
}

if ($requested === 'environment') {
    $slug = 'environment';
    $pageTitle = 'Environment News';
    $description = 'Stories about climate, conservation and the natural world';
    $latestHeading = 'Latest Environment Stories';
    $topics = ['Climate', 'Conservation', 'Water'];
} elseif ($requested === '' || $requested === 'world') {
    $slug = 'world';
    $pageTitle = 'World News';
    $description = 'The latest stories from around the globe';
    $latestHeading = 'Latest World Stories';
    $topics = ['Politics', 'Climate', 'Conflict'];
} else {
    showError(404, 'Category not found', 'Choose a news category from the navigation.');
}

require __DIR__ . '/includes/category.php';
