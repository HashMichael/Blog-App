<?php

session_start();
include("../auth/connection.php");

if (!isset($_GET["id"]) || !isset($_SESSION["user_id"])) {
    header("../posts/all.php");
    exit();
}

 $post_id = intval($_GET["id"]);
 $user_id = $_SESSION["user_id"];
 $role = $_SESSION["role"] ?? "user";

 if ($role === "admin") {
    $stmt = mysqli_prepare($conn, "SELECT title, content, image FROM posts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $post_id);
 } else{
    $stmt = mysqli_prepare($conn, "SELECT title, content, image FROM posts WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
 }

 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $post = mysqli_fetch_assoc($result);

 if (!$post) {
    header("Location: ../posts/all.php");
    exit;
 }

 if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $title = $_POST["title"];
    $content = $_POST["content"];

    $ImagePath = $post["image"];

    if (!empty($_FILES["image"]["name"])) {
        $upload_dir = "../uploads/";
        $ImagePath = $upload_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $ImagePath);
    }

    if ($role === "admin") {
        $update_stmt = mysqli_prepare($conn, "UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "sssi", $title, $content, $ImagePath, $post_id);
    } else{
        $update_stmt = mysqli_prepare($conn, "UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($update_stmt, "sssii", $title, $content, $ImagePath, $post_id, $user_id);
    }

    mysqli_stmt_execute($update_stmt);

    header("Location: ../posts/all.php");
    exit;
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>
    <?php include("header.html")?>
    <div class="edit-container">
        <h1>Edit Post</h1>
    <form class="edit-form" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . urlencode($post_id) ?>" method="post" enctype="multipart/form-data">
    <input class="input1" type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required> <br>
    <textarea class="text-area" name="content" required><?= htmlspecialchars($post['content']) ?></textarea> <br>
    <div class="image-container">
    <input class="input2" type="file" name="image" accept=".jpg,.jpeg,.png,.mp4" /><br />
    </div>
    <button class="submit-btn" type="submit">Update Post</button>
    </form>
    </div>
</body>
</html>