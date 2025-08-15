<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Auth</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    :root {
        --primary-color: #12649e;
        --primary-dark: #993503;
        --accent-color: #fdcb66;
        --secondary-color: #4b4b4b;
        --text-color: #000000;
        --background-color: #fdcb66;
        --card-bg: #4b4b4b;
        --header-bg: linear-gradient(90deg, #993503 0%, #12649e 100%);
        --footer-bg: #993503;
        --footer-accent: #fdcb66;
        --sky-color: #fdcb6622;
        --shadow-color: rgba(0, 0, 0, 0.15);
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, var(--sky-color) 0%, #ffffff 100%);
        min-height: 100vh;
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    /* Decorative overlay */
    body::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 0;
        background: url('data:image/svg+xml;utf8,<svg width="600" height="400" xmlns="http://www.w3.org/2000/svg"><path d="M50,200 Q150,100 250,200 T450,200" fill="none" stroke="%234b4b4b" stroke-width="4" opacity="0.15"/><circle cx="300" cy="100" r="30" fill="%23fdcb66" opacity="0.12"/><rect x="400" y="250" width="80" height="40" rx="20" fill="%2312649e" opacity="0.08"/></svg>') repeat;
        pointer-events: none;
    }

    .header {
        width: 100%;
        background: var(--header-bg);
        border-bottom: 4px solid var(--accent-color);
        padding: 10px 0;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--accent-color);
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .logo svg {
        width: 30px;
        height: 30px;
    }

    .nav-links {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .nav-links a {
        color: var(--accent-color);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease-in-out;
    }

    .nav-links a:hover {
        color: #ffffff;
    }

    .nav-links a.active {
        background: var(--primary-color);
        color: #ffffff;
        border-radius: 999px;
        padding: 6px 22px;
        font-weight: bold;
        box-shadow: 0 2px 8px var(--shadow-color);
        transition: background 0.2s, color 0.2s;
    }

    .user-menu {
        position: relative;
        display: inline-block;
    }

    .user-menu-button {
        display: flex;
        align-items: center;
        gap: 8px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 4px;
        transition: background-color 0.2s;
    }

    .user-menu-button:hover {
        background-color: var(--background-color);
    }

    .user-menu-content {
        display: none;
        position: absolute;
        right: 0;
        background-color: var(--primary-dark);
        min-width: 200px;
        box-shadow: 0 2px 10px var(--shadow-color);
        border-radius: 8px;
        z-index: 1000;
        margin-top: 8px;
    }

    .user-menu-content.show {
        display: block;
    }

    .user-menu-content a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        color: var(--text-color);
        text-decoration: none;
        transition: background-color 0.2s, color 0.2s;
    }

    .user-menu-content a:hover {
        background-color: var(--sky-color);
        color: var(--primary-color);
    }

    .user-menu-content a i {
        width: 20px;
        text-align: center;
    }

    .user-menu-content .divider {
        height: 1px;
        background-color: var(--primary-color);
        margin: 4px 0;
    }

    @media (max-width: 600px) {
        .header-content {
            flex-direction: column;
            gap: 10px;
        }

        .nav-links {
            flex-direction: column;
            align-items: center;
        }

        .user-menu-content {
            right: -50%;
        }
    }

    /* Visual polish using palette */
    .header, .header-content, .logo, .nav-links a, .brand-graphic, .brand-graphic svg,
    .brand-graphic svg text, .brand-graphic svg tspan {
        color: #fff;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        fill: #fff;
    }

    .header .nav-links a,
    .header .nav-links a.active {
        color: var(--accent-color);
    }

    .header .brand-graphic svg text,
    .header .brand-graphic svg tspan {
        fill: var(--accent-color);
        stroke: var(--primary-color);
    }

    .header .brand-graphic {
        filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.2));
    }
</style>

</head>
    <header class="header">
        <div class="header-content">
            <div class="logo">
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
                Travel Auth
            </div>
            <nav class="nav-links">
                <a href="CompassHome.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'CompassHome.php' ? 'active' : ''; ?>">Home</a>
                <a href="TripPlanner.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'TripPlanner.php' ? 'active' : ''; ?>">Trip Planner</a>
                <a href="Destinations.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'Destinations.php' ? 'active' : ''; ?>">Destinations</a>
                <a href="Travelog.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'Travelog.php' ? 'active' : ''; ?>">Travel Logs</a>
                <a href="#contact-info" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact Us</a>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                    <div class="user-menu">
                        <button class="user-menu-button" onclick="toggleUserMenu()">
                            <i class="fas fa-user-circle"></i>
                            <?php echo htmlspecialchars($_SESSION['user']['username']); ?>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-menu-content" id="userMenu">
                            <a href="profile.php">
                                <i class="fas fa-user"></i>
                                Profile Settings
                            </a>
                            <a href="account.php">
                                <i class="fas fa-cog"></i>
                                Account Settings
                            </a>
                            <div class="divider"></div>
                            <a href="logout.php">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" style="font-weight:600;color:var(--background-color);margin-left:18px;">
                        <i class="fas fa-sign-in-alt"></i> Login / Sign Up
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('show');
            
            // Close menu when clicking outside
            document.addEventListener('click', function closeMenu(e) {
                if (!e.target.closest('.user-menu')) {
                    menu.classList.remove('show');
                    document.removeEventListener('click', closeMenu);
                }
            });
        }
    </script> 