<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_once '../includes/helpers.php';
require_role('user');

$user_id = $_SESSION['user_id'];

// Filter by status
$status_filter = sanitize($_GET['status'] ?? '');
$allowed = ['Applied', 'Under Review', 'Interview', 'Selected', 'Rejected'];
$where = "a.user_id = $user_id";
if ($status_filter && in_array($status_filter, $allowed)) {
    $sf = mysqli_real_escape_string($conn, $status_filter);
    $where .= " AND a.status = '$sf'";
}

$result = mysqli_query(
    $conn,
    "SELECT a.*, j.title, j.company_name, j.type, j.location
     FROM applications a
     JOIN jobs j ON a.job_id = j.id
     WHERE $where
     ORDER BY a.applied_at DESC"
);
$applications = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'My Applications';
include '../includes/header.php';

// status_badge() is defined in includes/helpers.php
?>

<div class="container">
    <h1 class="page-title">📋 My Applications</h1>

    <!-- Status Filter -->
    <div class="card" style="padding:14px;">
        <strong>Filter by Status: &nbsp;</strong>
        <a href="my_applications.php"
            class="btn btn-sm <?= !$status_filter ? 'btn-primary' : 'btn-secondary' ?>">All</a>
        &nbsp;
        <?php foreach ($allowed as $s): ?>
            <a href="?status=<?= urlencode($s) ?>"
                class="btn btn-sm <?= ($status_filter === $s ? 'btn-primary' : 'btn-secondary') ?>"
                style="margin-right:4px;margin-top:4px;">
                <?= $s ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Applications Table -->
    <div class="card">
        <?php if (empty($applications)): ?>
            <p class="text-muted text-center">
                <?= $status_filter ? "No applications with status \"$status_filter\"." : "You haven't applied to any jobs yet." ?>
                <a href="/jat_system/user/jobs.php">Browse Jobs →</a>
            </p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $i => $app): ?>
                            <tr>
                                <td>
                                    <?= $i + 1 ?>
                                </td>
                                <td><strong>
                                        <?= htmlspecialchars($app['title']) ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($app['company_name']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($app['type']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($app['location']) ?>
                                </td>
                                <td>
                                    <?= status_badge($app['status']) ?>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($app['applied_at'])) ?>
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