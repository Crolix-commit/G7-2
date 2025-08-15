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
    input[type="email"] {
        width: 90%;
        padding: 0.8rem;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }
    input[type="email"]:focus {
        border-color: var(--primary-color);
        outline: none;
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
</style>
<?php
require_once 'db.php';
require_once 'mail_config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    
    if ($email) {
        $user = getUserByContactInfo($email);
        
        if ($user) {
            $token = createResetToken($user['id']);
            
            $result = sendPasswordResetEmail($email, $token);
            if ($result === true) {
                $message = "Password reset instructions have been sent to your email.";
            } else {
                $error = $result;
            }
        } else {
            $error = "No account found with that email address.";
        }
    } else {
        $error = "Please enter a valid email address.";
    }
}
?>
<main class="centered-form-container">
    <div class="form-card">
        <h1 style="text-align:center;">Forgot Password</h1>
        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="email" style="font-weight:600;">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Input your email address">
            </div>
            <button type="submit" style="margin-top:0.5rem;">Reset Password</button>
        </form>
        <a href="login.php" class="back-link" style="text-align:center;">Back to Login</a>
    </div>
</main>
<?php include 'footer.php'; ?>

