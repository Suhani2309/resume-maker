<?php
include 'connection.php';

session_start();
// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if data is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from the form
   
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Password encryption

    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users ( email, password) VALUES ( ?, ?)");
    $stmt->bind_param("ss", $email, $password);

    // Execute the prepared statement
    if ($stmt->execute()) {
        // Redirect to CreateResume page after successful signup
        header("Location: temp.html");
        exit(); // Ensure no further code executes
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>