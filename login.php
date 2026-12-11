<?php
require __DIR__ . '/includes/app.php';

$user = currentUser();
if ($user !== null) {
    redirect(dashboardUrl($user) ?? 'index.php');
}
$email = $_SESSION['login_email'] ?? '';
unset($_SESSION['login_email']);

$pageTitle = 'Login';
$activePage = 'login';
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="container my-5">
    <div class="account-form card shadow-sm mx-auto">
        <div class="card-body p-4 p-md-5">
            <h1 class="h2 fw-bold mb-4">Sign in to NEWS</h1>
            <form action="login_process.php" method="post">
                <?php csrfField(); ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" class="form-control" name="email" type="email" maxlength="254"
                           value="<?= e($email) ?>" autocomplete="username" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" class="form-control" name="password" type="password"
                           autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Sign In</button>
            </form>
            <p class="mt-4 mb-0">New to NEWS? <a href="register.php">Create an account</a>.</p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
