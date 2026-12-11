<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/db.php';
$email = $argv[1] ?? '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php tools/create_admin.php <registered-visitor-email>\n");
    exit(1);
}

try {
    db()->execute_query(
        "UPDATE users SET role = 'admin' WHERE email = ? AND role = 'visitor' AND status = 'approved'",
        [$email]
    );
    if (db()->affected_rows !== 1) {
        fwrite(STDERR, "No approved visitor account matches that email. Register a visitor first.\n");
        exit(1);
    }
} catch (mysqli_sql_exception) {
    fwrite(STDERR, "Database unavailable. Check the setup in README.md and try again.\n");
    exit(1);
}

echo "Administrator account is ready. Sign in with the password used at registration.\n";
