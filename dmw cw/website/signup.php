<?php
// Start session
session_start();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include "config.php";
    
  
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = hash("sha256", $_POST['password']);
    
   
    $check_sql = "SELECT * FROM users WHERE username='$username'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        
        header("Location: signup.php?error=Username already exists. Please choose another.");
        exit();
    }
    
    // Insert new user
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    
    if (mysqli_query($conn, $sql)) {
        
        header("Location: login.html?success=Account created successfully! Please login.");
        exit();
    } else {
       
        header("Location: signup.php?error=Error creating account. Please try again.");
        exit();
    }
    
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Brew Haven Sign Up</title>
    <link rel="stylesheet" href="auth.css">
    <style>
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c62828;
            font-size: 14px;
        }
        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #2e7d32;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="auth-box">
    <h2>Create Account</h2>
    
    <?php 
    // Display messages
    if (isset($_GET['error'])) {
        echo '<div class="error-message">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    if (isset($_GET['success'])) {
        echo '<div class="success-message">' . htmlspecialchars($_GET['success']) . '</div>';
    }
    ?>

    <form action="signup.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <button type="submit">Sign Up</button>
    </form>

    <div class="auth-links">
        <p>Already have an account? <a href="login.html">Log In</a></p>
        <p><a href="index.html">← Back to Home</a></p>
    </div>
</div>

</body>
</html>