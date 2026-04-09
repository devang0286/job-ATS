<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_once '../includes/helpers.php';
require_role('admin');

// Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='user'"))['c'];
$total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='company'"))['c'];
$total_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM jobs"))['c'];
$total_apps = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM applications"))['c'];

// Recent applications
$recent = mysqli_query(
    $conn,
    "SELECT a.*, u.name AS seeker, j.title, j.company_name
     FROM applications a
     JOIN users u ON a.user_id = u.id
     JOIN jobs j ON a.job_id = j.id
     ORDER BY a.applied_at DESC LIMIT 8"
);
$recent_apps = mysqli_fetch_all($recent, MYSQLI_ASSOC);

$page_title = 'Admin Dashboard';
include '../includes/header.php';

// status_badge() is defined in includes/helpers.php
?>

<div class="container">
    <h1 class="page-title">🛡️ Admin Dashboard</h1>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-num">
                <?= $total_users ?>
            </div>
            <div class="stat-label">Job Seekers</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-num">
                <?= $total_companies ?>
            </div>
            <div class="stat-label">Companies</div>
        </div>
        <div class="stat-card green">
            <div class="stat-num">
                <?= $total_jobs ?>
            </div>
            <div class="stat-label">Total Jobs</div>
        </div>
        <div class="stat-card red">
            <div class="stat-num">
                <?= $total_apps ?>
            </div>
            <div class="stat-label">Applications</div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card">
        <strong>Manage: &nbsp;</strong>
        <a href="/jat_system/admin/users.php" class="btn btn-info btn-sm">👤 Users</a> &nbsp;
        <a href="/jat_system/admin/companies.php" class="btn btn-warning btn-sm">🏢 Companies</a> &nbsp;
        <a href="/jat_system/admin/jobs.php" class="btn btn-success btn-sm">💼 Jobs</a>
    </div>

    <!-- Recent Applications -->
    <div class="card">
        <h3 style="color:#1a237e;margin-bottom:14px;">Recent Applications (Latest 8)</h3>
        <?php if (empty($recent_apps)): ?>
            <p class="text-muted">No applications yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Job</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_apps as $app): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($app['seeker']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($app['title']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($app['company_name']) ?>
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