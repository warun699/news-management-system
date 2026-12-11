<?php
declare(strict_types=1);

require_once __DIR__ . '/news.php';

const ARTICLE_LIMITS = ['title' => 255, 'category' => 32, 'summary' => 1000, 'content' => 60000, 'status' => 9];
const IMAGE_LIMIT = 5 * 1024 * 1024;

function articleFormUrl(?int $id = null): string
{
    return 'add_edit_article_form.php' . ($id === null ? '' : '?id=' . $id);
}

function ownedArticle(int $id, int $authorId, bool $lock = false): ?array
{
    $sql = 'SELECT * FROM articles WHERE id = ? AND author_id = ?';
    return db()->execute_query($sql . ($lock ? ' FOR UPDATE' : ''), [$id, $authorId])->fetch_assoc();
}

function uploadedImage(array $upload): array
{
    $error = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        throw new InvalidArgumentException('Choose an image no larger than 5 MB.');
    }
    $source = $upload['tmp_name'] ?? null;
    if ($error !== UPLOAD_ERR_OK || !is_string($source) || !is_uploaded_file($source)) {
        throw new InvalidArgumentException('The image upload failed. Choose the file again.');
    }
    $size = filesize($source);
    if ($size === false || $size === 0 || $size > IMAGE_LIMIT) {
        throw new InvalidArgumentException('Choose a nonempty image no larger than 5 MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($source);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $dimensions = @getimagesize($source);
    if (!isset($extensions[$mime]) || $dimensions === false || $dimensions['mime'] !== $mime) {
        throw new InvalidArgumentException('Upload a valid JPG, PNG, or WebP image.');
    }
    if ($dimensions[0] < 1 || $dimensions[1] < 1 || $dimensions[0] > 10000 || $dimensions[1] > 10000) {
        throw new InvalidArgumentException('The image must be at most 10,000 pixels wide and high.');
    }
    return [$source, bin2hex(random_bytes(16)) . '.' . $extensions[$mime]];
}

function removeUnusedUpload(?string $name): void
{
    // Only clean up generated filenames, and retain any image used by another article.
    if ($name === null || !preg_match('/\A[a-f0-9]{32}\.(?:jpe?g|png|webp)\z/', $name)) {
        return;
    }
    $path = uploadPath($name);
    if (!is_file($path)) {
        return;
    }
    try {
        $reference = db()->execute_query('SELECT 1 FROM articles WHERE image = ? LIMIT 1', [$name])->fetch_row();
        if ($reference === null && !@unlink($path)) {
            error_log('Unable to remove unused article image ' . $name);
        }
    } catch (mysqli_sql_exception $error) {
        error_log('Unable to check unused article image ' . $name . ': ' . $error->getMessage());
    }
}
