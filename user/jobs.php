<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_role('user');

$user_id = $_SESSION['user_id'];

// Search/filter
$where = '1=1';
$search = sanitize($_GET['search'] ?? '');
$type = sanitize($_GET['type'] ?? '');

if ($search) {
    $s = mysqli_real_escape_string($conn, $search);
    $where .= " AND (j.title LIKE '%$s%' OR j.company_name LIKE '%$s%' OR j.location LIKE '%$s%')";
}
if ($type && in_array($type, ['Full-Time', 'Part-Time', 'Internship', 'Remote'])) {
    $t = mysqli_real_escape_string($conn, $type);
    $where .= " AND j.type = '$t'";
}

// Get all jobs (with flag if already applied)
$result = mysqli_query(
    $conn,
    "SELECT j.*, 
        (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id AND a.user_id = $user_id) AS already_applied
     FROM jobs j
     WHERE $where
     ORDER BY j.created_at DESC"
);
$jobs = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Browse Jobs';
include '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">🔍 Browse Jobs & Internships</h1>

    <!-- Search Filter -->
    <div class="card" style="padding:16px;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">
            <div style="flex:1;min-width:200px;">
                <label style="font-size:.85rem;font-weight:600;color:#444;">Search</label>
                <input type="text" name="search" placeholder="Job title, company, or location..."
                    value="<?= htmlspecialchars($search) ?>"
                    style="width:100%;padding:8px 10px;border:1px solid #ccc;border-radius:5px;margin-top:4px;">
            </div>
            <div>
                <label style="font-size:.85rem;font-weight:600;color:#444;">Type</label>
                <select name="type" style="padding:8px 10px;border:1px solid #ccc;border-radius:5px;margin-top:4px;">
                    <option value="">All Types</option>
                    <?php foreach (['Full-Time', 'Part-Time', 'Internship', 'Remote'] as $t): ?>
                        <option value="<?= $t ?>" <?= ($type === $t ? 'selected' : '') ?>>
                            <?= $t ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-info btn-sm" style="height:38px;">Search</button>
            <?php if ($search || $type): ?>
                <a href="/jat_system/user/jobs.php" class="btn btn-secondary btn-sm"
                    style="height:38px;line-height:1.8;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Results count -->
    <p class="text-muted mb-10">
        <?= count($jobs) ?> job(s) found.
    </p>

    <!-- Jobs Grid -->
    <?php if (empty($jobs)): ?>
        <div class="card text-center">
            <p class="text-muted">No jobs match your search. Try different keywords.</p>
        </div>
    <?php else: ?>
        <div class="jobs-grid">
            <?php foreach ($jobs as $job): ?>
                <div class="job-card">
                    <h3>
                        <?= htmlspecialchars($job['title']) ?>
                    </h3>
                    <div class="job-meta">
                        <span>🏢
                            <?= htmlspecialchars($job['company_name']) ?>
                        </span>
                        <span>📍
                            <?= htmlspecialchars($job['location']) ?>
                        </span>
                        <span><span class="badge badge-applied">
                                <?= htmlspecialchars($job['type']) ?>
                            </span></span>
                    </div>
                    <p>
                        <?= htmlspecialchars(substr($job['description'], 0, 130)) ?>...
                    </p>

                    <?php if ($job['already_applied']): ?>
                        <span class="btn btn-secondary btn-sm" style="cursor:default;">✓ Already Applied</span>
                    <?php else: ?>
                        <a href="/jat_system/user/apply.php?job_id=<?= $job['id'] ?>" class="btn btn-success btn-sm">Apply Now</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>