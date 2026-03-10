<?php
session_start();
require_once "conn.php"; // database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username and Password cannot be empty!";
        header("Location: signup.php");
        exit;
    }
    if (strlen($username) < 3 || strlen($username) > 50) {
        $_SESSION['error'] = "Username must be between 3 and 50 characters!";
        header("Location: signup.php");
        exit;
    }
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password must be at least 6 characters!";
        header("Location: signup.php");
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if username exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Username already exists!";
        $stmt->close();
        header("Location: signup.php");
        exit;
    }
    $stmt->close();

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param('ss', $username, $hashedPassword);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration successful! You can now log in.";
        $stmt->close();
        $conn->close();
        header("Location: login.php");
        exit;
    } else {
        $_SESSION['error'] = "Database error: " . $stmt->error;
        $stmt->close();
        $conn->close();
        header("Location: signup.php");
        exit;
    }

} else {
    header("Location: signup.php");
    exit;
}
?>
