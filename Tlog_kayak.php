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
            <h1 class="story-title">Conquering the Rapids of the Rutan Islands</h1>
            <div class="author-info">
                <img src="Assets/images/author-kayak.jpg" alt="Author" class="author-avatar">
                <span class="author-name">By Sarah Thompson</span>
            </div>
        </header>

        <div class="story-section">
            <h2>The Adventure Begins</h2>
            <p>Definitely our craziest journey ever! A beautiful collage of nature. Rapid reaching nearly 50 mph, more than a dozen of waterfalls (various sizes), and some killer rocks gave us the biggest rush. Nothing beats the feeling of complete loss of control!</p>
            <p>Our journey began at dawn, with the first rays of sunlight casting long shadows across the emerald waters. The anticipation was electric as we prepared our gear and mentally prepared for the challenge ahead.</p>
        </div>

        <div class="story-gallery">
            <img src="Assets/images/kayaking1.jpg" alt="Kayaking in Rapids" class="gallery-image">
            <img src="Assets/images/kayaking2.jpg" alt="Waterfall View" class="gallery-image">
            <img src="Assets/images/kayaking3.jpg" alt="Local Village" class="gallery-image">
        </div>

        <div class="story-section">
            <h2>Cultural Encounters</h2>
            <p>The Rutan Islands also has a lighter, more relaxing side. We spent our evenings in local villages, where we were welcomed with open arms. The islanders shared their traditional fishing techniques and taught us about their rich cultural heritage.</p>
        </div>

        <div class="travel-tips">
            <h3>Essential Tips for Rutan Islands Kayaking</h3>
            <ul>
                <li>Best time to visit: March to June when water levels are optimal</li>
                <li>Required gear: High-quality dry suit, helmet, and life jacket</li>
                <li>Experience level: Advanced kayaking skills required</li>
                <li>Local guides: Highly recommended for first-time visitors</li>
                <li>Safety first: Always check weather conditions before heading out</li>
            </ul>
        </div>

        <div class="story-section">
            <h2>Memorable Moments</h2>
            <p>One of the most unforgettable moments was navigating through the Class V rapids. The roar of the water was deafening, and the spray kept us constantly alert. The sense of accomplishment after conquering each rapid was overwhelming, and the camaraderie between our group grew stronger with each challenge.</p>
        </div>

        <div class="tags">
            <span class="tag">Kayaking</span>
            <span class="tag">Adventure</span>
            <span class="tag">Rutan Islands</span>
            <span class="tag">Water Sports</span>
            <span class="tag">Cultural Experience</span>
        </div>

        <div class="comments-section" id="comments">
            <h2>Comments</h2>
            <?php
            require_once 'db_connect.php';
            try {
                $stmt = $pdo->prepare("SELECT * FROM travelog_comments WHERE story_type = 'kayak' AND is_approved = 1 ORDER BY created_at DESC");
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
                    <input type="hidden" name="story_type" value="kayak">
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