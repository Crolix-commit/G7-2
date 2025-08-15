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
    
    .destinations-hero {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('Assets/images/world-map.jpg');
        background-size: cover;
        background-position: center;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-bottom: 3rem;
    }
    .destinations-hero h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    .destinations-hero p {
        font-size: 1.2rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .destinations-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    
    .filter-section {
        margin-bottom: 2rem;
        padding: 1rem;
        background: #f8f8f8;
        border-radius: 10px;
    }
    
    .filter-options {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .filter-button {
        min-width: 100px;
        min-height: 36px;
        font-size: 1rem;
        border-radius: 6px;
        font-weight: 600;
        border: 2px solid var(--primary-color);
        background: var(--accent-color);
        color: var(--primary-dark);
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
        box-shadow: none;
        padding: 0.5rem 1.2rem;
        width: auto;
    }
    
    .filter-button.active, .filter-button:hover {
        background: var(--primary-color);
        color: var(--accent-color);
        border-color: var(--primary-dark);
    }
    
    .destinations-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-top: 2rem;
        margin-bottom: 3rem;
    }
    
    .destination-card {
        background: var(--background-color);
        color: var(--text-color);
        border: 1.5px solid var(--secondary-color);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        position: relative;        /* So we can position button absolutely inside */
    }
    .destination-card:hover {
        transform: translateY(-5px);
    }
    
    .destination-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
    
    .destination-content {
        padding: 1.5rem;
        padding-bottom: 4rem;
        text-align: center;
    }
    
    .destination-content h3 {
        color: var(--secondary-color);
        margin-bottom: 0.5rem;
    }
    
    .destination-content p {
        color: #666;
        margin-bottom: 1rem;
    }
    
    .activities-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .activity-tag {
        background: #f0f0f0;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.9rem;
        color: #666;
    }
    
    .cta-button {
        width: auto;
        min-width: 120px;
        padding: 0.6rem 1.5rem;
        font-size: 1rem;
        border-radius: 6px;
        font-weight: bold;
        border: none;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        transition: background 0.2s, color 0.2s, transform 0.2s;
        display: inline-block;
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
    
    .destination-card:nth-child(even), .destination-card:nth-child(odd) {
        background: var(--background-color);
        color: var(--text-color);
    }
    
    @media (max-width: 1024px) {
        .destinations-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .destinations-grid {
            grid-template-columns: 1fr;
        }
        .destinations-hero h1 {
            font-size: 2rem;
        }
    }
    .main-content {
        margin-top: 80px;
    }
</style>

<main class="destinations-container">
    <br>
    <div class="filter-section">
        <h2>Filter Destinations</h2>
        <div class="filter-options">
            <button class="filter-button active" data-filter="all">All Destinations</button>
            <button class="filter-button" data-filter="north-america">North America</button>
            <button class="filter-button" data-filter="europe">Europe</button>
            <button class="filter-button" data-filter="asia">Asia</button>
            <button class="filter-button" data-filter="adventure">Adventure Level</button>
        </div>
    </div>

    <div class="destinations-grid">
        <div class="destination-card" data-region="north-america" data-adventure="adventure">
            <img src="Assets/images/california.jpg" alt="California Surfing" class="destination-image">
            <div class="destination-content">
                <h3 class="destigrid_left">California Surfing</h3>
                <p class="destigrid_left">Be ready to go on a moment's notice. We will call you when the surf is pumping and fly you out for five mornings of hurricane inspired summertime swells.</p>
                <div class="activities-tags">
                    <span class="activity-tag">Surfing</span>
                    <span class="activity-tag">Beach</span>
                    <span class="activity-tag">Adventure</span>
                </div>
                <a href="Detail_Surf.php" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="asia" data-adventure="adventure">
            <img src="Assets/images/nzmb.jpg" alt="New Zealand Mountain Biking" class="destination-image">
            <div class="destination-content">
                <h3>New Zealand Mountain Biking</h3>
                <p>Beautiful scenery combined with steep inclines and fast roads allowed for some great cycling. Don't forget the helmet!!</p>
                <div class="activities-tags">
                    <span class="activity-tag">Mountain Biking</span>
                    <span class="activity-tag">Adventure</span>
                    <span class="activity-tag">Scenic</span>
                </div>
                <a href="Detail_mtnBike.php" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="north-america" data-adventure="adventure">
            <img src="Assets/images/dtrc.jpg" alt="Devil's Tower Rock Climbing" class="destination-image">
            <div class="destination-content">
                <h3>Devil's Tower Rock Climbing</h3>
                <p>In this three day trip you'll scale the majestic cliffs of beautiful Devil's Tower, Wyoming.</p>
                <div class="activities-tags">
                    <span class="activity-tag">Rock Climbing</span>
                    <span class="activity-tag">Adventure</span>
                    <span class="activity-tag">Climbing</span>
                </div>
                <a href="Detail_rockClimb.php" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="north-america" data-adventure="adventure">
            <img src="Assets/images/yosemitee.jpg" alt="Yosemite National Park" class="destination-image">
            <div class="destination-content">
                <h3>Yosemite National Park</h3>
                <p>Experience the majesty of granite cliffs, waterfalls, and ancient sequoias in this iconic national park.</p>
                <div class="activities-tags">
                    <span class="activity-tag">Rock Climbing</span>
                    <span class="activity-tag">Hiking</span>
                    <span class="activity-tag">Camping</span>
                </div>
                <a href="TripPlanner.php?location=yosemite" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="north-america" data-adventure="adventure">
            <img src="Assets/images/whistler.jpg" alt="Whistler" class="destination-image">
            <div class="destination-content">
                <h3>Whistler, Canada</h3>
                <p>World-class skiing and mountain biking in the heart of the Canadian Rockies.</p>
                <div class="activities-tags">
                    <span class="activity-tag">Skiing</span>
                    <span class="activity-tag">Mountain Biking</span>
                    <span class="activity-tag">Hiking</span>
                </div>
                <a href="TripPlanner.php?location=whistler" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="asia" data-adventure="adventure">
            <img src="Assets/images/bali.jpg" alt="Bali" class="destination-image">
            <div class="destination-content">
                <h3>Bali, Indonesia</h3>
                <p>Surf perfect waves and explore tropical paradise in this Indonesian gem.</p>
                <div class="activities-tags">
                    <span class="activity-tag">Surfing</span>
                    <span class="activity-tag">Hiking</span>
                    <span class="activity-tag">Camping</span>
                </div>
                <a href="TripPlanner.php?location=bali" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="north-america" data-adventure="adventure">
            <img src="Assets/images/alaska.jpg" alt="Alaska" class="destination-image">
            <div class="destination-content">
                <h3>Alaska, USA</h3>
                <p>Kayak through fjords and witness incredible wildlife in America's last frontier.</p>
                <div class="activities-tags">
                    <span class="activity-tag">Kayaking</span>
                    <span class="activity-tag">Hiking</span>
                    <span class="activity-tag">Wildlife</span>
                </div>
                <a href="TripPlanner.php?location=alaska" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="north-america" data-adventure="adventure">
            <img src="Assets/images/colorado.jpg" alt="Colorado River" class="destination-image">
            <div class="destination-content">
                <h3>Colorado River</h3>
                <p>Navigate thrilling rapids through the stunning Grand Canyon.</p>
                <div class="activities-tags">
                    <span class="activity-tag">White Water Rafting</span>
                    <span class="activity-tag">Camping</span>
                    <span class="activity-tag">Hiking</span>
                </div>
                <a href="TripPlanner.php?location=colorado" class="cta-button">Learn More</a>
            </div>
        </div>

        <div class="destination-card" data-region="europe" data-adventure="adventure">
            <img src="Assets/images/interlaken.jpg" alt="Interlaken" class="destination-image">
            <div class="destination-content">
                <h3>Interlaken, Switzerland</h3>
                <p>Soar over the Swiss Alps and experience the thrill of paragliding.</p>
                <div class="activities-tags">
                    <span class="activity-tag">Paragliding</span>
                    <span class="activity-tag">Hiking</span>
                    <span class="activity-tag">Skiing</span>
                </div>
                <a href="TripPlanner.php?location=interlaken" class="cta-button">Learn More</a>
            </div>
        </div>
    </div>
</main>

<script>
document.querySelectorAll('.filter-button').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-button').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.getAttribute('data-filter');
        document.querySelectorAll('.destination-card').forEach(card => {
            if (filter === 'all') {
                card.style.display = '';
            } else if (filter === 'adventure') {
                card.style.display = card.getAttribute('data-adventure') === 'adventure' ? '' : 'none';
            } else {
                card.style.display = card.getAttribute('data-region') === filter ? '' : 'none';
            }
        });
    });
});
</script>

</div>

<?php include 'footer.php'; ?> 