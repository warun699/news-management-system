<?php
require __DIR__ . '/includes/editor.php';

$reporter = requireRole('reporter');
requirePost();
$authorId = (int) $reporter['id'];
$submittedId = $_POST['article_id'] ?? '';
$id = positiveId($submittedId);
if ($submittedId !== '' && $id === null) {
    showError(400, 'Invalid article', 'Return to your dashboard and choose an article.');
}
if ($id !== null && ownedArticle($id, $authorId) === null) {
    showError(404, 'Article not found', 'Choose one of your articles from the dashboard.');
}

$fields = [];
$old = [];
$invalidLength = false;
foreach (ARTICLE_LIMITS as $key => $limit) {
    $value = trim(inputText($_POST, $key));
    $fields[$key] = $value;
    $old[$key] = mb_substr($value, 0, $limit);
    if ($value === '' || mb_strlen($value) > $limit) {
        $invalidLength = true;
    }
}
$_SESSION['article_form'] = ['id' => $id, 'fields' => $old];

['title' => $title, 'category' => $category, 'summary' => $summary, 'content' => $content, 'status' => $status] = $fields;
if ($invalidLength || !in_array($status, ['draft', 'published'], true)) {
    flash('danger', 'Enter a title, summary, and article within the form limits, then select a category and status.');
    redirect(articleFormUrl($id));
}

$connection = db();
if ($connection->execute_query('SELECT slug FROM categories WHERE slug = ?', [$category])->fetch_row() === null) {
    flash('danger', 'Choose an available article category.');
    redirect(articleFormUrl($id));
}

try {
    [$source, $newImage] = uploadedImage($_FILES['image'] ?? []);
} catch (InvalidArgumentException $error) {
    flash('danger', $error->getMessage());
    redirect(articleFormUrl($id));
}

$oldImage = null;
$movedPath = null;
$connection->begin_transaction();
try {
    if ($id !== null) {
        $existing = ownedArticle($id, $authorId, true);
        if ($existing === null) {
            $connection->rollback();
            showError(404, 'Article not found', 'Choose one of your articles from the dashboard.');
        }
        $oldImage = $existing['image'];
    }

    if ($source !== null) {
        $destination = uploadPath($newImage);
        if (!is_dir(dirname($destination)) || !@move_uploaded_file($source, $destination)) {
            $connection->rollback();
            flash('danger', 'The server could not save that image. Check that the uploads folder is writable and try again.');
            redirect(articleFormUrl($id));
        }
        $movedPath = $destination;
    }

    $image = $newImage ?? $oldImage;
    if ($id === null) {
        $connection->execute_query(
            "INSERT INTO articles (title, category, summary, content, image, status, author_id, published_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, IF(? = 'published', CURRENT_TIMESTAMP, NULL))",
            [$title, $category, $summary, $content, $image, $status, $authorId, $status]
        );
    } else {
        $connection->execute_query(
            "UPDATE articles SET title = ?, category = ?, summary = ?, content = ?, image = ?,
             published_at = IF(? = 'published', COALESCE(published_at, CURRENT_TIMESTAMP), NULL), status = ?
             WHERE id = ? AND author_id = ?",
            [$title, $category, $summary, $content, $image, $status, $status, $id, $authorId]
        );
    }
    $connection->commit();
} catch (Throwable $error) {
    if ($connection->rollback() && $movedPath !== null) {
        @unlink($movedPath);
    }
    throw $error;
}

if ($newImage !== null) {
    removeUnusedUpload($oldImage);
}
unset($_SESSION['article_form']);
flash('success', $status === 'published' ? 'Article published.' : 'Draft saved.');
redirect('admin_article_list.php');
