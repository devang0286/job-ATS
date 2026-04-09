<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('user');

$user_id = $_SESSION['user_id'];
$job_id = intval($_GET['job_id'] ?? 0);
$error = '';
$success = '';

if (!$job_id) {
    header('Location: /jat_system/user/jobs.php');
    exit;
}

// Fetch job details
$stmt = mysqli_prepare($conn, "SELECT * FROM jobs WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $job_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$job = mysqli_fetch_assoc($result);

if (!$job) {
    header('Location: /jat_system/user/jobs.php');
    exit;
}

// Check if already applied
$chk = mysqli_prepare($conn, "SELECT id FROM applications WHERE user_id = ? AND job_id = ?");
mysqli_stmt_bind_param($chk, 'ii', $user_id, $job_id);
mysqli_stmt_execute($chk);
$already = mysqli_num_rows(mysqli_stmt_get_result($chk)) > 0;

// Handle application submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already) {
    $resume_path = null;

    // Handle PDF resume upload
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $file_tmp  = $_FILES['resume']['tmp_name'];
        $file_name = $_FILES['resume']['name'];
        $file_size = $_FILES['resume']['size'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validate: PDF only, max 5 MB
        if ($file_ext !== 'pdf') {
            $error = "Only PDF files are allowed for your resume.";
        } elseif ($file_size > 5 * 1024 * 1024) {
            $error = "Resume file must be smaller than 5 MB.";
        } else {
            // Create upload directory if it doesn't exist
            $upload_dir = dirname(__DIR__) . '/uploads/resumes/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            // Save with a unique filename
            $new_name = 'resume_' . $user_id . '_' . $job_id . '_' . time() . '.pdf';
            $dest = $upload_dir . $new_name;
            if (!move_uploaded_file($file_tmp, $dest)) {
                $error = "Failed to upload resume. Please try again.";
            } else {
                $resume_path = 'uploads/resumes/' . $new_name;
            }
        }
    }

    // Only insert if no error
    if (!$error) {
        $ins = mysqli_prepare($conn, "INSERT INTO applications (user_id, job_id, status, resume_path) VALUES (?, ?, 'Applied', ?)");
        mysqli_stmt_bind_param($ins, 'iis', $user_id, $job_id, $resume_path);
        if (mysqli_stmt_execute($ins)) {
            $success = "Application submitted successfully! You can track its status in My Applications.";
            $already = true;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

$page_title = 'Apply - ' . $job['title'];
include '../includes/header.php';
?>

<div class="container" style="max-width:700px;">
    <h1 class="page-title">📝 Apply for Job</h1>

    <!-- Job Summary Card -->
    <div class="card">
        <h2 style="color:#1a237e;margin-bottom:8px;">
            <?= htmlspecialchars($job['title']) ?>
        </h2>
        <p style="color:#757575;margin-bottom:10px;">
            🏢
            <?= htmlspecialchars($job['company_name']) ?> &nbsp;|&nbsp;
            📍
            <?= htmlspecialchars($job['location']) ?> &nbsp;|&nbsp;
            <span class="badge badge-applied">
                <?= htmlspecialchars($job['type']) ?>
            </span>
        </p>
        <hr style="border-color:#eee;margin:12px 0;">
        <p style="line-height:1.7;color:#444;">
            <?= nl2br(htmlspecialchars($job['description'])) ?>
        </p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
            <br><a href="/jat_system/user/my_applications.php">View My Applications →</a>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($already && !$success): ?>
        <div class="alert alert-info">You have already applied for this job.</div>
    <?php endif; ?>

    <!-- Apply Form -->
    <?php if (!$already): ?>
        <div class="card">
            <p style="margin-bottom:16px;color:#555;">
                Fill in the details below and submit your application for <strong>
                    <?= htmlspecialchars($job['title']) ?>
                </strong>.
            </p>
            <form method="POST" enctype="multipart/form-data">
                <!-- Resume Upload -->
                <div style="margin-bottom:18px;">
                    <label for="resume" style="display:block;font-weight:600;margin-bottom:6px;color:#333;">
                        📄 Upload Resume <span style="color:#aaa;font-weight:400;">(PDF only, max 5 MB — optional)</span>
                    </label>
                    <input type="file" id="resume" name="resume" accept=".pdf"
                        style="display:block;width:100%;padding:10px;border:2px dashed #c9d6f5;border-radius:8px;background:#f7f9ff;cursor:pointer;font-size:.95rem;box-sizing:border-box;">
                </div>
                <button type="submit" class="btn btn-success" style="width:auto;padding:12px 30px;">
                    ✅ Confirm &amp; Apply
                </button>
            </form>
        </div>
    <?php endif; ?>

    <a href="/jat_system/user/jobs.php" class="btn btn-secondary btn-sm mt-10">← Back to Jobs</a>
</div>

<?php include '../includes/footer.php'; ?>