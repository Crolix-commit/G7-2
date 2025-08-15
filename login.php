<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'db.php';

session_start();
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']) {
    header("Location: CompassHome.php");
    exit();
}

define('MAX_FAILED_ATTEMPTS', 3);
define('LOCKOUT_DURATION', 180); 

// Initialize variables to avoid undefined warnings
$errorMessage = '';
$successMessage = '';
$activeTab = 'login'; // default

function isUsernameTaken($username) {
    return getUserByUsername($username) !== false;
}

function isContactInfoTaken($contactInfo) {
    return getUserByContactInfo($contactInfo) !== false;
}

function validateLogin($loginInfo, $password) {
    if (empty($loginInfo)) {
        return ['success' => false, 'message' => 'Please enter your username or email/contact info.'];
    }
    if (empty($password)) {
        return ['success' => false, 'message' => 'Please enter your password.'];
    }

    // Add logging for the input login info
    error_log("Login attempt with info: " . $loginInfo);

    // Try to find user by username or contact info
    error_log("Attempting getUserByUsername with: " . $loginInfo);
    $user = getUserByUsername($loginInfo);

    if (!$user) {
        error_log("User not found by username. Attempting getUserByContactInfo with: " . $loginInfo);
        $user = getUserByContactInfo($loginInfo);
    }
    
    if ($user) {
        $currentTime = time();
        if ($user['lockout_time'] > $currentTime) {
            $remaining = $user['lockout_time'] - $currentTime;
            $minutes = floor($remaining / 60);
            $seconds = $remaining % 60;
            return [
                'success' => false, 
                'message' => "Account locked due to multiple failed login attempts. Try again in {$minutes} minute(s) and {$seconds} second(s)."
            ];
        }

        if (password_verify($password, $user['password'])) {
            updateUser($user['username'], ['failed_attempts' => 0, 'lockout_time' => 0]);
            return ['success' => true, 'user' => $user];
        } else {
            $failedAttempts = $user['failed_attempts'] + 1;
            $updateData = ['failed_attempts' => $failedAttempts];
            
            if ($failedAttempts >= MAX_FAILED_ATTEMPTS) {
                $updateData['lockout_time'] = $currentTime + LOCKOUT_DURATION;
            }
            
            updateUser($user['username'], $updateData);
            
            if ($failedAttempts >= MAX_FAILED_ATTEMPTS) {
                return [
                    'success' => false, 
                    'message' => 'Account locked due to multiple failed login attempts. Try again after 15 minutes.'
                ];
            } else {
                $remainingAttempts = MAX_FAILED_ATTEMPTS - $failedAttempts;
                return [
                    'success' => false, 
                    'message' => "Incorrect password. You have {$remainingAttempts} more attempt(s) before your account is locked."
                ];
            }
        }
    }
    return ['success' => false, 'message' => 'User not found with that username or email/contact info.'];
}

function validatePasswordComplexity($password) {
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/\d/', $password) && 
           preg_match('/[\W_]/', $password);
}

function validateContactInfo($type, $value) {
    if ($type === 'email') {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    } elseif ($type === 'phone') {
        return preg_match('/^\+?[0-9\s\-\(\)]{7,20}$/', $value);
    }
    return false;
}

$signup_values = [
    'fullname' => '',
    'birthday' => '',
    'contactType' => 'email',
    'contactInfo' => '',
    'username' => '',
];
$signup_errors = [
    'fullname' => '',
    'birthday' => '',
    'contactType' => '',
    'contactInfo' => '',
    'username' => '',
    'password' => '',
    'form' => '',
];

$login_values = [
    'loginInfo' => '',
];
$login_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    $activeTab = 'signup';
    $signup_values['fullname'] = trim($_POST['fullname'] ?? '');
    $signup_values['birthday'] = $_POST['birthday'] ?? '';
    $signup_values['contactType'] = $_POST['contactType'] ?? 'email';
    $signup_values['contactInfo'] = trim($_POST['contactInfo'] ?? '');
    $signup_values['username'] = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if ($signup_values['fullname'] === '') {
        $signup_errors['fullname'] = 'Full Name is required.';
    }
    if ($signup_values['birthday'] === '') {
        $signup_errors['birthday'] = 'Birthday is required.';
    } else {
        // Validate birthday is a valid date and year is 4 digits
        $birthday = $signup_values['birthday'];
        $dateParts = explode('-', $birthday);
        if (count($dateParts) !== 3 || !checkdate((int)$dateParts[1], (int)$dateParts[2], (int)$dateParts[0]) || strlen($dateParts[0]) !== 4) {
            $signup_errors['birthday'] = 'Enter a valid birthday (yyyy-mm-dd, 4-digit year).';
        }
    }
    if ($signup_values['contactType'] !== 'email' && $signup_values['contactType'] !== 'phone') {
        $signup_errors['contactType'] = 'Select a valid contact type.';
    }
    if (!validateContactInfo($signup_values['contactType'], $signup_values['contactInfo'])) {
        $signup_errors['contactInfo'] = ($signup_values['contactType'] === 'email') ? 'Enter a valid email.' : 'Enter a valid phone number.';
    }
    if ($signup_values['username'] === '') {
        $signup_errors['username'] = 'Username is required.';
    } elseif (!preg_match('/^[a-zA-Z0-9_\-@]+$/', $signup_values['username'])) {
        $signup_errors['username'] = 'Username can only contain letters, numbers, hyphens, underscores, and @ symbol.';
    }
    if ($password_input === '') {
        $signup_errors['password'] = 'Password is required.';
    } elseif (!validatePasswordComplexity($password_input)) {
        $signup_errors['password'] = 'Password must be at least 8 characters long and include uppercase, lowercase, digit, and special character.';
    }

    if (!array_filter($signup_errors)) {
        if (isUsernameTaken($signup_values['username'])) {
            $signup_errors['username'] = "Username '{$signup_values['username']}' is already taken.";
        }
        if (isContactInfoTaken($signup_values['contactInfo'])) {
            $signup_errors['contactInfo'] = "Contact information is already registered.";
        }
    }

    if (!array_filter($signup_errors)) {
        $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
        $newUser = [
            'fullname' => $signup_values['fullname'],
            'birthday' => $signup_values['birthday'],
            'contactType' => $signup_values['contactType'],
            'contactInfo' => $signup_values['contactInfo'],
            'username' => $signup_values['username'],
            'password' => $hashed_password
        ];
        if (createUser($newUser)) {
            $_SESSION['signup_success'] = true;
            // Set member number for modal
            $memberNumber = count(getAllUsers());
            $_SESSION['memberNumber'] = $memberNumber;
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            $signup_errors['form'] = 'Failed to create account. Please try again.';
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $activeTab = 'login';
    $login_values['loginInfo'] = trim($_POST['loginInfo'] ?? '');
    $loginPassword = $_POST['loginPassword'] ?? '';

    $login_result = validateLogin($login_values['loginInfo'], $loginPassword);
    if ($login_result['success']) {
        $_SESSION['loggedin'] = true;
        $_SESSION['user'] = $login_result['user'];
        header("Location: CompassHome.php");
        exit();
    } else {
        $login_error = $login_result['message'];
    }
}

// For login errors, use $errorMessage
if (!empty($login_error)) {
    $errorMessage = $login_error;
}
// For signup success, use $successMessage
if (isset($_SESSION['signup_success'])) {
    $successMessage = 'Account Created Successfully!';
    unset($_SESSION['signup_success']);
    // Set member number for modal
    if (isset($_SESSION['memberNumber'])) {
        $memberNumber = $_SESSION['memberNumber'];
        unset($_SESSION['memberNumber']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Signup</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 0;
            background: url('data:image/svg+xml;utf8,<svg width="600" height="400" xmlns="http://www.w3.org/2000/svg"><path d="M50,200 Q150,100 250,200 T450,200" fill="none" stroke="%23b2ebf2" stroke-width="4" opacity="0.2"/><circle cx="300" cy="100" r="30" fill="%23ffb300" opacity="0.12"/><rect x="400" y="250" width="80" height="40" rx="20" fill="%230097a7" opacity="0.08"/></svg>') repeat;
            pointer-events: none;
        }
        .main-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }
        .card {
            background: var(--background-color);
            color: var(--text-color);
            border: 1.5px solid var(--secondary-color);
            border-radius: 24px;
            box-shadow: 0 8px 32px var(--shadow-color);
            padding: 40px 28px 32px 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 400px;
            max-width: 520px;
            position: relative;
            width: 100%;
            margin: 20px;
        }
        .tabs {
            display: flex;
            width: 100%;
            margin-bottom: 28px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,151,167,0.05);
        }
        .tab {
            flex: 1;
            text-align: center;
            padding: 14px 0;
            cursor: pointer;
            font-weight: 600;
            color: var(--primary-color);
            background: none;
            border: none;
            font-size: 1.13rem;
            transition: background 0.2s, color 0.2s;
            outline: none;
            letter-spacing: 0.5px;
        }
        .tab.active {
            background: var(--primary-color);
            color: #fff;
        }
        .form-container {
            width: 100%;
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .form-container.active {
            display: block;
        }
        .brand-graphic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            box-shadow: 0 4px 16px rgba(0,151,167,0.10);
        }
        .brand-graphic svg {
            width: 100px;
            height: 100px;
        }
        h2 {
            color: var(--primary-color);
            font-size: 1.7rem;
            font-weight: bold;
            margin-bottom: 18px;
            text-align: center;
        }
        .form-group {
            width: 100%;
            margin-bottom: 18px;
            position: relative;
        }
        .form-group:last-child {
            margin-bottom: 0;
        }
        .input-wrapper {
            display: flex;
            align-items: center;
            background: #f7f7f7;
            border-radius: 8px;
            border: 1.5px solid var(--border-color);
            padding: 0 14px;
            transition: border 0.2s, box-shadow 0.2s;
            position: relative;
            min-height: 48px;
        }
        .input-wrapper:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(0, 151, 167, 0.1);
        }
        .input-wrapper input:focus {
            outline: none;
        }
        .input-wrapper label {
            position: absolute;
            left: -9999px;
        }
        .input-wrapper .input-icon {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 1.15rem;
            flex-shrink: 0;
            position: static;
        }
        .input-wrapper input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 1.05rem;
            padding: 14px 0;
            flex: 1;
        }
        .input-wrapper input::placeholder {
            color: #aaa;
            opacity: 1;
        }
        .input-wrapper .show-hide {
            cursor: pointer;
            color: #888;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            height: 100%;
            margin-left: 8px;
            background: none !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0;
            outline: none;
            transition: color 0.2s, background 0.2s;
        }
        .input-wrapper .show-hide:hover, .input-wrapper .show-hide:focus {
            color: var(--primary-color);
            background: #e0f7fa;
            border-radius: 4px;
        }
        button[type="submit"], .btn, .btn-primary {
            width: 100%;
            min-height: 48px;
            font-size: 1.1rem;
            border-radius: 8px;
            font-weight: bold;
            border: none;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            transition: background 0.2s, color 0.2s, transform 0.2s;
            display: block;
            padding: 0.9rem 0;
            background: var(--primary-color);
            color: var(--accent-color);
        }
        button[type="submit"]:hover, .btn:hover, .btn-primary:hover {
            background: var(--primary-dark);
            color: var(--accent-color);
            transform: translateY(-2px) scale(1.03);
        }
        .error-message, .success-message {
            width: 100%;
            margin-bottom: 16px;
            padding: 18px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
            animation: shake 0.5s ease-in-out;
            min-height: 56px;
            box-sizing: border-box;
            line-height: 1.5;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .error-message {
            background: #ffebee;
            color: var(--error-color);
            border-left: 4px solid var(--error-color);
        }
        .success-message {
            background: #e8f5e9;
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        .back-link {
            margin-top: 18px;
            text-align: center;
        }
        .back-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .back-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
        .password-requirements {
            margin-top: 8px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        .requirement {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
            color: #666;
        }
        .requirement.met {
            color: var(--success-color);
        }
        .requirement i {
            font-size: 0.9rem;
        }
        .terms-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 16px 0;
        }
        .terms-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary-color);
        }
        .terms-checkbox label {
            font-size: 0.9rem;
            color: #666;
        }
        .terms-checkbox a {
            color: var(--primary-color);
            text-decoration: none;
        }
        .terms-checkbox a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .main-wrapper {
                padding: 10px 0;
            }
            .card {
                padding: 18px 8px 18px 8px;
            }
        }
        .header, .header-content, .nav-links a, .brand-graphic, .brand-graphic svg, .brand-graphic svg text, .brand-graphic svg tspan {
            color: #fff !important;
            text-shadow: 0 2px 8px rgba(0,0,0,0.25);
            fill: #fff !important;
        }
        .header .nav-links a, .header .nav-links a.active {
            color: #fdcb66 !important;
            text-shadow: 0 2px 8px rgba(0,0,0,0.25);
        }
        .header .brand-graphic svg text, .header .brand-graphic svg tspan {
            fill: #fdcb66 !important;
            stroke: #12649e !important;
        }
        .header .brand-graphic {
            filter: drop-shadow(0 2px 8px rgba(0,0,0,0.18));
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="main-content">
        <div class="main-wrapper">
            <div class="card">
                <div class="brand-graphic">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="55" r="32" fill="#fdcb66" stroke="#12649e" stroke-width="2"/>
                        <ellipse cx="50" cy="80" rx="28" ry="7" fill="#4b4b4b"/>
                        <path d="M50 23 Q55 35 50 47 Q45 35 50 23" fill="#993503" stroke="#993503" stroke-width="1.5"/>
                        <rect x="70" y="60" width="10" height="18" rx="5" fill="#12649e" stroke="#993503" stroke-width="1.5"/>
                        <rect x="20" y="60" width="10" height="18" rx="5" fill="#12649e" stroke="#993503" stroke-width="1.5"/>
                        <path d="M50 55 Q60 45 70 55" stroke="#12649e" stroke-width="2" fill="none"/>
                        <path d="M50 55 Q40 65 30 55" stroke="#12649e" stroke-width="2" fill="none"/>
                        <rect x="45" y="35" width="10" height="20" rx="5" fill="#fff" stroke="#fdcb66" stroke-width="1.5"/>
                        <path d="M80 40 Q90 30 95 35" stroke="#fdcb66" stroke-width="2" fill="none"/>
                        <polygon points="90,32 98,28 95,38" fill="#fdcb66"/>
                        <path d="M60 20 Q65 10 70 20" stroke="#993503" stroke-width="2" fill="none"/>
                        <rect x="67" y="15" width="6" height="15" rx="3" fill="#993503"/>
                        <rect x="68" y="28" width="4" height="6" rx="2" fill="#993503"/>
                        <polygon points="60,20 70,20 65,10" fill="#993503"/>
                        <path d="M30 30 Q20 20 10 30" stroke="#12649e" stroke-width="2" fill="none"/>
                        <polygon points="15,25 5,28 12,32" fill="#12649e"/>
                    </svg>
                </div>
                <div class="tabs">
                    <button class="tab active" id="loginTab" onclick="showForm('login')">Login</button>
                    <button class="tab" id="signupTab" onclick="showForm('signup')">Sign Up</button>
                </div>
                
                <div id="loginForm" class="form-container active">
                    <h2><i class="fas fa-sign-in-alt" aria-hidden="true"></i> Login</h2>
                    <?php if ($errorMessage && empty($successMessage)): ?>
                        <div class="error-message" role="alert">
                            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                            <?= htmlspecialchars($errorMessage) ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" action="" aria-label="Login form">
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon" aria-hidden="true"></i>
                                <label for="loginInfo">Username or Email</label>
                                <input type="text" id="loginInfo" name="loginInfo" 
                                    placeholder="Username or Email" 
                                    required 
                                    autocomplete="username" 
                                    value="<?= htmlspecialchars($login_values['loginInfo']) ?>"
                                    aria-required="true" />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                                <label for="loginPassword">Password</label>
                                <input type="password" 
                                    id="loginPassword" 
                                    name="loginPassword" 
                                    placeholder="Password" 
                                    required 
                                    autocomplete="current-password"
                                    aria-required="true" />
                                <button type="button" 
                                    class="show-hide" 
                                    onclick="togglePassword('loginPassword', this)"
                                    aria-label="Toggle password visibility">
                                    <i class="fas fa-eye-slash" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" name="login" aria-label="Login to your account">
                            <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Login
                        </button>
                    </form>
                    <div class="back-link">
                        <a href="forgot_password.php" aria-label="Forgot password? Click here to reset">
                            <i class="fas fa-key" aria-hidden="true"></i> Forgot Password?
                        </a>
                    </div>
                    <div class="back-link" style="margin-top: 8px;">
                        <span>Don't have an account yet? </span>
                        <a href="#" onclick="showForm('signup'); return false;" aria-label="Switch to sign up form">Sign up</a>
                    </div>
                </div>

                <div id="signupForm" class="form-container">
                    <h2><i class="fas fa-user-plus" aria-hidden="true"></i> Sign Up</h2>
                    <div style="text-align:center; color:#666; margin-bottom:18px; font-size:1.08rem;">Start your journey with <span style="color:var(--primary-color);font-weight:600;">Travel Auth</span></div>
                    <?php if ($successMessage): ?>
                        <div class="success-message" role="alert">
                            <i class="fas fa-check-circle" aria-hidden="true"></i>
                            <?= htmlspecialchars($successMessage) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($signup_errors['form'])): ?>
                        <div class="error-message" role="alert">
                            <i class="fas fa-exclamation-circle" aria-hidden="true"></i> 
                            <?= htmlspecialchars($signup_errors['form']) ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" action="" aria-label="Sign up form">
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon" aria-hidden="true"></i>
                                <label for="fullname">Full Name</label>
                                <input type="text" 
                                    id="fullname" 
                                    name="fullname" 
                                    placeholder="Full Name" 
                                    value="<?= htmlspecialchars($signup_values['fullname'] ?? '') ?>" 
                                    required
                                    aria-required="true"
                                    aria-invalid="<?= !empty($signup_errors['fullname']) ? 'true' : 'false' ?>" />
                            </div>
                            <?php if (!empty($signup_errors['fullname'])): ?>
                                <div class="error-message" role="alert"> 
                                    <?= htmlspecialchars($signup_errors['fullname']) ?> 
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="fas fa-calendar input-icon" aria-hidden="true"></i>
                                <label for="birthday">Birthday</label>
                                <input type="date" 
                                    id="birthday" 
                                    name="birthday" 
                                    value="<?= htmlspecialchars($signup_values['birthday']) ?>" 
                                    min="1900-01-01" max="2099-12-31"
                                    required
                                    aria-required="true"
                                    aria-invalid="<?= !empty($signup_errors['birthday']) ? 'true' : 'false' ?>" />
                            </div>
                            <?php if (!empty($signup_errors['birthday'])): ?>
                                <div class="error-message" role="alert"> 
                                    <?= htmlspecialchars($signup_errors['birthday']) ?> 
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon" aria-hidden="true"></i>
                                <label for="contactInfo">Email Address</label>
                                <input type="email" id="contactInfo" name="contactInfo" placeholder="Email Address" required aria-required="true" aria-invalid="<?= !empty($signup_errors['contactInfo']) ? 'true' : 'false' ?>" value="<?= htmlspecialchars($signup_values['contactInfo']) ?>" />
                                <span id="email-taken-msg" style="color:#d32f2f;font-size:0.97rem;display:none;"></span>
                            </div>
                            <?php if (!empty($signup_errors['contactInfo'])): ?>
                                <div class="error-message" role="alert"> 
                                    <?= htmlspecialchars($signup_errors['contactInfo']) ?> 
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="fas fa-user-circle input-icon" aria-hidden="true"></i>
                                <label for="username">Username</label>
                                <input type="text" 
                                    id="username" 
                                    name="username" 
                                    placeholder="Username" 
                                    value="<?= htmlspecialchars($signup_values['username']) ?>" 
                                    required
                                    aria-required="true"
                                    aria-invalid="<?= !empty($signup_errors['username']) ? 'true' : 'false' ?>" />
                                <span id="username-taken-msg" style="color:#d32f2f;font-size:0.97rem;display:none;"></span>
                            </div>
                            <?php if (!empty($signup_errors['username'])): ?>
                                <div class="error-message" role="alert"> 
                                    <?= htmlspecialchars($signup_errors['username']) ?> 
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                                <label for="signupPassword">Password</label>
                                <input type="password" 
                                    id="signupPassword" 
                                    name="password" 
                                    placeholder="Password" 
                                    required
                                    aria-required="true"
                                    aria-describedby="password-requirements"
                                    aria-invalid="<?= !empty($signup_errors['password']) ? 'true' : 'false' ?>" />
                                <button type="button" 
                                    class="show-hide" 
                                    onclick="togglePassword('signupPassword', this)"
                                    aria-label="Toggle password visibility">
                                    <i class="fas fa-eye-slash" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div id="password-requirements" class="password-requirements" role="group" aria-label="Password requirements">
                                <div class="requirement" id="pw-length">
                                    <i class="fas fa-circle" aria-hidden="true"></i> 
                                    <span>At least 8 characters</span>
                                </div>
                                <div class="requirement" id="pw-uppercase">
                                    <i class="fas fa-circle" aria-hidden="true"></i> 
                                    <span>1 uppercase letter</span>
                                </div>
                                <div class="requirement" id="pw-number">
                                    <i class="fas fa-circle" aria-hidden="true"></i> 
                                    <span>1 number</span>
                                </div>
                                <div class="requirement" id="pw-special">
                                    <i class="fas fa-circle" aria-hidden="true"></i> 
                                    <span>1 special character</span>
                                </div>
                            </div>
                            <?php if (!empty($signup_errors['password'])): ?>
                                <div class="error-message" role="alert"> 
                                    <?= htmlspecialchars($signup_errors['password']) ?> 
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group terms-checkbox">
                            <input type="checkbox" 
                                id="terms" 
                                name="terms" 
                                required
                                aria-required="true" />
                            <label for="terms">
                                I agree to the <a href="terms.php" target="_blank" rel="noopener noreferrer">Terms and Conditions</a>
                            </label>
                        </div>
                        <button type="submit" name="signup" aria-label="Create new account">
                            <i class="fas fa-user-plus" aria-hidden="true"></i> Sign Up
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <div id="signupSuccessModal" style="display:none;position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:18px;box-shadow:0 8px 32px rgba(0,151,167,0.15);padding:36px 32px;max-width:350px;width:90vw;text-align:center;position:relative;">
            <div style="font-size:2.2rem;color:var(--primary-color);margin-bottom:12px;"><i class="fas fa-check-circle"></i></div>
            <div style="font-size:1.25rem;font-weight:600;margin-bottom:10px;">Successfully signed up!</div>
            <div style="font-size:1.05rem;margin-bottom:18px;">You are member number <span style="color:var(--primary-color);font-weight:700;"><?= isset($memberNumber) ? $memberNumber : '' ?></span> on <span style="color:var(--primary-color);font-weight:600;">Travelly Auth</span>.<br>10,000+ registered today!</div>
            <button onclick="closeSignupModal()" style="background:var(--primary-color);color:#fff;border:none;border-radius:8px;padding:10px 28px;font-size:1.08rem;font-weight:600;cursor:pointer;">OK</button>
        </div>
    </div>
    <script>
        function showForm(form) {
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            const loginTab = document.getElementById('loginTab');
            const signupTab = document.getElementById('signupTab');
            
            if (form === 'login') {
                loginForm.classList.add('active');
                signupForm.classList.remove('active');
                loginTab.classList.add('active');
                signupTab.classList.remove('active');
            } else {
                signupForm.classList.add('active');
                loginForm.classList.remove('active');
                signupTab.classList.add('active');
                loginTab.classList.remove('active');
            }
        }

        function togglePassword(id, el) {
            var x = document.getElementById(id);
            var icon = el.querySelector('i');
            if (x.type === 'password') {
                x.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                x.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        function updateContactIcon() {
            var type = document.getElementById('contactType').value;
            var iconClass = type === 'phone' ? 'fa-phone' : 'fa-envelope';
            var placeholder = type === 'phone' ? '+1234567890' : 'Email Address';
            var input = document.getElementById('contactInfo');
            document.getElementById('contactTypeIcon').className = 'fas ' + iconClass + ' input-icon';
            document.getElementById('contactInfoIcon').className = 'fas ' + iconClass + ' input-icon';
            input.placeholder = placeholder;
            input.type = type === 'phone' ? 'tel' : 'text';
            input.pattern = type === 'phone' ? '(\\+\\d{1,3}[- ]?)?\\d{7,15}' : '';
            input.inputMode = type === 'phone' ? 'tel' : 'text';
            if(type === 'phone') {
                input.addEventListener('input', restrictPhoneInput);
            } else {
                input.removeEventListener('input', restrictPhoneInput);
            }
        }

        function restrictPhoneInput(e) {
            e.target.value = e.target.value.replace(/[^\d+]/g, '');
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('signupPassword').addEventListener('input', function(e) {
                const password = e.target.value;
                const reqs = {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    number: /[0-9]/.test(password),
                    special: /[^A-Za-z0-9]/.test(password)
                };
                document.getElementById('pw-length').className = 'requirement' + (reqs.length ? ' met' : '');
                document.getElementById('pw-length').querySelector('i').className = reqs.length ? 'fas fa-check-circle' : 'fas fa-circle';
                document.getElementById('pw-uppercase').className = 'requirement' + (reqs.uppercase ? ' met' : '');
                document.getElementById('pw-uppercase').querySelector('i').className = reqs.uppercase ? 'fas fa-check-circle' : 'fas fa-circle';
                document.getElementById('pw-number').className = 'requirement' + (reqs.number ? ' met' : '');
                document.getElementById('pw-number').querySelector('i').className = reqs.number ? 'fas fa-check-circle' : 'fas fa-circle';
                document.getElementById('pw-special').className = 'requirement' + (reqs.special ? ' met' : '');
                document.getElementById('pw-special').querySelector('i').className = reqs.special ? 'fas fa-check-circle' : 'fas fa-circle';
            });
            updateContactIcon(); // Set correct icon on load
            // Show the correct tab based on PHP variable
            var activeTab = '<?= $activeTab ?>';
            showForm(activeTab);
        });

        // Show signup success modal if signup was successful
        <?php if (!empty($successMessage) && isset($memberNumber)): ?>
        window.addEventListener('DOMContentLoaded', function() {
            document.getElementById('signupSuccessModal').style.display = 'flex';
        });
        function closeSignupModal() {
            document.getElementById('signupSuccessModal').style.display = 'none';
            window.location.href = 'login.php';
        }
        <?php endif; ?>

        function updateContactInputType() {
            var type = document.getElementById('contactType').value;
            var input = document.getElementById('contactInfo');
            if (type === 'email') {
                input.type = 'email';
                input.removeAttribute('pattern');
                input.placeholder = 'Email Address';
                input.inputMode = 'email';
            } else {
                input.type = 'tel';
                input.setAttribute('pattern', '(\\+\\d{1,3}[- ]?)?\\d{7,15}');
                input.placeholder = 'Phone Number';
                input.inputMode = 'tel';
            }
        }
        document.getElementById('contactType').addEventListener('change', updateContactInputType);
        document.addEventListener('DOMContentLoaded', updateContactInputType);

        function debounce(func, wait) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        const emailInput = document.getElementById('contactInfo');
        const usernameInput = document.getElementById('username');
        const emailMsg = document.getElementById('email-taken-msg');
        const usernameMsg = document.getElementById('username-taken-msg');

        function checkEmail() {
            const email = emailInput.value.trim();
            if (email === '' || document.getElementById('contactType').value !== 'email') {
                emailMsg.style.display = 'none';
                return;
            }
            fetch('check_user.php?email=' + encodeURIComponent(email))
                .then(res => res.json())
                .then(data => {
                    if (data.emailTaken) {
                        emailMsg.textContent = 'Contact information is already registered.';
                        emailMsg.style.display = 'block';
                    } else {
                        emailMsg.textContent = '';
                        emailMsg.style.display = 'none';
                    }
                });
        }

        function checkUsername() {
            const username = usernameInput.value.trim();
            if (username === '') {
                usernameMsg.style.display = 'none';
                return;
            }
            fetch('check_user.php?username=' + encodeURIComponent(username))
                .then(res => res.json())
                .then(data => {
                    if (data.usernameTaken) {
                        usernameMsg.textContent = "Username '" + username + "' is already taken.";
                        usernameMsg.style.display = 'block';
                    } else {
                        usernameMsg.textContent = '';
                        usernameMsg.style.display = 'none';
                    }
                });
        }

        emailInput.addEventListener('input', debounce(checkEmail, 400));
        usernameInput.addEventListener('input', debounce(checkUsername, 400));
        document.getElementById('contactType').addEventListener('change', function() {
            if (this.value === 'email') {
                checkEmail();
            } else {
                emailMsg.style.display = 'none';
            }
        });
    </script>
</body>
</html>

