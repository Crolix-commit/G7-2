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
            --border-color: #4b4b4b;
            --shadow-color: rgba(18,100,158,0.10);
        }
        /* Sticky footer layout: wrap your main content in <div class='main-content'> ... </div> */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1 0 auto;
            margin-top: 80px; /* Add margin to account for fixed header */
        }
        .footer {
            width: 100%;
            background: var(--footer-bg);
            border-top: 4px solid var(--primary-color);
            box-shadow: 0 -2px 10px var(--shadow-color);
            padding: 30px 0; /* Increased padding for better spacing */
            text-align: center;
            flex-shrink: 0;
            position: relative;
            bottom: 0;
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            gap: 25px; /* Increased gap between sections */
            align-items: center;
        }
        .footer p, .footer svg {
            color: var(--footer-accent);
            fill: var(--footer-accent);
            font-size: 0.9rem;
            margin: 0;
        }
        .footer svg {
            width: 20px;
            height: 20px;
            vertical-align: middle;
            margin-right: 5px;
        }
        .footer-contact {
            display: flex;
            justify-content: center;
            gap: 40px; /* Increased gap between contact items */
            flex-wrap: wrap;
            width: 100%; /* Allow contact items to spread */
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 25px; /* Increased gap between social icons */
            margin-top: 10px;
        }
        .social-icons a {
            color: var(--footer-accent);
            font-size: 28px; /* Slightly larger icons */
            transition: color 0.3s ease;
        }
        .social-icons a:hover {
            color: var(--primary-color);
        }
        .footer-bottom-text {
            margin-top: 20px; /* Space above copyright */
            font-size: 0.9rem;
            color: var(--footer-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .footer-bottom-text svg {
             width: 18px;
             height: 18px;
             fill: var(--footer-accent);
        }
        /* New styles for the expanded footer layout */
        .footer-content-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
            width: 100%;
            max-width: 1000px; /* Limit width for larger screens */
            margin-bottom: 20px; /* Space between contact sections and copyright */
        }
        .footer-section {
            flex: 1;
            min-width: 250px; /* Minimum width before wrapping */
            text-align: left;
        }
        .footer-section h3 {
            color: var(--footer-accent);
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.2rem;
            border-bottom: 1px solid var(--footer-accent);
            padding-bottom: 5px;
        }
        .footer-section p, .footer-section a {
            color: var(--footer-accent);
            text-decoration: none;
            font-size: 0.95rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .footer-section a:hover {
            text-decoration: underline;
        }
        .footer-section i {
            color: var(--footer-accent);
        }
        .contact-form label {
            display: block;
            color: var(--footer-accent);
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        .contact-form input[type="text"], .contact-form input[type="email"], .contact-form textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid var(--primary-color);
            border-radius: 4px;
            background-color: #ffffff22; /* Slightly transparent white */
            color: var(--text-color); /* Dark text color for input */
        }
        .contact-form textarea {
            resize: vertical;
            min-height: 80px;
        }
         .contact-form input[type="text"]::placeholder, .contact-form input[type="email"]::placeholder, .contact-form textarea::placeholder {
            color: var(--secondary-color);
         }
        .contact-form button {
            background-color: var(--accent-color);
            color: var(--primary-dark);
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }
        .contact-form button:hover {
            background-color: #ffdd88; /* Lighter shade on hover */
        }
        .social-links-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .social-links-list a {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--footer-accent);
            font-size: 0.95rem;
            text-decoration: none;
        }
        .social-links-list a i {
            font-size: 20px; /* Slightly larger icon in list */
        }
         .social-links-list a:hover {
            text-decoration: underline;
         }

        @media (max-width: 768px) {
            .footer-content-container {
                flex-direction: column;
                align-items: center;
            }
            .footer-section {
                width: 80%; /* Make sections take more width on small screens */
                min-width: auto;
                text-align: center; /* Center text for stacked sections */
            }
            .footer-section p, .footer-section a {
                 justify-content: center; /* Center text and icons */
            }
             .contact-form input[type="text"], .contact-form input[type="email"], .contact-form textarea {
                width: calc(100% - 16px); /* Adjust width for padding */
            }
        }
        /* Subtle map overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 0;
            background: url('data:image/svg+xml;utf8,<svg width="600" height="400" xmlns="http://www.w3.org/2000/svg"><path d="M50,200 Q150,100 250,200 T450,200" fill="none" stroke="%23b2ebf2" stroke-width="4" opacity="0.2"/><circle cx="300" cy="100" r="30" fill="%23ffb300" opacity="0.12"/><rect x="400" y="250" width="80" height="40" rx="20" fill="%230097a7" opacity="0.08"/></svg>') repeat;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <footer class="footer" id="contact-info">
        <div class="footer-content">
             <div class="footer-content-container">
                <div class="footer-section">
                    <h3>Our office</h3>
                    <p><i class="fas fa-phone"></i> +63 912 345 6789</p>
                    <p><i class="fas fa-envelope"></i> contact@travelauth.com</p>
                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        123 Travel Street,<br> Manila, Philippines
                    </p>
                </div>
                <div class="footer-section contact-form">
                    <h3>Say hello</h3>
                    <form action="submit_contact.php" method="POST"> <!-- Replace with your form handler -->
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>

                        <label for="telephone">Telephone</label>
                        <input type="text" id="telephone" name="telephone">

                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>

                        <label for="comment">Comment</label>
                        <textarea id="comment" name="comment" required></textarea>

                        <button type="submit">Submit</button>
                    </form>
                </div>
                <div class="footer-section">
                    <h3>Keep connected</h3>
                    <div class="social-links-list">
                         <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i> Twitter</a>
                         <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i> Facebook</a>
                         <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i> Instagram</a>
                         <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin"></i> LinkedIn</a>
                    </div>
                </div>
             </div>
            <p class="footer-bottom-text">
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
                &copy; 2025 Travel Auth. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html> 