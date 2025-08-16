<?php
session_start();
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="register.css">

  <!-- Firebase Auth (MODULAR SDK) -->
  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
    import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-auth.js";

    const firebaseConfig = {
      apiKey: "AIzaSyCKcZBbkV_9ogEx4cwFAqsTcjn6XC7LRcg",
      authDomain: "blog-ebdba.firebaseapp.com",
      projectId: "blog-ebdba",
      storageBucket: "blog-ebdba.appspot.com",
      messagingSenderId: "331548489504",
      appId: "1:331548489504:web:b1f55ef7b8ebd706c1c945",
      measurementId: "G-CFZWYH1S0Q"
    };

    const app = initializeApp(firebaseConfig);
    const auth = getAuth(app);

    window.signInWithGoogle = () => {
      const provider = new GoogleAuthProvider();
      signInWithPopup(auth, provider)
        .then((result) => {
          const user = result.user;
          const email = user.email;

          // Send to backend
          fetch("google_auth.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ email })
          })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              window.location.href = "../posts/all.php";
            } else {
              alert(data.message || "Google sign-in failed");
            }
          });
        })
        .catch((error) => {
          console.error(error);
          alert("Google sign-in failed");
        });
    };
  </script>
</head>
<body>
  <div class="register-container">
    <h1>Register</h1>
    <form class="register-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
      <div class="User">
        <label>Username:</label><br>
        <input type="text" name="username" placeholder="Enter username" required><br>
      </div>

      <div class="Pass">
        <label>Password:</label><br>
        <input type="password" name="password" placeholder="Enter password" required><br>
      </div>

      <div class="register-butt">
        <input type="submit" name="register" value="Register">
      </div>
    </form>

    <p class="p">Already have an account? <a href="login.php">Login here</a></p>
    <button class="google-button" type="button" onclick="signInWithGoogle()">Continue with Google</button>
  </div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
  $password = $_POST["password"];

  if (strlen($password) < 6) {
    echo "<script>alert('Password must be at least 6 characters long.');</script>";
    exit();
  }

  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
  $role = "user";

  $query = "SELECT id FROM users WHERE username=?";
  $stmt = mysqli_prepare($conn, $query);
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);

  if (mysqli_stmt_num_rows($stmt) > 0) {
    echo "<script>alert('Username is already taken');</script>";
  } else {
    $insert = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert);
    mysqli_stmt_bind_param($stmt, "sss", $username, $hashedPassword, $role);
    mysqli_stmt_execute($stmt);

    header("Location: login.php");
    exit();
  }
}
?>
