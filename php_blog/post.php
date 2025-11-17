<?php
require_once 'config/database.php';

$post_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name 
                       FROM posts 
                       JOIN categories ON posts.category_id = categories.id 
                       WHERE posts.id = ? AND posts.status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found!");
}

$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);

    if ($name && $email && $comment) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$post_id, $name, $email, $comment]);
    }
}

$stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($post['title']); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-dark bg-secondary mb-4">
    <div class="container">
      <a class="navbar-brand" href="index.php">PHP Blog</a>
    </div>
  </nav>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">

        <h1 class="mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>
        <p class="text-muted">
          Posted on <?php echo date('F j, Y', strtotime($post['created_at'])); ?> |
          Category: <?php echo htmlspecialchars($post['category_name']); ?> |
          Views: <?php echo $post['views'] + 1; ?>
        </p>

        <?php if (!empty($post['image'])): ?>
          <img src="uploads/<?php echo $post['image']; ?>" class="img-fluid rounded mb-4" alt="">
        <?php endif; ?>

        <p><?php echo nl2br($post['content']); ?></p>

        <hr class="my-4">

        <div class="mt-5">
          <h4>Leave a Comment</h4>
          <form method="POST" class="mb-4">
            <div class="row">
              <div class="col-md-6 mb-2">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="col-md-6 mb-2">
                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
              </div>
            </div>
            <textarea name="comment" class="form-control mb-3" rows="4" placeholder="Write your comment..." required></textarea>
            <button type="submit" class="btn btn-primary">Post Comment</button>
          </form>
        </div>

       
        <div class="mt-4">
          <h4>Comments (<?php echo count($comments); ?>)</h4>
          <?php if (count($comments) > 0): ?>
            <?php foreach ($comments as $c): ?>
              <div class="border rounded p-3 mb-3">
                <strong><?php echo htmlspecialchars($c['name']); ?></strong>
                <small class="text-muted"> - <?php echo date('F j, Y', strtotime($c['created_at'])); ?></small>
                <p class="mb-0 mt-2"><?php echo htmlspecialchars($c['comment']); ?></p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p>No comments yet. Be the first to comment!</p>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>

  
  <footer class="bg-secondary text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 PHP Blog</p>
  </footer>

</body>
</html>
