<?php

session_start();

include("connection.php");

$input = json_decode(file_get_contents("php://input"), true);


if (!isset($input["email"]) || !filter_var($input["email"], FILTER_VALIDATE_EMAIL)) {
    
    echo json_encode(["success" => false, "message" => "Invalid email"]);
    exit();
}

$email = $input['email'];
$username = strtok($email, '@');

$query = "SELECT id FROM users WHERE username=?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    
    mysqli_stmt_bind_result($stmt, $user_id);
    mysqli_stmt_fetch($stmt);

} else{
    $insert = "INSERT INTO users (username,password) VALUES (?, '')";
    $stmt = mysqli_prepare($conn, $insert);
    mysqli_stmt_bind_param($stmt, "s", $email);

    if (!mysqli_stmt_execute($stmt)) {
        
        echo json_encode(["success" => false, "message" => "User creation failed"]);
        exit();
    }
    $user_id = mysqli_insert_id($conn);
}

$_SESSION["user_id"] = $user_id;

echo json_encode(["success" => true]);

?>