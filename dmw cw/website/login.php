<?php
session_start();
include "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process login form
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = hash("sha256", $_POST['password']);

        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Wrong username or password";
        }
    } else {
        echo "Form not submitted correctly";
    }
} else {
    // Show login form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Brew Haven | Login</title>
        <link rel="stylesheet" href="auth.css">
    </head>
    <body>
    <div class="auth-box">
        <h2>Brew Haven </h2>
        <p class="subtitle">Log in to your account</p>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Log In</button>
        </form>
        
        <div class="auth-links">
            <p>Don't have an account? <a href="signup.php">Sign up</a></p>
            <p><a href="index.html">← Back to Home</a></p>
        </div>
    </div>
    </body>
    </html>
    <?php
}
?>

