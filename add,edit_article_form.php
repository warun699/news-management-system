<?php
// Keep old bookmarks working after correcting the filename.
require __DIR__ . '/includes/app.php';

$id = positiveId($_GET['id'] ?? null);
if (isset($_GET['id']) && $id === null) {
    showError(404, 'Article not found', 'Choose one of your articles from the dashboard.');
}
redirect('add_edit_article_form.php' . ($id === null ? '' : '?id=' . $id), 302);
