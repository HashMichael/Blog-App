<?php

session_start();

include("connection.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="container">
    <h1>Welcome Back</h1>
    <form class="form" action="<?= htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">

    <div class="user">
        <label for="">Username</label> <br>
        <input type="text" name="username" placeholder="Enter your username" required> <br>
    </div>
        <div class="pass">
        <label for="">Password</label> <br>
        <input type="password" name="password" placeholder="Enter your password" required> <br>
        </div>
        <div class="login-butt">
        <input type="submit" name="login" value="Login">
        </div>
        <p>forgot password?</p>
    </form>
    <p class="p">Don`t have an account? <a href="register.php">register here</a></p>
</body>
</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);

    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long.');</script>";
        exit();
    };    

    $query = "SELECT * FROM users WHERE username=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"] = $user["role"];
            header("Location: ../posts/all.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        echo "<script>alert('Username not found');</script>";
    }
}

?>