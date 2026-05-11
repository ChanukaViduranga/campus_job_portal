<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = $_POST['company_name'];
    $email = $_POST['email'];
    $contact_person = $_POST['contact_person'];
    $industry = $_POST['industry'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Handle profile picture upload
    $profilePicName = $_FILES['profile_pic']['name'];
    $profilePicTmp = $_FILES['profile_pic']['tmp_name'];
    $uploadDir = 'uploads/company_profiles/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uniqueName = uniqid() . '_' . basename($profilePicName);
    $profilePicPath = $uploadDir . $uniqueName;

    if (move_uploaded_file($profilePicTmp, $profilePicPath)) {
        // Proceed if upload is successful
        $collection = $db->companies;

        $existing = $collection->findOne(['email' => $email]);
        if ($existing) {
            echo "<script>alert('Email already exists. Please login.'); window.location.href='company_login_register.php';</script>";
            exit();
        }

        $company = [
            'company_name' => $company_name,
            'email' => $email,
            'contact_person' => $contact_person,
            'industry' => $industry,
            'password' => $password,
            'profile_pic' => $profilePicPath,
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];

        $insertResult = $collection->insertOne($company);

        if ($insertResult->getInsertedCount() == 1) {
            header("Location: company_login_register.php?success=1");
            exit();
        } else {
            echo "❌ Error occurred while registering the company.";
        }
    } else {
        echo "❌ Failed to upload profile picture.";
    }
}
?>
