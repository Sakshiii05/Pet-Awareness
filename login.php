<?php
session_start();

// Database configuration
$host = 'localhost';
$db   = 'pet_shop';
$user = 'rucha';
$pass = 'rucha123';

// Create a new MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check for connection errors
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize user inputs
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo "<script>alert('Please enter both email and password.'); window.history.back();</script>";
        exit;
    }

    // Prepare a SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        // Check if the user exists
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();

            // Verify the password
            if (password_verify($password, $hashed_password)) {
                // Password is correct, start a new session
                $_SESSION['user_id'] = $user_id;
                $_SESSION['email'] = $email;
                header("Location: dashboard.php"); // Redirect to a protected page
                exit;
            } else {
                echo "<script>alert('Invalid password.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('No account found with that email.'); window.history.back();</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Database error.'); window.history.back();</script>";
    }
}

$conn->close();
?>
