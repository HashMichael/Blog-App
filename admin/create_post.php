<?php
session_start();
include("../auth/connection.php");

$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Post</title>
  <link rel="stylesheet" href="create.css" />
  <link rel="stylesheet" href="header.css">
</head>
<body>
    <?php include("header.html")?>
  <div class="create-container">
    <h1>Create Post Here</h1>
    <form class="post-form" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post" enctype="multipart/form-data">
      <div class="title">
        <label for="">Title</label><br />
        <input type="text" name="title" placeholder="Breaking news" required /><br />
      </div>
      <div class="category">
        <label for="">Category</label> <br>
        <select name="category_id" required>
            <option value="">--Select a Category--</option>
            <?php while ($cat = mysqli_fetch_assoc($categories)) : ?>
            <option value="<?= $cat['id']?>"><?= htmlspecialchars($cat['name'])?></option>
            <?php endwhile ?>
        </select>
        <a href="create_category.php" class="add-category-btn">+ Add New Category</a>
      </div>
      <div class="content">
        <label for="">Content</label><br />
        <textarea name="content" placeholder="Write your contents here....." rows="10" required></textarea>
      </div>
      <div class="image">
        <p class="p2">Supported formats: JPG, PNG, MP4 (max: 5MB)</p>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.mp4" /><br />
      </div>
      <div class="sub">
        <input type="submit" name="post" value="Post" />
      </div>
    </form>
  </div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["post"])) {
  $title = trim($_POST["title"]);
  $content = trim($_POST["content"]);
  $user_id = $_SESSION["user_id"] ?? null;

  if (!$user_id) {
    echo "<script>alert('You must be logged in to post.'); window.location.href = 'login.php';</script>";
    exit();
  }

  $imagePath = "";
  if (!empty($_FILES["image"]["name"])) {
    $targetDir = "../uploads/";
    $originalName = basename($_FILES["image"]["name"]);

    $filename = preg_replace("/[^A-Za-z0-9\.\-_]/", "_", $originalName);
    $uniqueFilename = uniqid() . "_" . $filename;
    $targetFile = $targetDir . $uniqueFilename;

    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ["jpg", "png", "jpeg", "mp4"];

    if (!in_array($fileType, $allowedTypes)) {
      echo "<script>alert('Unsupported file format.');</script>";
      exit();
    }

    if ($_FILES["image"]["size"] > 100 * 1024 * 1024) {
      echo "<script>alert('File is too large. Max 100MB allowed.');</script>";
      exit();
    }

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
      $imagePath = $targetFile;
    } else {
      echo "<script>alert('Image upload failed.');</script>";
      exit();
    }
  }

  $category_id = $_POST["category_id"];
  $query = "INSERT INTO posts (user_id, title, content, image, category_id) VALUES (?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($conn, $query);
  mysqli_stmt_bind_param($stmt, "isssi", $user_id, $title, $content, $imagePath, $category_id);

  if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Post created successfully!'); window.location.href = '../posts/all.php';</script>";
  } else {
    echo "<script>alert('Error creating post.');</script>";
  }
}
?>
