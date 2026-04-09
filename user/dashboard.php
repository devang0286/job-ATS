<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_once '../includes/helpers.php';
require_role('user');

$user_id = $_SESSION['user_id'];

// Count applications
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM applications WHERE user_id = $user_id");
$total = mysqli_fetch_assoc($res)['total'];

$res2 = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM applications WHERE user_id = $user_id AND status = 'Selected'");
$selected = mysqli_fetch_assoc($res2)['cnt'];

$res3 = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM applications WHERE user_id = $user_id AND status = 'Interview'");
$interview = mysqli_fetch_assoc($res3)['cnt'];

$res4 = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM applications WHERE user_id = $user_id AND status = 'Rejected'");
$rejected = mysqli_fetch_assoc($res4)['cnt'];

// Recent applications
$recent = mysqli_query(
    $conn,
    "SELECT a.*, j.title, j.company_name, j.type, j.location
     FROM applications a
     JOIN jobs j ON a.job_id = j.id
     WHERE a.user_id = $user_id
     ORDER BY a.applied_at DESC
     LIMIT 5"
);
$recent_apps = mysqli_fetch_all($recent, MYSQLI_ASSOC);

$page_title = 'My Dashboard';
include '../includes/header.php';

// status_badge() is defined in includes/helpers.php
?>

<div class="container">
    <h1 class="page-title">👋 Welcome,
        <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>!
    </h1>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-num">
                <?= $total ?>
            </div>
            <div class="stat-label">Total Applications</div>
        </div>
        <div class="stat-card green">
            <div class="stat-num">
                <?= $selected ?>
            </div>
            <div class="stat-label">Selected</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-num">
                <?= $interview ?>
            </div>
            <div class="stat-label">Interview Scheduled</div>
        </div>
        <div class="stat-card red">
            <div class="stat-num">
                <?= $rejected ?>
            </div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <strong>Quick Actions:</strong>
        &nbsp;
        <a href="/jat_system/user/jobs.php" class="btn btn-info btn-sm">Browse Jobs</a>
        &nbsp;
        <a href="/jat_system/user/my_applications.php" class="btn btn-secondary btn-sm">View All Applications</a>
    </div>

    <!-- Recent Applications -->
    <div class="card">
        <h3 style="margin-bottom:14px;color:#1a237e;">Recent Applications</h3>
        <?php if (empty($recent_apps)): ?>
            <p class="text-muted">You haven't applied to any jobs yet. <a href="/jat_system/user/jobs.php">Browse jobs</a>.
            </p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_apps as $app): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($app['title']) ?>
                                </td>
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