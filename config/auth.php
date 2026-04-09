<?php
// ============================================================
// Auth Helper Functions
// Session-based authentication for all roles
// ============================================================

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a user is logged in (any role)
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

// Get current logged-in user's role
function get_role()
{
    return $_SESSION['role'] ?? null;
}

// Require login — redirect to login page if not logged in
function require_login()
{
    if (!is_logged_in()) {
        header('Location: /jat_system/login.php');
        exit;
    }
}

// Require a specific role — redirect to home if wrong role
function require_role($role)
{
    require_login();
    if (get_role() !== $role) {
        header('Location: /jat_system/index.php');
        exit;
    }
}

// Login a user — set session variables
function login_user($user)
{
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
}

// Logout — destroy session
function logout_user()
{
    session_destroy();
    header('Location: /jat_system/login.php');
    exit;
}

// Register a new user into the DB (plaintext for admin visibility)
function register_user($conn, $name, $email, $password, $role)
{
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $password, $role);
    return mysqli_stmt_execute($stmt);
}

// Check if email already exists
function email_exists($conn, $email)
{
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

// Attempt to authenticate a user (plaintext comparison)
function authenticate($conn, $email, $password)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    if ($user && $password === $user['password']) {
        return $user;
    }
    return false;
}

// Sanitize input to prevent XSS
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}
?>