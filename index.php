<?php
session_start();
require 'db.php';

$stmt = $pdo->query("SELECT posts.*, users.username FROM posts LEFT JOIN users ON posts.user_id = users.id ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Real-World CRUD</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>My Blog</h1>
            <div class="nav-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</span>
                    <a href="create.php" class="btn">New Post</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </header>

        <main>
            <?php if (empty($posts)): ?>
                <div class="card" style="text-align: center; padding: 3rem;">
                    <h2 style="color: var(--text-muted); margin-bottom: 1rem;">No posts found.</h2>
                    <?php if(isset($_SESSION['user_id'])) echo '<a href="create.php" class="btn">Create the first post</a>'; ?>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <article class="card">
                        <div class="card-header">
                            <h2 class="card-title"><?= htmlspecialchars($post['title']) ?></h2>
                            <span class="card-meta">By <?= htmlspecialchars($post['username'] ?? 'Unknown Author') ?> on <?= date('M j, Y, g:i a', strtotime($post['created_at'])) ?></span>
                        </div>
                        <div class="card-content">
                            <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                        </div>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
                            <div class="actions">
                                <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-secondary">Edit</a>
                                <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
