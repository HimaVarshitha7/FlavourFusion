<?php
$servername = "localhost";
$username = "root";
$password = "Himaharini@7";
$dbname = "231fa04a55";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
