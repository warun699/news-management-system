<?php
require __DIR__ . '/includes/editor.php';

$reporter = requireRole('reporter');
$articles = db()->execute_query(
    'SELECT a.id, a.title, a.status, a.created_at, a.published_at, c.name AS category_name
     FROM articles a JOIN categories c ON c.slug = a.category
     WHERE a.author_id = ? ORDER BY a.created_at DESC, a.id DESC',
    [(int) $reporter['id']]
)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manage Articles';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="display-6 fw-bold">Manage Articles</h1>
            <p class="text-secondary mb-0">Signed in as <?= e($reporter['username']) ?></p>
        </div>
        <a class="btn btn-primary" href="<?= e(articleFormUrl()) ?>">Add New Article</a>
    </div>

    <?php if ($articles === []): ?>
        <p class="bg-white rounded shadow-sm p-4">You have no articles yet. Choose Add New Article to get started.</p>
    <?php else: ?>
        <div class="table-responsive card shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Category</th>
                        <th scope="col">Status</th>
                        <th scope="col">Created</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <?php $published = $article['status'] === 'published'; ?>
                        <tr>
                            <th scope="row"><?= e($article['title']) ?></th>
                            <td><?= e($article['category_name']) ?></td>
                            <td><span class="badge <?= $published ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                <?= $published ? 'Published' : 'Draft' ?>
                            </span></td>
                            <td><?= e(articleDate($article['created_at'])) ?></td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="<?= e(articleFormUrl((int) $article['id'])) ?>">Edit</a>
                                    <?php if ($published): ?>
                                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(articleUrl($article)) ?>">View</a>
                                    <?php endif; ?>
                                    <form action="delete_article.php" method="post"
                                          data-confirm="Permanently delete this article?">
                                        <?php csrfField(); ?>
                                        <input type="hidden" name="article_id" value="<?= (int) $article['id'] ?>">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
