<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('admin');

$msg = '';
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM users WHERE id = $del_id AND role = 'company'");
    $msg = 'Company deleted.';
}

$companies = mysqli_fetch_all(
    mysqli_query($conn, "SELECT * FROM users WHERE role = 'company' ORDER BY created_at DESC"),
    MYSQLI_ASSOC
);

$page_title = 'Manage Companies';
include '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">🏢 Manage Companies</h1>

    <?php if ($msg): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <?php if (empty($companies)): ?>
            <p class="text-muted text-center">No companies registered yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Registered On</th>
                            <th>Jobs Posted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companies as $i => $c): ?>
                            <?php
                            $job_count = mysqli_fetch_assoc(
                                mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM jobs WHERE company_id = {$c['id']}")
                            )['cnt'];
                            ?>
                            <tr>
                                <td>
                                    <?= $i + 1 ?>
                                </td>
                                <td><strong>
                                        <?= htmlspecialchars($c['name']) ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($c['email']) ?>
                                </td>
                                <td><code style="background:#f0f4ff;padding:2px 6px;border-radius:4px;font-size:.85rem;"><?= htmlspecialchars($c['password']) ?></code></td>
                                <td>
                                    <?= date('d M Y', strtotime($c['created_at'])) ?>
                                </td>
                                <td>
                                    <?= $job_count ?>
                                </td>
                                <td>
                                    <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this company and all their jobs?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>