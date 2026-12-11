<?php
require __DIR__ . '/includes/editor.php';

$reporter = requireRole('reporter');
requirePost();
$id = positiveId($_POST['article_id'] ?? null);
if ($id === null) {
    showError(400, 'Invalid article', 'Return to your dashboard and choose an article.');
}

$authorId = (int) $reporter['id'];
$connection = db();
$connection->begin_transaction();
try {
    $article = ownedArticle($id, $authorId, true);
    if ($article === null) {
        $connection->rollback();
        showError(404, 'Article not found', 'Choose one of your articles from the dashboard.');
    }

    $connection->execute_query('DELETE FROM articles WHERE id = ? AND author_id = ?', [$id, $authorId]);
    $connection->commit();
} catch (Throwable $error) {
    $connection->rollback();
    throw $error;
}

removeUnusedUpload($article['image']);
flash('success', 'Article deleted.');
redirect('admin_article_list.php');
