<?php
// Database connection settings
$servername = "mysql";
$username = "root"; // Replace with your database username
$password = "root"; // Replace with your database password
$dbname = "student_db"; // Replace with your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
