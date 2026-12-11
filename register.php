<?php
require __DIR__ . '/includes/app.php';

$user = currentUser();
if ($user !== null) {
    redirect(dashboardUrl($user) ?? 'index.php');
}
$old = $_SESSION['registration_fields'] ?? [];
unset($_SESSION['registration_fields']);

$pageTitle = 'Register';
$activePage = 'register';
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="container my-5">
    <div class="account-form card shadow-sm mx-auto">
        <div class="card-body p-4 p-md-5">
            <h1 class="h2 fw-bold mb-4">Create an account</h1>
            <form action="register_process.php" method="post">
                <?php csrfField(); ?>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input id="username" class="form-control" name="username" maxlength="80"
                           value="<?= e($old['username'] ?? '') ?>" autocomplete="nickname" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" class="form-control" name="email" type="email" maxlength="254"
                           value="<?= e($old['email'] ?? '') ?>" autocomplete="email" required>
                </div>
                <div class="row">
                    <div class="col-sm mb-3">
                        <label for="phone" class="form-label">Phone number</label>
                        <input id="phone" class="form-control" name="phone" type="tel" maxlength="25"
                               value="<?= e($old['phone'] ?? '') ?>" autocomplete="tel" required>
                    </div>
                    <div class="col-sm mb-3">
                        <label for="city" class="form-label">City</label>
                        <input id="city" class="form-control" name="city" maxlength="100"
                               value="<?= e($old['city'] ?? '') ?>" autocomplete="address-level2" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" class="form-control" name="password" type="password" minlength="8"
                           maxlength="72" autocomplete="new-password" aria-describedby="password-help" required>
                    <div id="password-help" class="form-text">Use at least 8 characters.</div>
                </div>
                <div class="mb-4">
                    <label for="role" class="form-label">Account type</label>
                    <select id="role" class="form-select" name="role" aria-describedby="role-help" required>
                        <option value="">Choose an account type</option>
                        <option value="visitor" <?= ($old['role'] ?? '') === 'visitor' ? 'selected' : '' ?>>Visitor</option>
                        <option value="reporter" <?= ($old['role'] ?? '') === 'reporter' ? 'selected' : '' ?>>Media Reporter</option>
                    </select>
                    <div id="role-help" class="form-text">An administrator must approve reporter accounts.</div>
                </div>
                <button class="btn btn-primary w-100" type="submit">Register</button>
            </form>
            <p class="mt-4 mb-0">Already registered? <a href="login.php">Sign in</a>.</p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
