<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('company');

$company_id = $_SESSION['user_id'];
$company_name = $_SESSION['user_name'] ?? '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $type = sanitize($_POST['type'] ?? '');
    $location = sanitize($_POST['location'] ?? '');

    $valid_types = ['Full-Time', 'Part-Time', 'Internship', 'Remote'];

    if (!$title || !$description || !$type || !$location) {
        $error = 'All fields are required.';
    } elseif (strlen($title) < 3) {
        $error = 'Job title must be at least 3 characters.';
    } elseif (strlen($description) < 20) {
        $error = 'Description must be at least 20 characters.';
    } elseif (!in_array($type, $valid_types)) {
        $error = 'Invalid job type selected.';
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO jobs (title, company_id, company_name, description, type, location)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        // s=title, i=company_id, s=company_name, s=description, s=type, s=location
        mysqli_stmt_bind_param($stmt, 'sissss', $title, $company_id, $company_name, $description, $type, $location);
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Job posted successfully!';
        } else {
            $error = 'Failed to post job. Please try again.';
        }
    }
}

$page_title = 'Post a Job';
include '../includes/header.php';
?>

<div class="form-box" style="max-width:560px;">
    <h2>📢 Post a Job / Internship</h2>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
            <br><a href="/jat_system/company/my_jobs.php">View My Jobs →</a>
        </div>
    <?php endif; ?>

    <div id="form-error" class="alert alert-error" style="display:none;"></div>

    <form method="POST" onsubmit="return validatePostJob()">
        <div class="form-group">
            <label for="title">Job Title *</label>
            <input type="text" id="title" name="title" placeholder="e.g. Software Engineer Intern"
                value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="type">Job Type *</label>
            <select id="type" name="type">
                <option value="">-- Select Type --</option>
                <?php foreach (['Full-Time', 'Part-Time', 'Internship', 'Remote'] as $t): ?>
                    <option value="<?= $t ?>" <?= (($_POST['type'] ?? '') === $t ? 'selected' : '') ?>>
                        <?= $t ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="location">Location *</label>
            <input type="text" id="location" name="location" placeholder="e.g. Mumbai or Remote"
                value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="description">Job Description *</label>
            <textarea id="description" name="description" rows="6"
                placeholder="Describe the role, responsibilities, and requirements..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Post Job</button>
    </form>

    <p class="text-center mt-10 text-muted">
        <a href="/jat_system/company/my_jobs.php">← View My Jobs</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>