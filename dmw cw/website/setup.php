<?php
// Database setup script
$host = "localhost";
$user = "root";
$pass = "";

// Create connection
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>Database Setup</h2>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS brew_haven";
if (mysqli_query($conn, $sql)) {
    echo "✓ Database 'brew_haven' created or already exists<br>";
} else {
    echo "✗ Error creating database: " . mysqli_error($conn) . "<br>";
}

// Select database
mysqli_select_db($conn, "brew_haven");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "✓ Table 'users' created or already exists<br>";
} else {
    echo "✗ Error creating table: " . mysqli_error($conn) . "<br>";
}

// Check if table is empty
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    // Add a test user (password: test123)
    $hashed_password = hash('sha256', 'test123');
    $sql = "INSERT INTO users (username, password) VALUES ('testuser', '$hashed_password')";
    
    if (mysqli_query($conn, $sql)) {
        echo "✓ Test user created: username='testuser', password='test123'<br>";
    }
}

// Show existing users
echo "<h3>Existing Users:</h3>";
$result = mysqli_query($conn, "SELECT * FROM users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Username</th><th>Created</th></tr>";

if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No users found</td></tr>";
}
echo "</table>";

mysqli_close($conn);

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li><a href='signup.php'>Sign up</a> to create a new account</li>";
echo "<li>Or <a href='login.html'>login</a> with testuser/test123</li>";
echo "</ol>";
?>