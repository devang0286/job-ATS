<?php
require_once 'config/db.php';
require_once 'config/auth.php';

// Redirect if already logged in
if (is_logged_in()) {
    $r = get_role();
    header("Location: /jat_system/{$r}/dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        $user = authenticate($conn, $email, $password);
        if ($user) {
            login_user($user);
            $role = $user['role'];
            header("Location: /jat_system/{$role}/dashboard.php");
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$page_title = 'Login';
include 'includes/header.php';
?>

<div class="form-box">
    <h2>🔐 Login</h2>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- JS validation error placeholder -->
    <div id="form-error" class="alert alert-error" style="display:none;"></div>

    <form method="POST" onsubmit="return validateLogin()">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Your password">
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="text-center mt-10 text-muted">
        Don't have an account? <a href="/jat_system/register.php">Register here</a>
    </p>
    <p class="text-center mt-10 text-muted" style="font-size:0.8rem;">
        <strong>Admin:</strong> admin@jat.com / admin123
    </p>
</div>

<?php include 'includes/footer.php'; ?>