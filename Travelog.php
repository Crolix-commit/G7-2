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
    .travelog-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }
    .travelog-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    .travelog-header h1 {
        font-size: 2.5rem;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }
    .travelog-header p {
        color: #666;
        max-width: 600px;
        margin: 0 auto;
    }
    .travelog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }
    .travelog-card {
        background: var(--background-color);
        color: var(--text-color);
        border: 1.5px solid var(--secondary-color);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .travelog-card:hover { transform: translateY(-5px); }
    .travelog-image { width: 100%; height: 200px; object-fit: cover; }
    .travelog-content { padding: 1.5rem; text-align: center; }
    .travelog-header { display: flex; align-items: center; margin-bottom: 1rem; }
    .travelog-icon { width: 40px; height: 40px; margin-right: 1rem; }
    .travelog-title { font-size: 1.25rem; color: var(--secondary-color); margin-bottom: 0.5rem; }
    .travelog-description { color: #666; margin-bottom: 1rem; }
    .travelog-meta { font-size: 0.875rem; color: #666; margin-bottom: 1rem; }
    .read-more {
        display: inline-block;
        min-width: 160px;
        padding: 0.9rem 1.5rem;
        font-size: 1.1rem;
        background: var(--primary-color);
        color: var(--accent-color);
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 1rem;
        margin-left: auto;
        margin-right: auto;
        text-align: center;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        transition: background 0.2s, color 0.2s, transform 0.2s;
    }
    .read-more:hover {
        background: var(--primary-dark);
        color: var(--accent-color);
        transform: translateY(-2px) scale(1.03);
        text-decoration: none !important;
    }
    @media (max-width: 768px) {
        .travelog-grid { grid-template-columns: 1fr; }
    }
</style>

<main class="travelog-container">
    <div class="travelog-header">
        <h1>Travel Logs</h1>
        <p>Read about the adventures of our fellow travelers and get inspired for your next journey.</p>
    </div>

    <div class="travelog-grid">
        <div class="travelog-card">
            <img src="Assets/images/kayaking1.jpg" alt="Kayaking in Rutan Islands" class="travelog-image">
            <div class="travelog-content">
                <div class="travelog-header">
                    <img src="Assets/images/iconKayak.gif" alt="Kayaking" class="travelog-icon">
                    <h2 class="travelog-title">Conquering the Rapids of the Rutan Islands</h2>
                </div>
                <p class="travelog-description">Definitely our craziest journey ever! A beautiful collage of nature. Rapid reaching nearly 50 mph, more than a dozen of waterfalls (various sizes), and some killer rocks gave us the biggest rush. Nothing beats the feeling of complete loss of control!</p>
                <div class="travelog-meta">
                    <p>The Rutan Islands also has a lighter, more relaxing side -- check out the local villages.</p>
                </div>
                <a href="Tlog_kayak.php" class="read-more">Read Full Story</a>
            </div>
        </div>

        <div class="travelog-card">
            <img src="Assets/images/climber1.jpg" alt="Rock Climbing in Manurai" class="travelog-image">
            <div class="travelog-content">
                <div class="travelog-header">
                    <img src="Assets/images/iconclimb.gif" alt="Rock Climbing" class="travelog-icon">
                    <h2 class="travelog-title">Scaling Mountains in Manurai</h2>
                </div>
                <p class="travelog-description">Some of the steepest cliffs around! My buddy and I began our 3 day scale above the majestic raging waters of Nanna. The views were absolutely breathtaking and the challenge was exactly what we were looking for.</p>
                <div class="travelog-meta">
                    <p>Experience the thrill of conquering nature's most impressive formations.</p>
                </div>
                <a href="Tlog_climb.php" class="read-more">Read Full Story</a>
            </div>
        </div>

        <div class="travelog-card">
            <img src="Assets/images/bike1.jpg" alt="Cycling the Irma Coastline" class="travelog-image">
            <div class="travelog-content">
                <div class="travelog-header">
                    <img src="Assets/images/iconbike.gif" alt="Mountain Biking" class="travelog-icon">
                    <h2 class="travelog-title">Cycling the Irma Coastline</h2>
                </div>
                <p class="travelog-description">Beautiful scenery combined with steep inclines and fast roads allowed for some great cycling. The coastal views were spectacular, and the local cuisine was a perfect reward after long days of riding.</p>
                <div class="travelog-meta">
                    <p>Don't forget the helmet! Safety first on these challenging trails.</p>
                </div>
                <a href="Tlog_bike.php" class="read-more">Read Full Story</a>
            </div>
        </div>
    </div>
</main>
</div>

<?php include 'footer.php'; ?> 