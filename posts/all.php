<?php
session_start();
include("../auth/connection.php");

if (isset($_GET["category_id"]) && !empty($_GET["category_id"])) {
    $category_id = intval($_GET["category_id"]);
    $stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE category_id = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $cat_stmt = mysqli_prepare($conn, "SELECT name FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($cat_stmt, "i", $category_id);
    mysqli_stmt_execute($cat_stmt);
    $cat_result = mysqli_stmt_get_result($cat_stmt);
    $category_name = ($row = mysqli_fetch_assoc($cat_result)) ? $row["name"] : "Unknown Category";
} else {
    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
    $category_name = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>All Posts</title>
  <link rel="stylesheet" href="all.css" />
  <link rel="stylesheet" href="../admin/header.css" />
</head>
<body>
  <?php include("../admin/header.html"); ?>

  <div class="container">
    <h1>
      <?= $category_name ? "Posts in Category: " . htmlspecialchars($category_name) : "All Posts"; ?>
    </h1>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="post-card">
        <h2><?= htmlspecialchars($row['title']) ?></h2>
        <p><?= nl2br(htmlspecialchars(substr($row['content'], 0, 200))) ?>...</p>

        <?php if (!empty($row['image'])): ?>
          <?php 
            $ext = strtolower(pathinfo($row['image'], PATHINFO_EXTENSION)); 
            $imgSrc = htmlspecialchars($row['image']);
          ?>
          <?php if (in_array($ext, ['jpg', 'jpeg', 'png'])): ?>
            <img src="<?= $imgSrc ?>" alt="Post Image"/>
          <?php elseif ($ext === 'mp4'): ?>
            <video controls>
              <source src="<?= $imgSrc ?>" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          <?php endif; ?>
        <?php endif; ?>

        <div class="post-actions">
          <a class="read-more" href="view.php?id=<?= $row['id'] ?>">Read More</a>

          <?php if (
              (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $row['user_id']) ||
              (isset($_SESSION["role"]) && $_SESSION["role"] === "admin")
          ): ?>
            <a class="edit-btn" href="../admin/edit_post.php?id=<?= $row['id']?>">Edit</a>
            <a class="delete-btn" href="../admin/delete_post.php?id=<?= $row['id']?>" 
               onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</body>
</html>
