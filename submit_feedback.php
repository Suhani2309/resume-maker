<?php

include 'connection.php';

session_start();
// Check if data is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from the form
    $name = $_POST['name'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];

    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO feedback (name, message, rating) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $message, $rating);


  // Execute the prepared statement
    if ($stmt->execute()) {
      echo "Thank you for your feedback!";
      
   } else {
       echo "Error: " . $stmt->error;
   }

// Close the statement and connection
   $stmt->close();
   $conn->close();
}
?>