<?php
session_start();
include("../auth/connection.php");

if (isset($_GET["id"]) && isset($_SESSION["user_id"])) {
    $post_id = intval($_GET["id"]);
    $user_id = $_SESSION["user_id"];
    $role = $_SESSION["role"] ?? "user";

    if ($role === "admin") {
        $stmt = mysqli_prepare($conn, "DELETE FROM posts WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $post_id);
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM posts WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
    }

    mysqli_stmt_execute($stmt);

    header("Location: ../posts/all.php");
    exit();
} else {
    header("Location: ../posts/all.php");
    exit();
}
