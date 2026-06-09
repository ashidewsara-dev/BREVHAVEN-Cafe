<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "brew_haven";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);


if (!$conn) {
    
    $conn = mysqli_connect($host, $user, $pass);
    
    if ($conn) {
        
        $sql = "CREATE DATABASE IF NOT EXISTS $db";
        if (mysqli_query($conn, $sql)) {
            mysqli_select_db($conn, $db);
            
            // Create users table
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT(11) AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            mysqli_query($conn, $sql);
        } else {
            die("Database creation failed: " . mysqli_error($conn));
        }
    } else {
        die("Connection failed: " . mysqli_connect_error());
    }
}


mysqli_set_charset($conn, "utf8mb4");
?>