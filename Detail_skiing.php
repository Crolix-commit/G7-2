<?php include 'header.php'; ?>
<style>
    body {
        background: linear-gradient(135deg, #e0f7fa 0%, #f5fafd 100%);
    }
    .detail-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 2.5rem;
    }
    .sidebar {
        display: flex;
        flex-direction: column;
        background: #e0f7fa;
        padding: 2rem 1.5rem;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0,151,167,0.08);
        color: var(--secondary-color);
        min-width: 220px;
        align-items: flex-start;
    }
    .package-includes {
        width: 100%;
        margin-bottom: 2rem;
    }
    .package-includes h2 {
        font-size: 1.4rem;
        font-weight: bold;
        margin-bottom: 1.2rem;
    }
    .includes-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
        align-items: center;
        justify-items: center;
        list-style: none;
        padding-left: 0;
        margin: 0;
    }
    .includes-list li {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .includes-list img {
        width: 90px;
        height: 90px;
        object-fit: contain;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,151,167,0.10);
        border: none;
        background: none;
        margin-bottom: 0.3rem;
        transition: box-shadow 0.2s;
    }
    .includes-list img:hover {
        box-shadow: 0 4px 16px rgba(0,151,167,0.18);
    }
    .photo-gallery {
        background: #fffbe7;
        padding: 1.2rem 1rem 1.5rem 1rem;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(255,188,66,0.07);
        min-width: 0;
        width: 100%;
    }
    .photo-gallery h3 {
        color: var(--secondary-color);
        margin-bottom: 0.7rem;
        font-size: 1.1rem;
    }
    .gallery-grid {
    display: flex;
    flex-direction: column;
    gap: 14px; /* space between photos */
    margin-top: 0.7rem;
}
    .gallery-grid img {
    width: 100%;
    height: 160px; /* ⬆ Increased height */
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    cursor: pointer;
}

.gallery-grid img:hover {
    transform: scale(1.03);
}
.includes-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
    list-style: none;
    padding: 0;
    margin: 0 auto;
    justify-items: center;
}

.includes-list li {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 0.4rem;
    font-size: 0.95rem;
    color: #333;
    font-weight: 500;
}

.includes-list img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    padding: 10px;
    background-color: rgba(0, 151, 167, 0.1);
    transition: transform 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,151,167,0.08);
    cursor: default;
}

.includes-list img:hover {
    transform: scale(1.08);
}
    .main-content {
        background: #fff;
        padding: 2.5rem 2rem;
        border-radius: 18px;
        box-shadow: 0 6px 24px rgba(0,151,167,0.10);
        min-width: 0;
    }
    .hero-image {
        width: 100%;
        height: 340px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 12px rgba(0,151,167,0.07);
    }
    .video-container {
        width: 100%;
        margin-bottom: 2rem;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,151,167,0.07);
    }
    .video-container iframe {
        width: 100%;
        height: 500px;
        border: none;
    }
    .content-header h1 {
        font-size: 2.3rem;
        color: var(--secondary-color);
        margin-bottom: 0.7rem;
        font-weight: 700;
    }
    .content-header p {
        color: #666;
        font-size: 1.13rem;
        margin-bottom: 1.5rem;
    }
    .trip-details {
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }
    .detail-card {
        background: #f8f8f8;
        padding: 1.2rem 1rem;
        border-radius: 8px;
        min-width: 180px;
        flex: 1 1 180px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        margin-bottom: 0.5rem;
    }
    .detail-card h3 {
        color: var(--secondary-color);
        margin-bottom: 0.3rem;
        font-size: 1.1rem;
    }
    .detail-card p {
        color: #666;
        font-size: 1rem;
    }
    .trip-description h2 {
        color: var(--primary-color);
        font-size: 1.2rem;
        margin-top: 1.5rem;
        margin-bottom: 0.5rem;
    }
    .trip-description p {
        color: #444;
        font-size: 1.05rem;
        margin-bottom: 0.7rem;
    }
    .cta-button {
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
    .cta-button:hover {
        background: var(--primary-dark);
        color: var(--accent-color);
        transform: translateY(-2px) scale(1.03);
        text-decoration: none !important;
    }
    @media (max-width: 900px) {
        .detail-container {
            grid-template-columns: 1fr;
        }
        .sidebar {
            min-width: 0;
        }
    }
    .modal {
    display: none; /* ← important to hide by default */
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);

    /* Flexbox centering */
    align-items: center;
    justify-content: center;
}

.modal-content {
    max-width: 90%;
    max-height: 80%;
    border-radius: 10px;
    box-shadow: 0 6px 24px rgba(255, 255, 255, 0.15);
    animation: zoom 0.3s ease;
}

@keyframes zoom {
    from { transform: scale(0.8); }
    to { transform: scale(1); }
}

.close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: white;
    font-size: 2rem;
    font-weight: bold;
    cursor: pointer;
}
</style>
<main class="detail-container">
    <aside class="sidebar">
        <div class="package-includes">
            <h2>Package Includes</h2>
            <ul class="includes-list">
    <li>
        <img src="Assets/images/airfare_off.jpg" alt="Airfare">
        <span>Airfare</span>
    </li>
    <li>
        <img src="Assets/images/lodging_off.jpg" alt="Lodging">
        <span>Lodging</span>
    </li>
    <li>
        <img src="Assets/images/food.jpg" alt="Food">
        <span>Food</span>
    </li>
    <li>
        <img src="Assets/images/localGuide.jpg" alt="Local Guide">
        <span>Guide</span>
    </li>
</ul>
        </div>
        <div class="photo-gallery">
            <h3>Photo Gallery</h3>
            <div class="gallery-grid">
                <img src="Assets/images/skiing1.jpg" alt="Ski slopes" class="gallery-thumbnail">
                <img src="Assets/images/skiing2.jpg" alt="Mountain view" class="gallery-thumbnail">
                <img src="Assets/images/skiing3.jpg" alt="Ski lessons" class="gallery-thumbnail">
                <img src="Assets/images/skiing4.jpg" alt="Après-ski" class="gallery-thumbnail">
            </div>
        </div>
    </aside>
    <div class="main-content">
        <img src="Assets/images/skiing.jpg" alt="Skiing Adventure" class="hero-image">
        
        <!-- YouTube Video Player -->
        <div class="video-container">
            <iframe 
                src="https://www.youtube.com/embed/nT0x51VTD7U" 
                title="Skiing Adventure Video"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
        </div>

        <div class="content-header">
            <h1>Alpine Ski Adventure</h1>
            <p>Experience world-class skiing on pristine slopes, with expert instruction and luxurious mountain accommodations in the heart of the Alps.</p>
        </div>
        <div class="trip-details">
            <div class="detail-card">
                <h3>Duration</h3>
                <p>7 days / 6 nights</p>
            </div>
            <div class="detail-card">
                <h3>Price</h3>
                <p>$1,200 per person</p>
            </div>
            <div class="detail-card">
                <h3>Difficulty</h3>
                <p>All Levels</p>
            </div>
        </div>
        <div class="trip-description">
            <h2>Trip Overview</h2>
            <p>Carve your way through pristine powder on our exclusive ski adventure. With access to over 200km of groomed runs and off-piste terrain, this trip offers something for skiers of all abilities.</p>
            <h2>What to Expect</h2>
            <p>Each day begins with a hearty breakfast at our mountain lodge, followed by guided skiing sessions tailored to your skill level. Evenings are spent enjoying après-ski activities, gourmet dining, and relaxing in our spa facilities.</p>
            <h2>Equipment</h2>
            <p>We provide all necessary skiing equipment, including skis, boots, poles, and safety gear. Our equipment is regularly maintained and suitable for all skill levels. Professional fitting and adjustments are included.</p>
        </div>
        <a href="TripPlanner.php" class="cta-button">Book This Trip</a>
    </div>
    <div id="image-modal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="modal-img">
</div>
</main>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("image-modal");
    const modalImg = document.getElementById("modal-img");
    const closeBtn = document.querySelector(".modal .close");

    document.querySelectorAll(".gallery-thumbnail").forEach(img => {
        img.addEventListener("click", function () {
            modal.style.display = "flex";
            modalImg.src = this.src;
            modalImg.alt = this.alt;
        });
    });

    closeBtn.onclick = function () {
        modal.style.display = "none";
    };

    modal.onclick = function (e) {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    };

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            modal.style.display = "none";
        }
    });
});
</script>
<?php include 'footer.php'; ?> 