<?php
include 'connection.php';

session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare SQL to fetch user data
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    
    // Check if statement was prepared successfully
    if ($stmt) {
        $stmt->bind_param("s", $email);  // Bind the email parameter
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if user exists
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $user['password'])) {
                // Password matches, start user session
                $_SESSION['email'] = $user['email'];
                header("Location: temp.html");
                exit();
            } else {
                echo "Incorrect password.";  // Password does not match
            }
        } else {
            echo "No account found with that email. Please sign up.";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

$conn->close();

?>