<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $currentPassword = $_POST['currentPassword'] ?? '';
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // Only handle password change, username is not editable
    $error = '';
    $passwordChanged = false;
    if (!empty($currentPassword)) {
        if (!password_verify($currentPassword, $user['password'])) {
            $error = "Current password is incorrect.";
        } elseif (empty($newPassword)) {
            $error = "New password is required.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "New passwords do not match.";
        } elseif (strlen($newPassword) < 8 || 
                 !preg_match('/[A-Z]/', $newPassword) || 
                 !preg_match('/[a-z]/', $newPassword) || 
                 !preg_match('/\d/', $newPassword) || 
                 !preg_match('/[\W_]/', $newPassword)) {
            $error = "Password must be at least 8 characters long and include uppercase, lowercase, digit, and special character.";
        } else {
            $passwordChanged = true;
        }
    }

    if (empty($error) && $passwordChanged) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        if (updateUser($user['username'], ['password' => $hashedPassword])) {
            $_SESSION['user'] = getUserByUsername($user['username']);
            $message = "Account updated successfully!";
        } else {
            $error = "Failed to update password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - Travel Auth</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #12649e;
            --primary-dark: #993503;
            --accent-color: #fdcb66;
            --sky-color: #fdcb6622;
            --text-color: #000000;
            --border-color: #4b4b4b;
            --background-color: #fdcb6633;
            --shadow-color: rgba(18,100,158,0.10);
            --success-color: #12649e;
            --error-color: #993503;
        }
        
        .account-container {
            max-width: 600px;
            margin: 40px auto;
            display: grid;
            gap: 2rem;
        }
        
        .account-card {
            background: var(--background-color);
            color: var(--text-color);
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 16px var(--shadow-color);
            padding: 32px;
        }
        
        .account-header {
            margin-bottom: 32px;
        }
        
        .account-header h1 {
            margin: 0;
            color: var(--text-color);
            font-size: 1.8rem;
        }
        
        .account-header p {
            margin: 8px 0 0;
            color: #666;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-color);
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 18px;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(0, 151, 167, 0.1);
        }
        
        .btn, .btn-primary {
            background: var(--primary-color);
            color: var(--accent-color);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.2s;
        }
        
        .btn:hover, .btn-primary:hover {
            background: var(--primary-dark);
            color: var(--accent-color);
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        
        .alert-error {
            background: #ffebee;
            color: var(--error-color);
            border-left: 4px solid var(--error-color);
        }
        
        .btn-primary {
            width: 100%;
            margin-top: 16px;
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
        
        .section-divider {
            height: 1px;
            background: var(--border-color);
            margin: 32px 0;
        }
        
        .section-title {
            font-size: 1.2rem;
            color: var(--text-color);
            margin-bottom: 16px;
            font-weight: 500;
        }
        
        .show-hide {
            color: #888;
            font-size: 1.1rem;
        }
        
        .show-hide:active {
            color: var(--primary-color);
        }
        
        @media (max-width: 700px) {
            .account-container {
                max-width: 98vw;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="main-content">
        <div class="account-container">
            <div class="account-card">
                <div class="account-header">
                    <h1>Account Settings</h1>
                    <p>Manage your account preferences and security settings</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="section-title">Account Information</div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" 
                               value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                    </div>
                    
                    <div class="section-divider"></div>
                    
                    <div class="section-title">Change Password</div>
                    <div class="form-group">
                        <label for="currentPassword">Current Password</label>
                        <div style="position:relative;display:flex;align-items:center;">
                            <input type="password" id="currentPassword" name="currentPassword" class="form-control" required style="flex:1;">
                            <button type="button" class="show-hide" onclick="togglePassword('currentPassword', this)" aria-label="Toggle password visibility" style="position:absolute;right:10px;background:none;border:none;cursor:pointer;padding:0;">
                                <i class="fas fa-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <div style="position:relative;display:flex;align-items:center;">
                            <input type="password" id="newPassword" name="newPassword" class="form-control" required style="flex:1;">
                            <button type="button" class="show-hide" onclick="togglePassword('newPassword', this)" aria-label="Toggle password visibility" style="position:absolute;right:10px;background:none;border:none;cursor:pointer;padding:0;">
                                <i class="fas fa-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="password-requirements" id="password-requirements" role="group" aria-label="Password requirements">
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
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password</label>
                        <div style="position:relative;display:flex;align-items:center;">
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required style="flex:1;">
                            <button type="button" class="show-hide" onclick="togglePassword('confirmPassword', this)" aria-label="Toggle password visibility" style="position:absolute;right:10px;background:none;border:none;cursor:pointer;padding:0;">
                                <i class="fas fa-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('newPassword').addEventListener('input', function(e) {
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
    </script>
</body>
</html> 

<?php include 'footer.php'; ?> 