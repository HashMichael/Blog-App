<?php

session_start();
include("../auth/connection.php");

if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('You must be logged in to access this page.'); window.location.href='../auth/login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = trim($_POST["category_name"]);

    if (!empty($category_name)) {
        
        $check = mysqli_prepare($conn, "SELECT id FROM categories WHERE name = ?");
        mysqli_stmt_bind_param($check, "s", $category_name);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            echo "<script>alert('Category already exists!');</script>";
            exit();
        } else{
            $stmt = mysqli_prepare($conn, "INSERT INTO categories (name) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $category_name);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Category created successfully!'); window.location.href='create_category.php';</script>";
            } else{
                echo "<script>alert('Error creating category.');</script>";
            }
        }
    } else{
        echo "<script>alert('Please enter a category name.');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="cretate_category.css">
</head>
<body>
    <?php include("header.html")?>
    <div class="cate-container">
        <h1 class="h1">Create a New Category</h1>
        <form class="cate-form" action="<?= htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
            <label class="label" for="">Category Name</label> <br>
            <input class="input1" type="text" name="category_name" id="category_name" placeholder="Enter Category" required> <br>
            <input class="input2" type="submit" name="submit" value="Create Category">
        </form>

         <div class="cate-list">
        <h2 class="h2">Existing Categories</h2>
        <u class="ul">
            <?php
            $result = mysqli_query($conn, "SELECT name FROM categories ORDER BY name ASC");
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<li>" . htmlspecialchars($row['name']) . "</li>";
                }
            } else {
                echo "<li>No categories yet.</li>";
            }
            ?>
        </ul>
    </div>
    </div>
</body>
</html>