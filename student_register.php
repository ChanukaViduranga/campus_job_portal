<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location.href='student_login_register.php';</script>";
        exit();
    }

    $collection = $db->students;
    $existing = $collection->findOne(['email' => $email]);

    if ($existing) {
        echo "<script>alert('Email already registered!'); window.location.href='student_login_register.php';</script>";
        exit();
    }

    

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $studentData = [
        'name' => $name,
        'email' => $email,
        'course' => $course,
        'password' => $hashedPassword
    ];

    $collection->insertOne($studentData);
    echo "<script>alert('Student registered successfully! Please login.'); window.location.href='student_login_register.php';</script>";
}
?>
