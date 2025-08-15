<?php
require_once 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in to submit a comment
    if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
        // Redirect or show an error if user is not logged in
        // For now, let's just redirect back to the page with an error fragment
        header("Location: " . $_SERVER['HTTP_REFERER'] . "#comment-error");
        exit();
    }

    $story_type = $_POST['story_type'];
    $author_name = $_SESSION['user']['username']; // Get name from session
    $comment_text = $_POST['comment_text'];
    // Get email from session, checking if contact_type is email
    $email = (isset($_SESSION['user']['contact_type']) && $_SESSION['user']['contact_type'] === 'email') ? $_SESSION['user']['contact_info'] : null;

    // Validate input (optional but recommended)
    if (empty($comment_text) || empty($story_type)) {
         header("Location: " . $_SERVER['HTTP_REFERER'] . "#comment-error");
         exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO travelog_comments (story_type, author_name, comment_text, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$story_type, $author_name, $comment_text, $email]);
        
        // Redirect back to the travelog page and scroll to comments section
        header("Location: " . $_SERVER['HTTP_REFERER'] . "#comments");
        exit();
    } catch(PDOException $e) {
        // Log the error and redirect with an error fragment
        error_log("Comment submission error: " . $e->getMessage());
        header("Location: " . $_SERVER['HTTP_REFERER'] . "#comment-error");
        exit();
    }
}
?> 