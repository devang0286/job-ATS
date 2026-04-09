<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('admin');

$msg = '';
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM jobs WHERE id = $del_id");
    $msg = 'Job deleted.';
}

$jobs = mysqli_fetch_all(
    mysqli_query(
        $conn,
        "SELECT j.*, u.email AS company_email,
                (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS app_count
         FROM jobs j
         JOIN users u ON j.company_id = u.id
         ORDER BY j.created_at DESC"
    ),
    MYSQLI_ASSOC
);

$page_title = 'Manage Jobs';
include '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">💼 Manage All Jobs</h1>

    <?php if ($msg): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <?php if (empty($jobs)): ?>
            <p class="text-muted text-center">No jobs posted yet.</p>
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
                            <th>Applicants</th>
                            <th>Posted</th>
                            <th>Action</th>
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
                                    <?= htmlspecialchars($job['company_name']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($job['type']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($job['location']) ?>
                                </td>
                                <td>
                                    <?= $job['app_count'] ?>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($job['created_at'])) ?>
                                </td>
                                <td>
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