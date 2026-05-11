<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $collection = $db->companies;
    $company = $collection->findOne(['email' => $email]);

    if ($company && password_verify($password, $company['password'])) {
        $_SESSION['company_email'] = $company['email'];
        $_SESSION['company_name'] = $company['company_name'];
        $_SESSION['company_profile_pic'] = $company['profile_pic']; // optional

        header("Location: company_Homepage1.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password!'); window.location.href='company_login_register.php';</script>";
        exit();
    }
}
?>
