<?php
session_start();
include("../auth/connection.php");

// Check if ID is passed in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid post ID.");
}

$post_id = (int)$_GET['id'];

// Fetch post from database
$query = "SELECT * FROM posts WHERE id = $post_id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Post not found.");
}

$post = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($post['title']) ?></title>
  <link rel="stylesheet" href="view.css">
  <link rel="stylesheet" href="../admin/header.css">
</head>
<body>
  <?php include("../admin/header.html"); ?>

  <div class="container">
    <h1><?= htmlspecialchars($post['title']) ?></h1>

    <p class="content"><?= nl2br(htmlspecialchars($post['content'])) ?></p>

    <?php if (!empty($post['image'])): ?>
      <?php $ext = strtolower(pathinfo($post['image'], PATHINFO_EXTENSION)); ?>
      
      <?php if (in_array($ext, ['jpg', 'jpeg', 'png'])): ?>
        <img src="<?= $post['image'] ?>" alt="Post Image"/>
      <?php elseif ($ext === 'mp4'): ?>
        <video controls>
          <source src="<?= $post['image'] ?>" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      <?php endif; ?>
    <?php endif; ?>

    <?php if (!empty($post['updated_at'])): ?>
      <small>Last updated: <?= htmlspecialchars($post['updated_at']) ?></small>
    <?php endif; ?>

    <br><br>
    <a href="all.php" class="back-link">⬅ Back to All Posts</a>
  </div>
</body>
</html>
