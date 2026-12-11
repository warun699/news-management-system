<?php
require __DIR__ . '/includes/app.php';
requirePost();

$email = trim(inputText($_POST, 'email'));
$password = $_POST['password'] ?? '';
$_SESSION['login_email'] = mb_substr($email, 0, 254);

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
    || !is_string($password) || $password === '' || strlen($password) > 4096 || str_contains($password, "\0")) {
    flash('danger', 'Enter a valid email address and password.');
    redirect('login.php');
}

$user = db()->execute_query(
    'SELECT id, password_hash, role, status FROM users WHERE email = ?',
    [$email]
)->fetch_assoc();

if ($user === null || !password_verify($password, $user['password_hash'])) {
    flash('danger', 'The email or password is incorrect.');
    redirect('login.php');
}

if ($user['status'] !== 'approved') {
    $message = $user['status'] === 'pending'
        ? 'Your reporter account is awaiting administrator approval.'
        : 'This account is unavailable.';
    flash('warning', $message);
    redirect('login.php');
}

session_regenerate_id(true);
$_SESSION = ['user_id' => (int) $user['id']];
flash('success', 'You are signed in.');
redirect(dashboardUrl($user) ?? 'index.php');
