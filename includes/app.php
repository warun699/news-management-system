<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/db.php';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
$cookiePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
session_name('news_session');
session_set_cookie_params([
    'path' => $cookiePath,
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function inputText(array $source, string $field): string
{
    $value = $source[$field] ?? '';
    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? $value : '';
}

function positiveId(mixed $value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function redirect(string $path, int $status = 303): never
{
    header('Location: ' . $path, true, $status);
    exit;
}

function showError(int $status, string $title, string $message, bool $hideAccount = false): never
{
    http_response_code($status);
    $pageTitle = $title;
    require __DIR__ . '/header.php';
    ?>
    <main id="main-content" class="container my-5">
        <div class="bg-white rounded shadow-sm p-4">
            <h1 class="h2"><?= e($title) ?></h1>
            <p><?= e($message) ?></p>
            <a class="btn btn-primary" href="index.php">Back to Home</a>
        </div>
    </main>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}

set_exception_handler(static function (Throwable $error): void {
    error_log((string) $error);
    if ($error instanceof mysqli_sql_exception) {
        showError(503, 'News service unavailable', 'Please try again shortly.', true);
    }
    showError(500, 'Something went wrong', 'Please try again shortly.', true);
});

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function takeFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrfField(): void
{
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    ?>
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
    <?php
}

function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        showError(405, 'Method not allowed', 'Submit this action using its form.');
    }

    $sent = inputText($_POST, 'csrf_token');
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        showError(403, 'Form expired', 'Open the form again and retry the action.');
    }
}

// Recheck the account on each request so permission changes apply to active sessions.
function currentUser(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }

    $id = positiveId($_SESSION['user_id'] ?? null);
    $user = null;
    if ($id !== null) {
        $user = db()->execute_query(
            "SELECT id, username, role FROM users WHERE id = ? AND status = 'approved'",
            [$id]
        )->fetch_assoc();
        if ($user === null) {
            unset($_SESSION['user_id']);
        }
    }
    return $user;
}

function requireRole(string $role): array
{
    $user = currentUser();
    if ($user === null) {
        flash('warning', 'Please sign in to access that page.');
        redirect('login.php');
    }
    if ($user['role'] !== $role) {
        showError(403, 'Access denied', 'Your account does not have permission to access this page.');
    }
    return $user;
}

function dashboardUrl(array $user): ?string
{
    return match ($user['role']) {
        'reporter' => 'admin_article_list.php',
        'admin' => 'reporter_approvals.php',
        default => null,
    };
}
