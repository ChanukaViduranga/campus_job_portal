<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $collection = $db->students;
    $student = $collection->findOne(['email' => $email]);

    if ($student && password_verify($password, $student['password'])) {
        $_SESSION['student_email'] = $student['email'];
        $_SESSION['student_name'] = $student['name'];

        header("Location: homepage.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password!'); window.location.href='student_login_register.php';</script>";
        exit();
    }
}
?>
