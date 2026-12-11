<?php
require __DIR__ . '/includes/news.php';

$id = positiveId($_GET['id'] ?? null);
$viewer = currentUser();
$ownerId = $viewer !== null && $viewer['role'] === 'reporter' ? (int) $viewer['id'] : 0;
$article = $id === null ? null : db()->execute_query(
    "SELECT image FROM articles WHERE id = ? AND (status = 'published' OR author_id = ?)",
    [$id, $ownerId]
)->fetch_assoc();

$path = uploadPath($article['image'] ?? null);
$type = $path !== null && is_file($path) ? @getimagesize($path) : false;
$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
if ($type === false || !in_array($type['mime'], $allowedTypes, true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $type['mime']);
header('Cache-Control: private, no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
    readfile($path);
}
