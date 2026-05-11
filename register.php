<?php
require 'db.php'; // MongoDB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form values
    $companyName = trim($_POST['company_name']);
    $email = trim($_POST['email']);
    $contactPerson = trim($_POST['contact_person']);
    $industry = trim($_POST['industry']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validate passwords
    if ($password !== $confirmPassword) {
        echo "Error: Passwords do not match.";
        exit;
    }

    // Check if company email already exists
    $existingCompany = $collection->findOne([
        'email' => $email,
        'role' => 'company'
    ]);

    if ($existingCompany) {
        echo "Error: A company is already registered with this email.";
        exit;
    }

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare company data
    $companyData = [
        'role' => 'company',
        'company_name' => $companyName,
        'email' => $email,
        'contact_person' => $contactPerson,
        'industry' => $industry,
        'password' => $hashedPassword,
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];

    // Insert into database
    $insertResult = $collection->insertOne($companyData);

    if ($insertResult->getInsertedCount() > 0) {
        echo "Company registered successfully!";
        // Optionally redirect to login page
        // header("Location: company_login.php");
        exit;
    } else {
        echo "Error: Failed to register company.";
        exit;
    }
} else {
    echo "Invalid request method.";
    exit;
}
?>
