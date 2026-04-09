<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('company');

$company_id = $_SESSION['user_id'];

// Stats
$r1 = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM jobs WHERE company_id = $company_id");
$total_jobs = mysqli_fetch_assoc($r1)['cnt'];

$r2 = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS cnt FROM applications a
     JOIN jobs j ON a.job_id = j.id
     WHERE j.company_id = $company_id"
);
$total_apps = mysqli_fetch_assoc($r2)['cnt'];

$r3 = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS cnt FROM applications a
     JOIN jobs j ON a.job_id = j.id
     WHERE j.company_id = $company_id AND a.status = 'Selected'"
);
$selected = mysqli_fetch_assoc($r3)['cnt'];

// Recent jobs
$recent = mysqli_query(
    $conn,
    "SELECT j.*, (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicant_count
     FROM jobs j WHERE j.company_id = $company_id
     ORDER BY j.created_at DESC LIMIT 5"
);
$recent_jobs = mysqli_fetch_all($recent, MYSQLI_ASSOC);

$page_title = 'Company Dashboard';
include '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">🏢 Company Dashboard</h1>
    <p class="text-muted mb-10">Welcome, <strong>
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Company') ?>
        </strong></p>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-num">
                <?= $total_jobs ?>
            </div>
            <div class="stat-label">Jobs Posted</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-num">
                <?= $total_apps ?>
            </div>
            <div class="stat-label">Total Applicants</div>
        </div>
        <div class="stat-card green">
            <div class="stat-num">
                <?= $selected ?>
            </div>
            <div class="stat-label">Selected Candidates</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <strong>Quick Actions: &nbsp;</strong>
        <a href="/jat_system/company/post_job.php" class="btn btn-success btn-sm">+ Post New Job</a>
        &nbsp;
        <a href="/jat_system/company/my_jobs.php" class="btn btn-info btn-sm">View All Jobs</a>
    </div>

    <!-- Recent Jobs -->
    <div class="card">
        <h3 style="color:#1a237e;margin-bottom:14px;">Recent Job Posts</h3>
        <?php if (empty($recent_jobs)): ?>
            <p class="text-muted">You haven't posted any jobs yet.
                <a href="/jat_system/company/post_job.php">Post your first job →</a>
            </p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Applicants</th>
                            <th>Posted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_jobs as $job): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($job['title']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($job['type']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($job['location']) ?>
                                </td>
                                <td>
                                    <?= $job['applicant_count'] ?>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($job['created_at'])) ?>
                                </td>
                                <td>
                                    <a href="/jat_system/company/applicants.php?job_id=<?= $job['id'] ?>"
                                        class="btn btn-info btn-sm">View Applicants</a>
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