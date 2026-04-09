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
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';

    // Server-side validation
    if (!$name || !$email || !$password || !$confirm || !$role) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['user', 'company'])) {
        $error = 'Invalid role selected.';
    } elseif (email_exists($conn, $email)) {
        $error = 'This email is already registered. Please login.';
    } else {
        if (register_user($conn, $name, $email, $password, $role)) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}

$page_title = 'Register';
include 'includes/header.php';
?>

<div class="form-box">
    <h2>📋 Create Account</h2>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
            <br><a href="/jat_system/login.php">Click here to login</a>
        </div>
    <?php endif; ?>

    <!-- JS validation error placeholder -->
    <div id="form-error" class="alert alert-error" style="display:none;"></div>

    <form method="POST" onsubmit="return validateRegister()">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="John Doe"
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="role">Register As</label>
            <select id="role" name="role">
                <option value="">-- Select Role --</option>
                <option value="user" <?= (($_POST['role'] ?? '') === 'user' ? 'selected' : '') ?>>
                    Job Seeker
                </option>
                <option value="company" <?= (($_POST['role'] ?? '') === 'company' ? 'selected' : '') ?>>
                    Company
                </option>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Min 6 characters">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat password">
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <p class="text-center mt-10 text-muted">
        Already have an account? <a href="/jat_system/login.php">Login here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>