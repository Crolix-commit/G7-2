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
            <h1 class="story-title">Scaling Mountains in Manurai</h1>
            <div class="author-info">
                <img src="Assets/images/author-climb.jpg" alt="Author" class="author-avatar">
                <span class="author-name">By Michael Chen</span>
            </div>
        </header>

        <div class="story-section">
            <h2>The Journey Begins</h2>
            <p>Some of the steepest cliffs around! My buddy and I began our 3-day scale above the majestic raging waters of Nanna. The journey started at dawn, with the first rays of sunlight casting long shadows across the valley. The anticipation was electric as we prepared our gear and mentally prepared for the challenge ahead.</p>
        </div>

        <div class="story-gallery">
            <img src="Assets/images/climber1.jpg" alt="Rock Climbing" class="gallery-image">
            <img src="Assets/images/climb2.jpg" alt="Mountain View" class="gallery-image">
            <img src="Assets/images/climb3.jpg" alt="Camp Site" class="gallery-image">
        </div>

        <div class="story-section">
            <h2>The Challenge</h2>
            <p>The views were absolutely breathtaking and the challenge was exactly what we were looking for. Each pitch presented its own unique challenges, from technical face climbing to exposed traverses. The rock quality was exceptional, offering perfect holds and reliable protection points.</p>
        </div>

        <div class="travel-tips">
            <h3>Essential Tips for Manurai Climbing</h3>
            <ul>
                <li>Best season: September to November for optimal weather conditions</li>
                <li>Required gear: Full climbing rack, ropes, and camping equipment</li>
                <li>Experience level: Advanced climbing skills required</li>
                <li>Local guides: Available for hire at the base camp</li>
                <li>Safety: Always check weather forecasts and rock conditions</li>
            </ul>
        </div>

        <div class="story-section">
            <h2>Cultural Experience</h2>
            <p>One of the most rewarding aspects of our journey was interacting with the local climbing community. They shared their knowledge of the mountain's history and taught us about the traditional climbing techniques passed down through generations.</p>
        </div>

        <div class="tags">
            <span class="tag">Rock Climbing</span>
            <span class="tag">Mountaineering</span>
            <span class="tag">Manurai</span>
            <span class="tag">Adventure</span>
            <span class="tag">Outdoor Sports</span>
        </div>

        <div class="comments-section" id="comments">
            <h2>Comments</h2>
            <?php
            require_once 'db_connect.php';
            try {
                $stmt = $pdo->prepare("SELECT * FROM travelog_comments WHERE story_type = 'climb' AND is_approved = 1 ORDER BY created_at DESC");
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
                    <input type="hidden" name="story_type" value="climb">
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