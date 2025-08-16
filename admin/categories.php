<?php

session_start();
include("../auth/connection.php");

$query = "SELECT id, name FROM categories ORDER BY name ASC";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link rel="stylesheet" href="category.css">
</head>
<body>
    <?php include("header.html")?>

    <div class="category-container">
        <h1>All Categories</h1>
        <ul class="category-list">
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <li>
                    <a href="../posts/all.php?category_id=<?= $row['id'] ?>">
                        <?= htmlspecialchars($row['name'])?>
                    </a>
                </li>
                <?php endwhile; ?>
        </ul>
    </div>
</body>
</html>