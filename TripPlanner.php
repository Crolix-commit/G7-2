<?php
session_start();
include 'header.php';
require_once 'config.php';

// Create trip_plans table if it doesn't exist
$create_trip_plans_table = "CREATE TABLE IF NOT EXISTS trip_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    activities TEXT NOT NULL,
    preferred_dates DATE,
    duration VARCHAR(50),
    group_size INT,
    experience_level VARCHAR(50),
    special_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

try {
    $pdo->exec($create_trip_plans_table);
} catch(PDOException $e) {
    error_log("Error creating trip_plans table: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_trip'])) {
    try {
        $user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $city = $_POST['city'];
        $country = $_POST['country'];
        $activities = implode(', ', $_POST['activity']);
        $preferred_dates = $_POST['dates'];
        $duration = $_POST['duration'];
        $group_size = $_POST['group-size'];
        $experience_level = $_POST['experience'];
        $special_notes = $_POST['notes'];

        $stmt = $pdo->prepare("INSERT INTO trip_plans (user_id, city, country, activities, preferred_dates, duration, group_size, experience_level, special_notes) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([$user_id, $city, $country, $activities, $preferred_dates, $duration, $group_size, $experience_level, $special_notes]);
        
        echo "<script>
            alert('Thank you for choosing Travel Auth for your journey! Your trip plan has been saved.');
            window.location.href = 'profile.php';
        </script>";
    } catch(PDOException $e) {
        error_log("Error saving trip plan: " . $e->getMessage());
        echo "<script>alert('There was an error saving your trip plan. Please try again.');</script>";
    }
}

$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'];
?>

<!-- Add Leaflet CSS and JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<style>
    :root {
        --primary-color: #12649e;
        --primary-dark: #993503;
        --accent-color: #fdcb66;
        --secondary-color: #4b4b4b;
        --text-color: #000000;
        --background-color: #fdcb66;
        --card-bg: #4b4b4b;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Arial', sans-serif; line-height: 1.6; color: var(--text-color); }
    .planner-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 3fr 2fr;
        gap: 2rem;
        min-height: 600px;
    }
    .planner-left {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        height: 100%;
        width: 100%;
        justify-content: flex-start;
    }
    .map-container {
        width: 100%;
        height: 420px;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        background: #f4f8fb !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        border: none;
        display: flex;
        flex-direction: column;
    }
    .sidebar-content {
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        background: var(--background-color);
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        color: var(--text-color);
        border: 1.5px solid var(--secondary-color);
    }
    .planner-main {
        background-color: var(--background-color);
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        color: var(--text-color);
    }
    .step-number {
        display: inline-block;
        width: 30px;
        height: 30px;
        background-color: var(--secondary-color);
        color: white;
        border-radius: 50%;
        text-align: center;
        line-height: 30px;
        margin-right: 1rem;
    }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
    }
    #map {
        width: 100%;
        height: 100%;
        border-radius: 16px;
        box-shadow: none;
        border: none;
        background: #fff !important;
        margin: 0;
    }
    .location-info {
        background: white;
        padding: 12px 16px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        border: 1px solid #e0e0e0;
        margin-top: 0.5rem;
        display: none;
        font-size: 0.98rem;
    }
    .location-info.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .location-info h3 {
        color: var(--primary-color);
        margin-bottom: 6px;
        font-size: 1.1rem;
    }
    .location-info p {
        color: #666;
        font-size: 0.97rem;
    }
    .cta-button, button[type="submit"] {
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
    .cta-button:hover, button[type="submit"]:hover {
        background: var(--primary-dark);
        color: var(--accent-color);
        transform: translateY(-2px) scale(1.03);
    }
    @media (max-width: 900px) {
        .planner-container {
            grid-template-columns: 1fr !important;
            gap: 1.5rem;
        }
        .planner-left, .planner-right {
            max-width: 100%;
        }
        .map-container {
            height: 320px;
        }
    }
</style>

<div class="main-content">
<main class="planner-container">
    <aside class="planner-left">
        <div class="sidebar-content">
            <h2>Plan Your Adventure</h2>
            <p>Search for your destination and select activities to start planning your perfect adventure.</p>
        </div>
        <div class="map-container">
            <div id="map"></div>
            <div class="location-info" id="location-info">
                <h3 id="location-name"></h3>
                <p id="location-details"></p>
            </div>
        </div>
    </aside>

    <section class="planner-main">
        <form method="post" action="" id="trip-planner-form">
            <div class="form-section">
                <h3><span class="step-number">1</span>Choose Your Destination</h3>
                <div class="form-group">
                    <label for="city">City or closest major city:</label>
                    <input type="text" id="city" name="city" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="country">Country or Region:</label>
                    <input type="text" id="country" name="country" class="form-control" required>
                </div>
            </div>
            <div class="form-section">
                <h3><span class="step-number">2</span>Select Activities</h3>
                <div class="form-group">
                    <label>What activities interest you?</label>
                    <div class="activity-options" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-top: 1rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="rock-climbing"> Rock Climbing
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="mountain-biking"> Mountain Biking
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="surfing"> Surfing
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="kayaking"> Kayaking
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="hiking"> Hiking
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="camping"> Camping
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="skiing"> Skiing
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="rafting"> White Water Rafting
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: #f8f8f8; border-radius: 5px; cursor: pointer;">
                            <input type="checkbox" name="activity[]" value="paragliding"> Paragliding
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="dates">Preferred Dates:</label>
                    <input type="date" id="dates" name="dates" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="duration">Trip Duration:</label>
                    <select id="duration" name="duration" class="form-control" required>
                        <option value="weekend">Weekend</option>
                        <option value="week">1 Week</option>
                        <option value="two-weeks">2 Weeks</option>
                        <option value="month">1 Month</option>
                    </select>
                </div>
            </div>
            <div class="form-section">
                <h3><span class="step-number">3</span>Additional Information</h3>
                <div class="form-group">
                    <label for="group-size">Group Size:</label>
                    <input type="number" id="group-size" name="group-size" class="form-control" min="1" max="20" required>
                </div>
                <div class="form-group">
                    <label for="experience">Experience Level:</label>
                    <select id="experience" name="experience" class="form-control" required>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                        <option value="expert">Expert</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="notes">Special Requirements or Notes:</label>
                    <textarea id="notes" name="notes" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <button type="submit" name="submit_trip" class="cta-button">Plan My Adventure</button>
        </form>
    </section>
</main>
</div>

<script>
// Initialize the map and set its view to a default location and zoom
var map = L.map('map').setView([20, 0], 2);

// Add OpenStreetMap tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap'
}).addTo(map);

// Form validation
document.getElementById('trip-planner-form').addEventListener('submit', function(e) {
    const activities = document.querySelectorAll('input[name="activity[]"]:checked');
    if (activities.length === 0) {
        e.preventDefault();
        alert('Please select at least one activity.');
        return false;
    }
    return true;
});

// Add a marker
var marker;

// Function to search for a location
// Function to search for a location
async function searchLocation(query) {
    try {
        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data && data.length > 0) {
            const location = data[0];
            const lat = parseFloat(location.lat);
            const lon = parseFloat(location.lon);
            
            // Update map view
            map.setView([lat, lon], 12);
            
            // Update marker
            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker([lat, lon]).addTo(map);
            
            // Update location info
            const locationInfo = document.getElementById('location-info');
            const locationName = document.getElementById('location-name');
            const locationDetails = document.getElementById('location-details');
            
            locationName.textContent = location.display_name;
            locationDetails.textContent = `Latitude: ${lat.toFixed(6)}, Longitude: ${lon.toFixed(6)}`;
            locationInfo.classList.add('active');
            
            return true;
        }
        return false;
    } catch (error) {
        console.error('Error searching location:', error);
        return false;
    }
}

// Function to handle input changes
function handleInputChange() {
    const city = document.getElementById('city').value;
    const country = document.getElementById('country').value;
    const searchQuery = `${city}, ${country}`.trim();
    
    if (searchQuery.length > 2) {
        searchLocation(searchQuery);
    }
}


// Debounce function
// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Add event listeners to input fields
window.addEventListener('DOMContentLoaded', function() {
    document.getElementById('city').addEventListener('input', debounce(handleInputChange, 500));
    document.getElementById('country').addEventListener('input', debounce(handleInputChange, 500));

    // Add click handler to map
    map.on('click', function(e) {
        if (marker) {
            map.removeLayer(marker);
        }
        marker = L.marker(e.latlng).addTo(map);
        
        // Reverse geocode the clicked location
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
            .then(response => response.json())
            .then(data => {
                const locationInfo = document.getElementById('location-info');
                const locationName = document.getElementById('location-name');
                const locationDetails = document.getElementById('location-details');
                
                locationName.textContent = data.display_name;
                locationDetails.textContent = `Latitude: ${e.latlng.lat.toFixed(6)}, Longitude: ${e.latlng.lng.toFixed(6)}`;
                locationInfo.classList.add('active');
                
                // Update form fields if possible
                if (data.address) {
                    // Try to get the best available place name
                    const place = data.address.city || data.address.town || data.address.village || data.address.hamlet || data.address.state || data.address.county || data.address.region || data.address.continent || data.display_name || 'No place found';
                    document.getElementById('city').value = place;
                    if (data.address.country) {
                        document.getElementById('country').value = data.address.country;
                    } else {
                        document.getElementById('country').value = '';
                    }
                } else {
                    document.getElementById('city').value = 'No place found';
                    document.getElementById('country').value = '';
                }
            });
    });
});

// Add login status from PHP
const isLoggedIn = <?php echo $is_logged_in ? 'true' : 'false'; ?>;

// Popup HTML
function showLoginPopup() {
    // Remove existing popup if any
    const oldPopup = document.getElementById('login-popup-modal');
    if (oldPopup) oldPopup.remove();
    
    const popup = document.createElement('div');
    popup.id = 'login-popup-modal';
    popup.innerHTML = `
        <div style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);z-index:9999;display:flex;align-items:center;justify-content:center;">
            <div style="background:#fff;padding:2rem 2.5rem;border-radius:10px;box-shadow:0 4px 24px rgba(0,0,0,0.18);max-width:350px;text-align:center;">
                <h2 style='color:#993503;margin-bottom:1rem;'>Login Required</h2>
                <p style='margin-bottom:1.5rem;'>You have to login.<br>Don't have an account yet? <b>Sign up</b>.</p>
                <div style='display:flex;gap:1rem;justify-content:center;'>
                    <a href='login.php' style='background:#12649e;color:#fff;padding:0.6rem 1.2rem;border-radius:5px;text-decoration:none;font-weight:600;'>Login</a>
                    <a href='login.php' style='background:#fdcb66;color:#222;padding:0.6rem 1.2rem;border-radius:5px;text-decoration:none;font-weight:600;'>Sign Up</a>
                </div>
                <button onclick="document.getElementById('login-popup-modal').remove()" style='margin-top:1.5rem;background:none;border:none;color:#993503;font-size:1.1rem;cursor:pointer;'>Close</button>
            </div>
        </div>
        --primary-color: #12649e;
        --primary-dark: #993503;
        --accent-color: #fdcb66;
        --secondary-color: #4b4b4b;
        --text-color: #000000;
        --background-color: #fdcb66;
        --card-bg: #4b4b4b;
    `;
    document.body.appendChild(popup);
}


// Intercept form submission for login check
const tripForm = document.getElementById('trip-planner-form');
tripForm.addEventListener('submit', function(e) {
    // Check activities (existing validation)
    const activities = document.querySelectorAll('input[name="activity[]"]:checked');
    if (activities.length === 0) {
        e.preventDefault();
        alert('Please select at least one activity.');
        return false;
    }
    // Check login
    if (!isLoggedIn) {
        e.preventDefault();
        showLoginPopup();
        return false;
    }
    return true;
});
</script>

<?php include 'footer.php'; ?>