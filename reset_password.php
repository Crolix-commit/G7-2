<?php include 'header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        --primary-color: #12649e;
        --primary-dark: #993503;
        --accent-color: #fdcb66;
        --sky-color: #fdcb6622;
        --error-color: #993503;
        --success-color: #12649e;
        --text-color: #000000;
        --border-color: #4b4b4b;
        --background-color: #fdcb6633;
        --shadow-color: rgba(18,100,158,0.10);
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, var(--sky-color) 0%, #fff 100%);
        min-height: 100vh;
        margin: 0;
    }

    .centered-form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .form-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 8px 20px var(--shadow-color);
        width: 100%;
        max-width: 400px;
    }

    .form-card h1 {
        color: var(--primary-color);
        text-align: center;
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--text-color);
        font-weight: 500;
    }

    .password-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    input[type="password"], input[type="text"] {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    input[type="password"]:focus, input[type="text"]:focus {
        border-color: var(--primary-color);
        outline: none;
    }

    .toggle-password {
        position: absolute;
        right: 10px;
        background: none;
        border: none;
        color: var(--primary-color);
        cursor: pointer;
        padding: 5px;
        font-size: 1.1rem;
    }

    .toggle-password:hover {
        color: var(--primary-dark);
    }

    button[type="submit"] {
        width: 100%;
        padding: 1rem;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
        background: var(--primary-dark);
    }

    .message {
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 8px;
        text-align: center;
        font-weight: 500;
    }

    .success {
        background: #e8f5e9;
        color: var(--success-color);
        border: 1px solid #c8e6c9;
    }

    .error {
        background: #ffebee;
        color: var(--error-color);
        border: 1px solid #ffcdd2;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 1.5rem;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
    }

    .back-link:hover {
        color: var(--primary-dark);
    }

    .password-strength {
        margin-top: 0.5rem;
        height: 4px;
        background: #e0e0e0;
        border-radius: 2px;
        overflow: hidden;
    }

    .strength-meter {
        height: 100%;
        width: 0;
        transition: width 0.3s ease, background-color 0.3s ease;
    }

    .strength-text {
        font-size: 0.8rem;
        margin-top: 0.3rem;
        color: #666;
    }

    .weak { background-color: #ff4444; }
    .medium { background-color: #ffbb33; }
    .strong { background-color: #00C851; }
</style>
<?php
require_once 'db.php';

$message = '';
$error = '';
$validToken = false;
$token = filter_input(INPUT_GET, 'token', FILTER_SANITIZE_STRING);

if ($token) {
    $user = validateResetToken($token);
    if ($user) {
        $validToken = true;
    } else {
        $error = "Invalid or expired reset token. Please request a new password reset.";
    }
} else {
    $error = "No reset token provided.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        if (updateUser($user['username'], ['password' => $hashedPassword])) {
            deleteResetToken($token);
            $message = "Password has been reset successfully. You can now login with your new password.";
            $validToken = false; // Prevent further password changes
        } else {
            $error = "Failed to reset password. Please try again.";
        }
    }
}
?>
<main class="centered-form-container">
    <div class="form-card">
        <h1>Reset Password</h1>
        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($validToken): ?>
            <form method="POST" action="" id="resetForm">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="fas fa-eye-slash" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-meter" id="strength-meter"></div>
                    </div>
                    <div class="strength-text" id="strength-text"></div>
                    <ul id="requirements" style="margin:0.5rem 0 0 0;padding-left:1.2em;font-size:0.95em;color:#666;list-style:disc;">
                        <li id="req-length" class="req">At least 8 characters</li>
                        <li id="req-upper" class="req">At least 1 uppercase letter</li>
                        <li id="req-number" class="req">At least 1 number</li>
                        <li id="req-special" class="req">At least 1 special character</li>
                        <li id="req-match" class="req">Passwords match</li>
                    </ul>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye-slash" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" id="submitBtn">Reset Password</button>
            </form>
        <?php endif; ?>
        <a href="login.php" class="back-link">Back to Login</a>
    </div>
</main>
<script>
function togglePassword(id) {
    var input = document.getElementById(id);
    var icon = input.nextElementSibling.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
}

function checkPasswordStrength(password) {
    let strength = 0;
    const meter = document.getElementById('strength-meter');
    const text = document.getElementById('strength-text');

    if (password.length >= 8) strength += 1;
    if (password.match(/[a-z]/)) strength += 1;
    if (password.match(/[A-Z]/)) strength += 1;
    if (password.match(/[0-9]/)) strength += 1;
    if (password.match(/[^a-zA-Z0-9]/)) strength += 1;

    switch (strength) {
        case 0:
        case 1:
            meter.style.width = '20%';
            meter.className = 'strength-meter weak';
            text.textContent = 'Weak password';
            break;
        case 2:
        case 3:
            meter.style.width = '60%';
            meter.className = 'strength-meter medium';
            text.textContent = 'Medium strength password';
            break;
        case 4:
        case 5:
            meter.style.width = '100%';
            meter.className = 'strength-meter strong';
            text.textContent = 'Strong password';
            break;
    }
}

function checkRequirements() {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    let valid = true;

    // Requirement elements
    const reqLength = document.getElementById('req-length');
    const reqUpper = document.getElementById('req-upper');
    const reqNumber = document.getElementById('req-number');
    const reqSpecial = document.getElementById('req-special');
    const reqMatch = document.getElementById('req-match');

    // Check requirements
    if (password.length >= 8) {
        reqLength.style.color = '#00C851';
    } else {
        reqLength.style.color = '#666';
        valid = false;
    }
    if (/[A-Z]/.test(password)) {
        reqUpper.style.color = '#00C851';
    } else {
        reqUpper.style.color = '#666';
        valid = false;
    }
    if (/[0-9]/.test(password)) {
        reqNumber.style.color = '#00C851';
    } else {
        reqNumber.style.color = '#666';
        valid = false;
    }
    if (/[^a-zA-Z0-9]/.test(password)) {
        reqSpecial.style.color = '#00C851';
    } else {
        reqSpecial.style.color = '#666';
        valid = false;
    }
    if (password && password === confirm) {
        reqMatch.style.color = '#00C851';
    } else {
        reqMatch.style.color = '#666';
        valid = false;
    }
    document.getElementById('submitBtn').disabled = !valid;
}

document.getElementById('password').addEventListener('input', function(e) {
    checkPasswordStrength(e.target.value);
    checkRequirements();
});
document.getElementById('confirm_password').addEventListener('input', checkRequirements);
window.addEventListener('DOMContentLoaded', checkRequirements);
</script>
<?php include 'footer.php'; ?>
