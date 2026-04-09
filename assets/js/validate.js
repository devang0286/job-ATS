// ============================================================
// JAT System - Client-side Form Validation
// ============================================================

// Validate Registration Form
function validateRegister() {
    const name     = document.getElementById('name').value.trim();
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirm  = document.getElementById('confirm_password').value;
    const role     = document.getElementById('role').value;
    const errDiv   = document.getElementById('form-error');

    if (!name || name.length < 2) {
        showError(errDiv, 'Please enter a valid name (at least 2 characters).');
        return false;
    }
    if (!validateEmail(email)) {
        showError(errDiv, 'Please enter a valid email address.');
        return false;
    }
    if (password.length < 6) {
        showError(errDiv, 'Password must be at least 6 characters.');
        return false;
    }
    if (password !== confirm) {
        showError(errDiv, 'Passwords do not match.');
        return false;
    }
    if (!role) {
        showError(errDiv, 'Please select a role.');
        return false;
    }
    return true;
}

// Validate Login Form
function validateLogin() {
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const errDiv   = document.getElementById('form-error');

    if (!validateEmail(email)) {
        showError(errDiv, 'Please enter a valid email address.');
        return false;
    }
    if (!password) {
        showError(errDiv, 'Please enter your password.');
        return false;
    }
    return true;
}

// Validate Post Job Form
function validatePostJob() {
    const title       = document.getElementById('title').value.trim();
    const description = document.getElementById('description').value.trim();
    const location    = document.getElementById('location').value.trim();
    const errDiv      = document.getElementById('form-error');

    if (!title || title.length < 3) {
        showError(errDiv, 'Job title must be at least 3 characters.');
        return false;
    }
    if (!description || description.length < 20) {
        showError(errDiv, 'Job description must be at least 20 characters.');
        return false;
    }
    if (!location || location.length < 2) {
        showError(errDiv, 'Please enter a valid location.');
        return false;
    }
    return true;
}

// ---- Helper Functions ----

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showError(el, msg) {
    if (el) {
        el.style.display = 'block';
        el.textContent = msg;
    } else {
        alert(msg);
    }
}

// Auto-hide alerts after 4 seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(function () { alert.style.display = 'none'; }, 500);
        }, 4000);
    });
});
