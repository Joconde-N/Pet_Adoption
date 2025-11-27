<?php
// (Contents are the same as the previous response)
// Include database connection file
require_once 'db_connect.php';

// Start a session if not already started (for potential error messages/redirection)
session_start();

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password']; // Get raw password for hashing
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    // Username validation
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters long.";
    }

    // Email validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Password validation
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If there are no validation errors, proceed with database insertion
    if (empty($errors)) {
        // Hash the password securely
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Check if username or email already exists to prevent duplicates
            $stmt_check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
            $stmt_check->execute([$username, $email]);

            if ($stmt_check->fetch()) {
                $errors[] = "Username or email already exists. Please choose a different one.";
            } else {
                // Prepare an INSERT statement
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");

                // Execute the statement with sanitized data
                if ($stmt->execute([$username, $email, $password_hash])) {
                    // Registration successful
                    $_SESSION['success_message'] = "Registration successful! You can now log in.";
                    header("Location: login.php"); // Redirect to login page
                    exit();
                } else {
                    // Database error
                    $errors[] = "Something went wrong. Please try again later.";
                }
            }
        } catch (PDOException $e) {
            // Log the error (for development, you might display it, but in production, just log)
            error_log("Database error during registration: " . $e->getMessage());
            $errors[] = "A server error occurred. Please try again.";
        }
    }

    // If there are errors, store them in a session and redirect back to the registration page
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: register.php");
        exit();
    }
} else {
    // If accessed directly without POST request
    header("Location: register.php");
    exit();
}
?>