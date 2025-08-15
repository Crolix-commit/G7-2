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
    $contactType = $_POST['contactType'] ?? 'email';
    $contactInfo = trim($_POST['contactInfo'] ?? '');

    // Validate input
    if (empty($contactInfo)) {
        $error = "Contact information is required.";
    } else {
        // Check if contact info is already taken by another user
        $existingUser = getUserByContactInfo($contactInfo);
        if ($existingUser && $existingUser['username'] !== $user['username']) {
            $error = "This contact information is already registered by another user.";
        } else {
            // Update user data
            if (updateUser($user['username'], [
                'contact_type' => $contactType,
                'contact_info' => $contactInfo
            ])) {
                // Refresh session user data from database
                $_SESSION['user'] = getUserByUsername($user['username']);
                $message = "Profile updated successfully!";
            } else {
                $error = "Failed to update profile. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - Travel Auth</title>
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
        
        .profile-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 2.5fr;
            gap: 2rem;
            
        
        }
        .profile-left {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        .profile-right {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            height: 100%;
        }
        
        .profile-card, .profile-card.my-trip-plans-card {
            background: var(--background-color);
            color: var(--text-color);
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 16px var(--shadow-color);
            padding: 32px;
            max-width: 370px;
            margin: 0 auto;
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 32px;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--sky-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--primary-color);
        }
        
        .profile-info h1 {
            margin: 0;
            color: var(--text-color);
            font-size: 1.8rem;
        }
        
        .profile-info .profile-meta {
            color: #666;
            margin-top: 8px;
            font-size: 1rem;
            display: inline-block;
            white-space: normal;
        }
        @media (max-width: 600px) {
            .profile-info .profile-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
            }
        }
        
        .form-group {
            margin-bottom: 20px;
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
            width: 100%;
            margin-top: 16px;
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
        
        .contact-type-selector {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            justify-content: center;
        }
        
        .contact-type-option {
            flex: 1;
            padding: 12px 0;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            min-width: 100px;
            min-height: 56px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .contact-type-option.selected {
            background: var(--sky-color);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .contact-type-option i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .btn-primary {
            background: var(--primary-color);
            color: var(--accent-color);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.2s;
            width: 100%;
            margin-top: 16px;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            color: var(--accent-color);
            transform: translateY(-2px);
        }
        
        @media (max-width: 900px) {
            .profile-container {
                grid-template-columns: 1fr !important;
                gap: 1.5rem;
            }
            .profile-left, .profile-right {
                max-width: 100%;
            }
        }
        
        .profile-card.my-trip-plans-card {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        .no-trip-plans {
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: var(--card-bg);
            color: var(--accent-color);
            border-radius: 8px;
            padding: 5rem;
            height: 100%;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="profile-container">
        <div class="profile-left">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="profile-info">
                        <h1><?php echo htmlspecialchars($user['fullname']); ?></h1>
                        <span class="profile-meta"><strong>Birthday:</strong> <?php echo date('F j, Y', strtotime($user['birthday'])); ?> | Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></span>
                    </div>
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
                <form method="post" action="">
                    <div class="form-group">
                        <label for="contactInfo">Contact Information:</label>
                        <input type="email" id="contactInfo" name="contactInfo" class="form-control" value="<?php echo htmlspecialchars($user['contact_info']); ?>" required>
                    </div>
                    <button type="submit" class="btn">Update Profile</button>
                </form>
            </div>
        </div>
        <div class="profile-right">
            <div class="profile-card my-trip-plans-card" style="margin-top: 0; max-width: 100%;">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">My Trip Plans</h2>
                <?php
                // Fetch user's trip plans
                $stmt = $pdo->prepare("SELECT * FROM trip_plans WHERE user_id = ? ORDER BY created_at DESC");
                $stmt->execute([$user['id']]);
                $trip_plans = $stmt->fetchAll();
                if (count($trip_plans) > 0):
                    foreach ($trip_plans as $plan):
                ?>
                    <div class="trip-plan-card" style="background: var(--sky-color); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
                        <h3 style="color: var(--primary-color); margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($plan['city'] . ', ' . $plan['country']); ?>
                        </h3>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <p style="margin: 0.5rem 0;"><strong>Activities:</strong> <?php echo htmlspecialchars($plan['activities']); ?></p>
                                <p style="margin: 0.5rem 0;"><strong>Duration:</strong> <?php echo htmlspecialchars($plan['duration']); ?></p>
                                <p style="margin: 0.5rem 0;"><strong>Group Size:</strong> <?php echo htmlspecialchars($plan['group_size']); ?> people</p>
                            </div>
                            <div>
                                <p style="margin: 0.5rem 0;"><strong>Preferred Dates:</strong> <?php echo date('F j, Y', strtotime($plan['preferred_dates'])); ?></p>
                                <p style="margin: 0.5rem 0;"><strong>Experience Level:</strong> <?php echo htmlspecialchars($plan['experience_level']); ?></p>
                                <p style="margin: 0.5rem 0;"><strong>Created:</strong> <?php echo date('F j, Y', strtotime($plan['created_at'])); ?></p>
                            </div>
                        </div>
                        <?php if (!empty($plan['special_notes'])): ?>
                            <div style="background: white; padding: 1rem; border-radius: 6px; margin-top: 1rem;">
                                <p style="margin: 0;"><strong>Special Notes:</strong> <?php echo nl2br(htmlspecialchars($plan['special_notes'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php
                    endforeach;
                else:
                ?>
                    <div class="no-trip-plans" style="padding: 2rem; min-height: 180px; height: auto; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <i class="fas fa-map-marked-alt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1.2rem;"></i>
                        <p style="color: var(--text-color); margin-bottom: 1rem;">You haven't created any trip plans yet.</p>
                        <a href="TripPlanner.php" class="btn" style="display: inline-block; width: auto;">Plan Your Adventure</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Handle contact type selection
        document.querySelectorAll('.contact-type-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.contact-type-option').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;
            });
        });
    </script>
</body>
</html> 
<?php include 'footer.php'; ?> 