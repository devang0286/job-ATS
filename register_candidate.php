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

    // Server-side validation
    if (!$name || !$email || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif (strlen($name) < 2) {
        $error = 'Name must be at least 2 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (email_exists($conn, $email)) {
        $error = 'This email is already registered. <a href="/jat_system/login.php">Login here</a>.';
    } else {
        if (register_user($conn, $name, $email, $password, 'user')) {
            $success = true;
        } else {
            $error = 'Registration failed. Please try again later.';
        }
    }
}

$page_title = 'Candidate Registration';
include 'includes/header.php';
?>

<div class="reg-cand-wrap">
    <!-- Left Panel: Promo -->
    <div class="reg-promo">
        <div class="reg-promo-inner">
            <a href="/jat_system/" class="reg-back-home">← Back to Home</a>
            <div class="reg-promo-icon">🎯</div>
            <h2>Start Your Career Journey Today</h2>
            <p>Join thousands of candidates using JAT System to find and track job opportunities.</p>

            <ul class="reg-benefits">
                <li><span class="rb-check">✓</span> One-click apply to any listed job</li>
                <li><span class="rb-check">✓</span> Real-time application status updates</li>
                <li><span class="rb-check">✓</span> Track all applications in one dashboard</li>
                <li><span class="rb-check">✓</span> 100% free — always</li>
            </ul>

            <div class="reg-testimonial">
                <div class="rt-avatar">A</div>
                <div>
                    <p class="rt-text">"Got my first internship through JAT System. The tracking made everything so
                        easy!"</p>
                    <strong class="rt-name">Ananya S. — Software Intern</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Form -->
    <div class="reg-form-panel">
        <div class="reg-form-box">

            <?php if ($success): ?>
                <!-- Success State -->
                <div class="reg-success-state">
                    <div class="success-anim">🎉</div>
                    <h2>You're All Set!</h2>
                    <p>Your candidate account has been created successfully. You can now log in and start applying to jobs.
                    </p>
                    <a href="/jat_system/login.php" class="btn-reg-submit"
                        style="display:block;text-align:center;text-decoration:none;margin-top:20px;">
                        Go to Login →
                    </a>
                    <p style="margin-top:14px;text-align:center;font-size:.85rem;color:#888;">
                        Or <a href="/jat_system/user/jobs.php" style="color:#1a237e;">browse jobs first</a> (you'll be asked
                        to login when applying).
                    </p>
                </div>

            <?php else: ?>
                <div class="reg-form-header">
                    <h2>Create Candidate Account</h2>
                    <p>Fill in your details to get started — takes under a minute.</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <div id="reg-cand-error" class="alert alert-error" style="display:none;"></div>

                <form method="POST" onsubmit="return validateCandidateReg()" autocomplete="off" novalidate>

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <div class="input-icon-wrap">
                            <span class="input-icon">👤</span>
                            <input type="text" id="name" name="name" placeholder="e.g. Rahul Sharma"
                                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" autocomplete="name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-icon-wrap">
                            <span class="input-icon">✉️</span>
                            <input type="email" id="email" name="email" placeholder="you@example.com"
                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password <span style="color:#999;font-weight:400;">(min 6
                                chars)</span></label>
                        <div class="input-icon-wrap">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="password" name="password" placeholder="Create a strong password"
                                autocomplete="new-password">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('password', this)"
                                tabindex="-1">👁</button>
                        </div>
                        <!-- Password strength bar -->
                        <div class="pwd-strength-wrap">
                            <div class="pwd-strength-bar" id="pwd-strength-bar"></div>
                        </div>
                        <div class="pwd-strength-label" id="pwd-strength-label"></div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div class="input-icon-wrap">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="confirm_password" name="confirm_password"
                                placeholder="Repeat password" autocomplete="new-password">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('confirm_password', this)"
                                tabindex="-1">👁</button>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="form-group terms-row">
                        <input type="checkbox" id="terms" name="terms">
                        <label for="terms" class="terms-label">
                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-reg-submit">
                        Create My Account 🚀
                    </button>

                    <p class="reg-login-link">Already have an account? <a href="/jat_system/login.php">Sign in here</a></p>

                    <div class="reg-company-link">
                        Want to hire? <a href="/jat_system/register.php">Register as Company →</a>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
    // Password toggle visibility
    function togglePwd(id, btn) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = '🙈';
        } else {
            input.type = 'password';
            btn.textContent = '👁';
        }
    }

    // Password strength meter
    const pwdInput = document.getElementById('password');
    if (pwdInput) {
        pwdInput.addEventListener('input', function () {
            const v = this.value;
            const bar = document.getElementById('pwd-strength-bar');
            const lbl = document.getElementById('pwd-strength-label');
            let score = 0;
            if (v.length >= 6) score++;
            if (v.length >= 10) score++;
            if (/[A-Z]/.test(v)) score++;
            if (/[0-9]/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;

            const levels = [
                { label: '', color: 'transparent', width: '0%' },
                { label: 'Very Weak', color: '#e53935', width: '20%' },
                { label: 'Weak', color: '#fb8c00', width: '40%' },
                { label: 'Fair', color: '#fdd835', width: '60%' },
                { label: 'Strong', color: '#43a047', width: '80%' },
                { label: 'Very Strong', color: '#2e7d32', width: '100%' },
            ];
            const l = levels[score] || levels[0];
            bar.style.width = l.width;
            bar.style.background = l.color;
            lbl.textContent = l.label;
            lbl.style.color = l.color;
        });
    }

    // Form validation
    function validateCandidateReg() {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        const terms = document.getElementById('terms').checked;
        const errDiv = document.getElementById('reg-cand-error');

        const showErr = (msg) => {
            errDiv.style.display = 'block';
            errDiv.innerHTML = msg;
            errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
        };

        if (!name || name.length < 2) return showErr('Please enter your full name (at least 2 characters).');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showErr('Please enter a valid email address.');
        if (password.length < 6) return showErr('Password must be at least 6 characters.');
        if (password !== confirm) return showErr('Passwords do not match. Please re-enter.');
        if (!terms) return showErr('You must agree to the Terms of Service to continue.');

        errDiv.style.display = 'none';
        return true;
    }
</script>

<?php include 'includes/footer.php'; ?>