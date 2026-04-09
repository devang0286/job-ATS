<?php
// Shared header for all pages
// Expects: $page_title (string), $conn (DB), session started
if (session_status() === PHP_SESSION_NONE)
    session_start();
$role = $_SESSION['role'] ?? null;
$name = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($page_title ?? 'CareerTrack') ?> | CareerTrack
    </title>
    <link rel="stylesheet" href="/jat_system/assets/css/style.css">
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <a href="/jat_system/index.php" class="brand">Career<span>Track</span></a>
        <nav>
            <?php if ($role === 'user'): ?>
                <a href="/jat_system/user/dashboard.php">Dashboard</a>
                <a href="/jat_system/user/jobs.php">Browse Jobs</a>
                <a href="/jat_system/user/my_applications.php">My Applications</a>
            <?php elseif ($role === 'company'): ?>
                <a href="/jat_system/company/dashboard.php">Dashboard</a>
                <a href="/jat_system/company/post_job.php">Post Job</a>
                <a href="/jat_system/company/my_jobs.php">My Jobs</a>
            <?php elseif ($role === 'admin'): ?>
                <a href="/jat_system/admin/dashboard.php">Dashboard</a>
                <a href="/jat_system/admin/users.php">Users</a>
                <a href="/jat_system/admin/companies.php">Companies</a>
                <a href="/jat_system/admin/jobs.php">Jobs</a>
            <?php else: ?>
                <a href="/jat_system/index.php">Home</a>
                <a href="/jat_system/login.php">Login</a>
                <a href="/jat_system/register_candidate.php"
                    style="background:#ffca28;color:#1a237e;padding:5px 14px;border-radius:5px;font-weight:700;margin-left:6px;">Register
                    Free</a>
            <?php endif; ?>

            <?php if ($role): ?>
                <a href="/jat_system/logout.php">Logout</a>
            <?php endif; ?>
        </nav>
        <?php if ($role): ?>
            <div class="nav-user">Welcome, <strong>
                    <?= htmlspecialchars($name) ?>
                </strong></div>
        <?php endif; ?>
    </div>