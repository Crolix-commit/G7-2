<?php session_start(); // Start the session ?>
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
    }
    
    .story-container {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 0 2rem;
    }
    
    .story-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .story-title {
        font-size: 2.5rem;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }
    
    .author-info {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2rem;
    }
    
    .author-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin-right: 1rem;
    }
    
    .author-name {
        font-size: 1.2rem;
        color: var(--secondary-color);
    }
    
    .story-content {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .story-section {
        margin-bottom: 2rem;
    }
    
    .story-section h2 {
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    .story-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin: 2rem 0;
    }
    
    .gallery-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }
    
    .gallery-image:hover {
        transform: scale(1.05);
    }
    
    .travel-tips {
        background: var(--accent-color);
        padding: 1.5rem;
        border-radius: 8px;
        margin: 2rem 0;
    }
    
    .travel-tips h3 {
        color: var(--primary-dark);
        margin-bottom: 1rem;
    }
    
    .travel-tips ul {
        list-style-type: none;
    }
    
    .travel-tips li {
        margin-bottom: 0.5rem;
        padding-left: 1.5rem;
        position: relative;
    }
    
    .travel-tips li:before {
        content: "•";
        color: var(--primary-dark);
        position: absolute;
        left: 0;
    }
    
    .tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin: 2rem 0;
    }
    
    .tag {
        background: var(--primary-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
    }
    
    .comments-section {
        margin-top: 3rem;
    }
    
    .comment {
        background: #f5f5f5;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
    }
    
    .comment-header {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .comment-author {
        font-weight: bold;
        margin-right: 1rem;
    }
    
    .comment-date {
        color: #666;
        font-size: 0.9rem;
    }

    .comment-form {
        margin-top: 2rem;
        padding: 1.5rem;
        background: #f5f5f5;
        border-radius: 8px;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--secondary-color);
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 1rem;
    }

    .form-group textarea {
        height: 100px;
        resize: vertical;
    }

    .submit-comment {
        background: var(--primary-color);
        color: white;
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
        transition: background 0.3s ease;
    }

    .submit-comment:hover {
        background: var(--primary-dark);
    }
</style>

<main class="story-container">
    <article class="story-content">
        <header class="story-header">
            <h1 class="story-title">Cycling the Irma Coastline</h1>
            <div class="author-info">
                <img src="Assets/images/author-bike.jpg" alt="Author" class="author-avatar">
                <span class="author-name">By James Wilson</span>
            </div>
        </header>

        <div class="story-section">
            <h2>The Journey Begins</h2>
            <p>Embarking on a 5-day cycling adventure along the stunning Irma Coastline was an experience of a lifetime. The journey began at sunrise, with the salty breeze and the sound of waves accompanying our pedals. The coastal road offered a perfect mix of challenging climbs and exhilarating descents.</p>
        </div>

        <div class="story-gallery">
            <img src="Assets/images/bike1.jpg" alt="Coastal View" class="gallery-image">
            <img src="Assets/images/bike2.jpg" alt="Mountain Pass" class="gallery-image">
            <img src="Assets/images/bike3.jpg" alt="Local Village" class="gallery-image">
        </div>

        <div class="story-section">
            <h2>Challenging Terrain</h2>
            <p>The route presented a perfect balance of coastal flats and mountain passes. Each day brought new challenges and breathtaking views. The mountain passes tested our endurance, while the coastal sections rewarded us with stunning ocean vistas and refreshing sea breezes.</p>
        </div>

        <div class="travel-tips">
            <h3>Essential Tips for Irma Coastline Cycling</h3>
            <ul>
                <li>Best time to visit: April to June for ideal weather conditions</li>
                <li>Required gear: Quality road bike, repair kit, and camping equipment</li>
                <li>Fitness level: Moderate to advanced cycling experience recommended</li>
                <li>Local support: Bike shops and repair services available in major towns</li>
                <li>Safety: Always carry sufficient water and check weather forecasts</li>
            </ul>
        </div>

        <div class="story-section">
            <h2>Cultural Encounters</h2>
            <p>One of the highlights of our journey was the warm welcome we received in the coastal villages. The locals shared their stories and traditions, offering us insights into their way of life. We were particularly touched by the hospitality shown to us during our overnight stays.</p>
        </div>

        <div class="tags">
            <span class="tag">Cycling</span>
            <span class="tag">Coastal Adventure</span>
            <span class="tag">Irma Coastline</span>
            <span class="tag">Cultural Experience</span>
            <span class="tag">Outdoor Sports</span>
        </div>

        <div class="comments-section" id="comments">
            <h2>Comments</h2>
            <?php
            require_once 'db_connect.php';
            try {
                $stmt = $pdo->prepare("SELECT * FROM travelog_comments WHERE story_type = 'bike' AND is_approved = 1 ORDER BY created_at DESC");
                $stmt->execute();
                $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($comments as $comment) {
                    echo '<div class="comment">';
                    echo '<div class="comment-header">';
                    echo '<span class="comment-author">' . htmlspecialchars($comment['author_name']) . '</span>';
                    echo '<span class="comment-date">' . date('F j, Y', strtotime($comment['created_at'])) . '</span>';
                    echo '</div>';
                    echo '<p>' . htmlspecialchars($comment['comment_text']) . '</p>';
                    echo '</div>';
                }
            } catch(PDOException $e) {
                echo "Error loading comments: " . $e->getMessage();
            }
            ?>

            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): // Show form only if logged in ?>
            <div class="comment-form">
                <h3>Leave a Comment</h3>
                <form action="submit_comment.php" method="POST">
                    <input type="hidden" name="story_type" value="bike">
                    <div class="form-group">
                        <label for="comment_text">Comment:</label>
                        <textarea id="comment_text" name="comment_text" required></textarea>
                    </div>
                    <button type="submit" class="submit-comment">Submit Comment</button>
                </form>
            </div>
            <?php else: // Show login message if not logged in ?>
            <div class="comment-form">
                 <p>Please log in to leave a comment.</p>
            </div>
            <?php endif; ?>
        </div>
    </article>
</main>
</div>

<?php include 'footer.php'; ?> 