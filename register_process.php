<?php
require __DIR__ . '/includes/app.php';
requirePost();

$limits = ['username' => 80, 'email' => 254, 'phone' => 25, 'city' => 100, 'role' => 8];
$fields = [];
foreach ($limits as $key => $limit) {
    $fields[$key] = trim(inputText($_POST, $key));
    $_SESSION['registration_fields'][$key] = mb_substr($fields[$key], 0, $limit);
}

['username' => $username, 'email' => $email, 'phone' => $phone, 'city' => $city, 'role' => $role] = $fields;
$password = inputText($_POST, 'password');
$phoneDigits = preg_replace('/[^0-9]/', '', $phone);

if ($username === '' || mb_strlen($username) > 80 || $city === '' || mb_strlen($city) > 100) {
    flash('danger', 'Enter a username of up to 80 characters and a city of up to 100 characters.');
    redirect('register.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    flash('danger', 'Enter a valid email address.');
    redirect('register.php');
}
if (strlen($phone) > 25 || !preg_match('/^\+?[0-9() .-]+$/D', $phone)
    || strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
    flash('danger', 'Enter a valid phone number with 7 to 15 digits.');
    redirect('register.php');
}
if (mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
    flash('danger', 'Choose a password of at least 8 characters and at most 72 UTF-8 bytes.');
    redirect('register.php');
}
if (!in_array($role, ['visitor', 'reporter'], true)) {
    flash('danger', 'Choose Visitor or Media Reporter.');
    redirect('register.php');
}

$status = $role === 'reporter' ? 'pending' : 'approved';
try {
    db()->execute_query(
        'INSERT INTO users (username, email, phone, city, password_hash, role, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$username, $email, $phone, $city, password_hash($password, PASSWORD_DEFAULT), $role, $status]
    );
} catch (mysqli_sql_exception $error) {
    if ($error->getCode() !== 1062) {
        throw $error;
    }
    flash('danger', 'That username or email is already registered.');
    redirect('register.php');
}

unset($_SESSION['registration_fields']);
$_SESSION['login_email'] = $email;
$message = $role === 'reporter'
    ? 'Registration complete. You can sign in after an administrator approves your account.'
    : 'Registration complete. You can now sign in.';
flash('success', $message);
redirect('login.php');
