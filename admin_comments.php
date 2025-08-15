<?php
require_once 'db_connect.php';

// Check if admin is logged in (you should implement proper authentication)
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Handle comment approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve'])) {
        $stmt = $pdo->prepare("UPDATE travelog_comments SET is_approved = 1 WHERE id = ?");
        $stmt->execute([$_POST['comment_id']]);
    } elseif (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM travelog_comments WHERE id = ?");
        $stmt->execute([$_POST['comment_id']]);
    }
    header('Location: admin_comments.php');
    exit();
}

// Get all comments
$stmt = $pdo->query("SELECT * FROM travelog_comments ORDER BY created_at DESC");
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Comments - Admin Panel</title>
    <style>
        :root {
            --primary-color: #12649e;
            --primary-dark: #993503;
            --accent-color: #fdcb66;
            --secondary-color: #4b4b4b;
        }
        
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .comment {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .comment-meta {
            color: #666;
            font-size: 0.9rem;
        }
        
        .comment-actions {
            margin-top: 10px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        
        .btn-approve {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .status-pending {
            background: #fff3cd;
        }
        
        .status-approved {
            background: #d4edda;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Comments</h1>
        
        <?php foreach ($comments as $comment): ?>
            <div class="comment <?php echo $comment['is_approved'] ? 'status-approved' : 'status-pending'; ?>">
                <div class="comment-header">
                    <strong><?php echo htmlspecialchars($comment['author_name']); ?></strong>
                    <span class="comment-meta">
                        <?php echo date('F j, Y g:i a', strtotime($comment['created_at'])); ?> |
                        Story: <?php echo ucfirst($comment['story_type']); ?>
                    </span>
                </div>
                <p><?php echo htmlspecialchars($comment['comment_text']); ?></p>
                <div class="comment-meta">
                    Email: <?php echo htmlspecialchars($comment['email']); ?>
                </div>
                <?php if (!$comment['is_approved']): ?>
                    <div class="comment-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                            <button type="submit" name="approve" class="btn btn-approve">Approve</button>
                            <button type="submit" name="delete" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this comment?')">Delete</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html> 