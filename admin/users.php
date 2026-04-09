<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('admin');

// Delete user
$msg = '';
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    // Prevent admin from deleting themselves
    if ($del_id !== $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $del_id");
        $msg = 'User deleted.';
    } else {
        $msg = 'Cannot delete your own account.';
    }
}

$users = mysqli_fetch_all(
    mysqli_query($conn, "SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC"),
    MYSQLI_ASSOC
);

$page_title = 'Manage Users';
include '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">👤 Manage Job Seekers</h1>

    <?php if ($msg): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <?php if (empty($users)): ?>
            <p class="text-muted text-center">No job seekers registered yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Registered On</th>
                            <th>Applications</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $i => $u): ?>
                            <?php
                            $app_count = mysqli_fetch_assoc(
                                mysqli_query($conn, "SELECT COUNT(*) AS c FROM applications WHERE user_id = {$u['id']}")
                            )['c'];
                            ?>
                            <tr>
                                <td>
                                    <?= $i + 1 ?>
                                </td>
                                <td><strong>
                                        <?= htmlspecialchars($u['name']) ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($u['email']) ?>
                                </td>
                                <td><code
                                        style="background:#f0f4ff;padding:2px 6px;border-radius:4px;font-size:.85rem;"><?= htmlspecialchars($u['password']) ?></code>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($u['created_at'])) ?>
                                </td>
                                <td>
                                    <?= $app_count ?>
                                </td>
                                <td>
                                    <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this user and all their applications?')">Delete</a>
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