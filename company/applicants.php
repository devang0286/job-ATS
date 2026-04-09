<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_once '../includes/helpers.php';
require_role('company');

$company_id = $_SESSION['user_id'];
$job_id = intval($_GET['job_id'] ?? 0);

if (!$job_id) {
    header('Location: /jat_system/company/my_jobs.php');
    exit;
}

// Verify the job belongs to this company
$chk = mysqli_prepare($conn, "SELECT * FROM jobs WHERE id = ? AND company_id = ?");
mysqli_stmt_bind_param($chk, 'ii', $job_id, $company_id);
mysqli_stmt_execute($chk);
$job_res = mysqli_stmt_get_result($chk);
$job = mysqli_fetch_assoc($job_res);

if (!$job) {
    header('Location: /jat_system/company/my_jobs.php');
    exit;
}

$success = '';
$error = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $app_id = intval($_POST['app_id'] ?? 0);
    $new_status = sanitize($_POST['status'] ?? '');
    $allowed = ['Applied', 'Under Review', 'Interview', 'Selected', 'Rejected'];

    if ($app_id && in_array($new_status, $allowed)) {
        $upd = mysqli_prepare($conn, "UPDATE applications SET status = ? WHERE id = ? AND job_id = ?");
        mysqli_stmt_bind_param($upd, 'sii', $new_status, $app_id, $job_id);
        if (mysqli_stmt_execute($upd)) {
            $success = "Application status updated to \"$new_status\".";
        } else {
            $error = "Failed to update status.";
        }
    } else {
        $error = "Invalid status or application.";
    }
}

// Fetch applicants for this job
$result = mysqli_query(
    $conn,
    "SELECT a.*, u.name AS applicant_name, u.email AS applicant_email
     FROM applications a
     JOIN users u ON a.user_id = u.id
     WHERE a.job_id = $job_id
     ORDER BY a.applied_at DESC"
);
$applicants = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Applicants - ' . $job['title'];
include '../includes/header.php';

// status_badge() is defined in includes/helpers.php
$statuses = ['Applied', 'Under Review', 'Interview', 'Selected', 'Rejected'];
?>

<div class="container">
    <h1 class="page-title">👥 Applicants for:
        <?= htmlspecialchars($job['title']) ?>
    </h1>
    <p class="text-muted mb-10">📍
        <?= htmlspecialchars($job['location']) ?> |
        <?= htmlspecialchars($job['type']) ?>
    </p>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <a href="/jat_system/company/my_jobs.php" class="btn btn-secondary btn-sm" style="margin-bottom:16px;">← Back to My
        Jobs</a>

    <div class="card">
        <?php if (empty($applicants)): ?>
            <p class="text-muted text-center">No applicants yet for this job.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Applicant Name</th>
                            <th>Email</th>
                            <th>Resume</th>
                            <th>Current Status</th>
                            <th>Applied On</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applicants as $i => $app): ?>
                            <tr>
                                <td>
                                    <?= $i + 1 ?>
                                </td>
                                <td><strong>
                                        <?= htmlspecialchars($app['applicant_name']) ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($app['applicant_email']) ?>
                                </td>
                                <td>
                                    <?php if (!empty($app['resume_path'])): ?>
                                        <a href="/jat_system/<?= htmlspecialchars($app['resume_path']) ?>" target="_blank"
                                            class="btn btn-secondary btn-sm" style="font-size:.8rem;padding:4px 10px;">
                                            📄 View Resume
                                        </a>
                                    <?php else: ?>
                                        <span style="color:#aaa;font-size:.85rem;">No Resume</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= status_badge($app['status']) ?>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($app['applied_at'])) ?>
                                </td>
                                <td>
                                    <form method="POST" style="display:flex;gap:6px;align-items:center;">
                                        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                        <select name="status"
                                            style="padding:5px 8px;border:1px solid #ccc;border-radius:4px;font-size:.85rem;">
                                            <?php foreach ($statuses as $s): ?>
                                                <option value="<?= $s ?>" <?= ($app['status'] === $s ? 'selected' : '') ?>>
                                                    <?= $s ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-warning btn-sm">Update</button>
                                    </form>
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