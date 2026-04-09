<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('company');

$company_id = $_SESSION['user_id'];

// Handle delete
if (isset($_GET['delete']) && intval($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $del = mysqli_prepare($conn, "DELETE FROM jobs WHERE id = ? AND company_id = ?");
    mysqli_stmt_bind_param($del, 'ii', $del_id, $company_id);
    mysqli_stmt_execute($del);
    header('Location: my_jobs.php?msg=deleted');
    exit;
}

$msg = $_GET['msg'] ?? '';

// Fetch all jobs by this company
$result = mysqli_query(
    $conn,
    "SELECT j.*, (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicant_count
     FROM jobs j WHERE j.company_id = $company_id
     ORDER BY j.created_at DESC"
);
$jobs = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'My Jobs';
include '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">📋 My Job Listings</h1>

    <?php if ($msg === 'deleted'): ?>
        <div class="alert alert-error">Job deleted successfully.</div>
    <?php endif; ?>

    <div style="margin-bottom:16px;">
        <a href="/jat_system/company/post_job.php" class="btn btn-success btn-sm">+ Post New Job</a>
    </div>

    <div class="card">
        <?php if (empty($jobs)): ?>
            <p class="text-muted text-center">
                You haven't posted any jobs yet.
                <a href="/jat_system/company/post_job.php">Post your first job →</a>
            </p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Job Title</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Applicants</th>
                            <th>Posted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $i => $job): ?>
                            <tr>
                                <td>
                                    <?= $i + 1 ?>
                                </td>
                                <td><strong>
                                        <?= htmlspecialchars($job['title']) ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($job['type']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($job['location']) ?>
                                </td>
                                <td>
                                    <a href="/jat_system/company/applicants.php?job_id=<?= $job['id'] ?>">
                                        <?= $job['applicant_count'] ?> applicant(s)
                                    </a>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($job['created_at'])) ?>
                                </td>
                                <td>
                                    <a href="/jat_system/company/applicants.php?job_id=<?= $job['id'] ?>"
                                        class="btn btn-info btn-sm">View</a>
                                    &nbsp;
                                    <a href="?delete=<?= $job['id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this job and all its applications?')">Delete</a>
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