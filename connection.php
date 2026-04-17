<?php
$servername = "localhost";
$username = "root";      // Your database username
$password = "";          // Your database password
$dbname = "resume";  // The name of the database

// Establish connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection is successful
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>