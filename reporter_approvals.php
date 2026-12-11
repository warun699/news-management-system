<?php
require __DIR__ . '/includes/app.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $id = positiveId($_POST['reporter_id'] ?? null);
    if ($id === null) {
        showError(400, 'Invalid reporter', 'Choose a reporter from the approval list.');
    }

    db()->execute_query(
        "UPDATE users SET status = 'approved' WHERE id = ? AND role = 'reporter' AND status = 'pending'",
        [$id]
    );
    if (db()->affected_rows === 1) {
        flash('success', 'Reporter approved.');
    } else {
        flash('warning', 'That reporter is no longer awaiting approval.');
    }
    redirect('reporter_approvals.php');
}

$reporters = db()->query(
    "SELECT id, username, email, city, created_at FROM users
     WHERE role = 'reporter' AND status = 'pending' ORDER BY created_at, id"
)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Reporter Approvals';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="container my-5">
    <h1 class="display-6 fw-bold">Reporter Approvals</h1>
    <p class="text-secondary mb-4">Approve pending reporters so they can sign in and start publishing.</p>
    <?php if ($reporters === []): ?>
        <p class="bg-white rounded shadow-sm p-4">There are no reporters awaiting approval.</p>
    <?php else: ?>
        <div class="table-responsive card shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Reporter</th>
                        <th scope="col">Email</th>
                        <th scope="col">City</th>
                        <th scope="col">Registered</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reporters as $reporter): ?>
                        <tr>
                            <td><?= e($reporter['username']) ?></td>
                            <td><?= e($reporter['email']) ?></td>
                            <td><?= e($reporter['city']) ?></td>
                            <td><?= e(substr($reporter['created_at'], 0, 10)) ?></td>
                            <td>
                                <form action="reporter_approvals.php" method="post">
                                    <?php csrfField(); ?>
                                    <input type="hidden" name="reporter_id" value="<?= (int) $reporter['id'] ?>">
                                    <button class="btn btn-sm btn-primary" type="submit">Approve</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
