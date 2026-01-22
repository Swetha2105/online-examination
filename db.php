<?php
// db.php
$servername = "localhost"; // Usually localhost
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password
$dbname = "exam";          // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Optional: display success message for testing (remove in production)
// echo "Connected successfully to database '$dbname'";
?>
