<?php
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - Travel Auth</title>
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
        .terms-wrapper {
            background: var(--background-color);
            color: var(--text-color);
            border: 1.5px solid var(--secondary-color);
            border-radius: 24px;
            box-shadow: 0 8px 32px var(--shadow-color);
            padding: 36px 32px 32px 32px;
            margin: 48px 0;
            max-width: 600px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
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
        h1 {
            color: var(--primary-color);
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 18px;
            text-align: center;
        }
        .terms-content {
            color: #333;
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 18px;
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
        @media (max-width: 700px) {
            .terms-wrapper {
                padding: 18px 8px 18px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="terms-wrapper">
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
        <h1><i class="fas fa-file-contract"></i> Terms & Conditions</h1>
        <div class="terms-content">
            <ol style="padding-left: 1.2em;">
                <li><b>Eligibility</b><br>
                    To use this website, you must be at least 18 years old. By using Compass, you confirm that you meet this age requirement and agree to comply with all applicable laws and regulations.
                </li>
                <li><b>Our Services</b><br>
                    Compass offers personalized trip planning services, including itinerary creation, activity recommendations, accommodation suggestions, and booking assistance. All services depend on availability and may be subject to additional provider-specific terms.
                </li>
                <li><b>User Responsibilities</b><br>
                    When using Compass, you agree to:
                    <ul style="margin-top: 0.5em; margin-bottom: 0.5em;">
                        <li>Provide accurate, up-to-date, and complete information when prompted.</li>
                        <li>Use our platform solely for personal, non-commercial purposes.</li>
                        <li>Protect your account login credentials and notify us of any unauthorized use.</li>
                        <li>Refrain from any activity that disrupts or attempts to compromise our site's security or functionality.</li>
                    </ul>
                </li>
                <li><b>Bookings & Payments</b><br>
                    Bookings facilitated through Compass are subject to availability and confirmation by third-party providers. Prices are dynamic and may change without prior notice. Payment terms vary by provider and will be clearly outlined at the time of booking.
                </li>
                <li><b>Cancellations & Refunds</b><br>
                    Each service provider has unique cancellation and refund policies. Please review these terms carefully before confirming any bookings. Some reservations may be non-refundable or may incur cancellation fees.
                </li>
                <li><b>Travel Documentation</b><br>
                    You are responsible for ensuring you have all required travel documents, including valid passports, visas, and health certifications. Compass is not responsible for any issues arising from incomplete or incorrect travel documentation.
                </li>
                <li><b>Third-Party Services</b><br>
                    Many of the services recommended or booked through Compass are fulfilled by third-party providers. We do not control and are not liable for their operations or service outcomes. Always review their policies before booking.
                </li>
                <li><b>Intellectual Property</b><br>
                    All content on this website, including text, graphics, branding, and layout, is the property of Compass or its licensors and is protected by copyright and trademark laws. You may not copy, reproduce, or redistribute any content without our prior written consent.
                </li>
                <li><b>Limitation of Liability</b><br>
                    Compass shall not be held responsible for any direct, indirect, incidental, or consequential damages that may result from the use of our website or the services booked through it.
                </li>
                <li><b>Changes to These Terms</b><br>
                    We reserve the right to update these Terms and Conditions at any time. Any changes will be published on this page with the revised effective date. Continued use of the website indicates your acceptance of the updated terms.
                </li>
                <li><b>Governing Law</b><br>
                    These Terms shall be governed and interpreted according to the laws of the Philippines, regardless of your location or conflict of law principles.
                </li>
            </ol>
        </div>
        <div class="back-link">
            <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Login/Signup</a>
        </div>
    </div>
</body>
</html> 