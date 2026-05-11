<?php
session_start(); // Start session
require 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

// Find user by email
$user = $collection->findOne(['email' => $email]);

if ($user && password_verify($password, $user['password'])) {
    // Store user info in session
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];

    // Redirect to homepage
    header("Location: homepage.php");
    exit();
} else {
    echo "Invalid email or password.";
}
?>
