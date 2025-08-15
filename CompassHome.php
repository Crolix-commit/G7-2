<?php include 'header.php'; ?>

<div class="main-content">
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
    
    .hero-content { max-width: 800px; padding: 2rem; text-align: center; }
    .hero h1 { font-size: 3rem; margin-bottom: 1rem; }
    .hero p { font-size: 1.2rem; margin-bottom: 2rem; }
    .cta-button {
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
        text-decoration: none !important;
        margin-left: auto;
        margin-right: auto;
    }
    .cta-button:hover {
        background: var(--primary-dark);
        color: var(--accent-color);
        transform: translateY(-2px) scale(1.03);
        text-decoration: none !important;
    }
    .features { max-width: 1200px; margin: 4rem auto; padding: 0 2rem; }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-top: 2rem;
    }
    .feature-card {
        background: var(--background-color);
        color: var(--text-color);
        border: 1.5px solid var(--secondary-color);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        text-align: center; /* Centers everything inside */
        position: relative; /* Allows positioning of child elements */
    }

    .feature-card:hover { transform: translateY(-5px); }
    .feature-image {
    width: 100%;              /* Full width of container */
    height: 200px;            /* Fixed height crop */
    object-position: center;  /* Adjust vertical position of crop */
}
    .feature-content { padding: 1.5rem; }
    .feature-content h3 { color: var(--secondary-color); margin-bottom: 1rem; }
    @media (max-width: 1024px) {
        .features-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .hero h1 { font-size: 2rem; }
        .features-grid { grid-template-columns: 1fr; }
    }
    /* Slideshow container */
.destination-slideshow {
    width: 84%;
    margin: 2rem auto;
    position: relative;
}

.slideshow-container {
    position: relative;
    height: 400px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

/* Individual slides */
.slide {
    position: absolute;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 0.8s ease-in-out;
     transition: opacity 0.3s ease, transform 0.3s ease;
}

.slide:hover {
    opacity: 0.8; /* Reduce opacity */
    cursor: pointer; /* Indicate that the slide is clickable */
    transform: scale(1.05); /* Optionally, add a slight zoom effect to indicate interaction */
}
.hero-slide:hover {
    opacity: 1; /* Hero slide remains fully opaque */
    transform: none; /* No scaling on hover for hero slide */
}
.slide.active {
    opacity: 1;
    z-index: 1;
}

/* Text label for non-hero slides */
.label {
    position: absolute;
    bottom: 20px;
    left: 30px;
    font-size: 1.5rem;
    font-weight: bold;
    color: white;
    text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.8);
}

/* Arrows */
.arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.5);
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    padding: 10px 15px;
    border-radius: 50%;
    z-index: 2;
}

.arrow.left {
    left: 10px;
}

.arrow.right {
    right: 10px;
}

.arrow:hover {
    background: rgba(0, 0, 0, 0.7);
}

/* Hero-specific styling reused for first slide */
.hero-slide {
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('Assets/images/mountain.jpg?v=2');
    background-size: cover;
    background-position: center;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.hero-slide .hero-content {
    max-width: 800px;
    padding: 2rem;
}

.hero-slide h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.hero-slide p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .hero-slide h1 {
        font-size: 2rem;
    }

    .label {
        font-size: 1rem;
    }

    .slideshow-container {
        height: 300px;
    }
}
.feature-card-link {
  text-decoration: none;
  color: inherit; /* Inherit color from parent (not blue) */
  display: block;
}
.feature-card:nth-child(odd) {
    background: var(--background-color);
    color: var(--text-color);
}
.feature-card:nth-child(even) {
    background: var(--card-bg);
    color: var(--accent-color);
}
</style>

<section class="destination-slideshow">
    <div class="slideshow-container" id="carousel">

        <!-- HERO as FIRST SLIDE -->
        <div class="slide active hero-slide">
            <div class="hero-content">
                <h1>Your Adventure Awaits</h1>
                <p>Discover the world's most exciting destinations with Compass Travel</p>
                <a href="TripPlanner.php" class="cta-button">Start Planning</a>
            </div>
        </div>

        <!-- OTHER DESTINATION SLIDES WITH LINKS -->
        <a href="Detail_Surf.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/california.jpg?v=2');">
                <div class="label">California, USA</div>
            </div>
        </a>

        <a href="Detail_mtnBike.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/newzealand.jpg?v=2');">
                <div class="label">New Zealand</div>
            </div>
        </a>

        <a href="Detail_rockClimb.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/wyoming.jpg?v=2');">
                <div class="label">Wyoming, USA</div>
            </div>
        </a>

        <a href="TripPlanner.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/califronia.jpg?v=2');">
                <div class="label">California, USA</div>
            </div>
        </a>

        <a href="TripPlanner.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/whistler.jpg?v=2');">
                <div class="label">Whistler, Canada</div>
            </div>
        </a>

        <a href="TripPlanner.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/bali.jpg?v=2');">
                <div class="label">Bali, Indonesia</div>
            </div>
        </a>

        <a href="TripPlanner.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/alaska.jpg?v=2');">
                <div class="label">Alaska, USA</div>
            </div>
        </a>

        <a href="TripPlanner.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/colorado.jpg?v=2');">
                <div class="label">Colorado, USA</div>
            </div>
        </a>

        <a href="TripPlanner.php" class="slide-link">
            <div class="slide" style="background-image: url('Assets/images/interlaken.jpg?v=2');">
                <div class="label">Interlaken, Switzerland</div>
            </div>
        </a>

        <!-- NAVIGATION ARROWS -->
        <button class="arrow left" onclick="prevSlide()">&#10094;</button>
        <button class="arrow right" onclick="nextSlide()">&#10095;</button>
    </div>
</section>

<section class="features">
    <h2>Featured Adventures</h2>
    <div class="features-grid">

        <!-- Rock Climbing Card -->
        <a href="Detail_rockClimb.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/climber1.jpg?v=2" alt="Rock Climbing" class="feature-image climber-image">
                <div class="feature-content">
                    <h3>Rock Climbing</h3>
                    <p>Experience the thrill of scaling majestic peaks with our expert guides.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- Mountain Biking Card -->
        <a href="Detail_mtnBike.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/bike1.jpg?v=2" alt="Mountain Biking" class="feature-image">
                <div class="feature-content">
                    <h3>Mountain Biking</h3>
                    <p>Conquer challenging trails and enjoy breathtaking views.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- Surfing Card -->
        <a href="Detail_Surf.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/surf1.jpg?v=2" alt="Surfing" class="feature-image">
                <div class="feature-content">
                    <h3>Surfing</h3>
                    <p>Ride the perfect waves in some of the world's best surf spots.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- Hiking Card -->
        <a href="Detail_hiking.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/hiking.jpg?v=2" alt="Hiking" class="feature-image">
                <div class="feature-content">
                    <h3>Hiking</h3>
                    <p>Explore scenic trails and discover hidden natural wonders.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- Camping Card -->
        <a href="Detail_camping.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/camping.jpg?v=2" alt="Camping" class="feature-image">
                <div class="feature-content">
                    <h3>Camping</h3>
                    <p>Connect with nature under the stars in beautiful locations.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- Kayaking Card -->
        <a href="Detail_kayaking.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/kayaking1.jpg?v=2" alt="Kayaking" class="feature-image">
                <div class="feature-content">
                    <h3>Kayaking</h3>
                    <p>Navigate through stunning waterways and coastal adventures.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- Skiing Card -->
        <a href="Detail_skiing.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/skiing.jpg" alt="Skiing" class="feature-image">
                <div class="feature-content">
                    <h3>Skiing</h3>
                    <p>Carve through pristine snow on world-class slopes.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- White Water Rafting Card -->
        <a href="Detail_rafting.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/rafting.jpg" alt="White Water Rafting" class="feature-image">
                <div class="feature-content">
                    <h3>White Water Rafting</h3>
                    <p>Experience the thrill of navigating through exciting rapids.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

        <!-- Paragliding Card -->
        <a href="Detail_paragliding.php" class="feature-card-link"> 
            <div class="feature-card">
                <img src="Assets/images/paragliding.jpg" alt="Paragliding" class="feature-image">
                <div class="feature-content">
                    <h3>Paragliding</h3>
                    <p>Soar through the skies and enjoy breathtaking aerial views.</p>
                    <br>
                    <span class="cta-button">Learn More</span>
                </div>
            </div>
        </a>

    </div>
</section>

<script>
    let slides = document.querySelectorAll(".slide");
let currentSlide = 0;
let slideInterval = setInterval(nextSlide, 5000); // every 5 seconds

// Function to show the slide
function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle("active", i === index);
    });
}

// Go to the next slide
function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
}

// Go to the previous slide
function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
}

// Pause the slideshow when hovering over a slide
function pauseSlideShow() {
    clearInterval(slideInterval);
}

// Resume the slideshow when hover ends
function resumeSlideShow() {
    slideInterval = setInterval(nextSlide, 5000); // Resume the slideshow every 5 seconds
}

// Add event listeners to the slideshow container to pause on hover
document.querySelector(".slideshow-container").addEventListener("mouseover", pauseSlideShow);
document.querySelector(".slideshow-container").addEventListener("mouseout", resumeSlideShow);
</script>
</div>

<?php include 'footer.php'; ?> 