<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    $jobId = $_POST['job_id'];

    // Check and process uploaded file
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['cv']['tmp_name'];
        $fileName = basename($_FILES['cv']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExt !== 'pdf') {
            die("❌ Only PDF files are allowed.");
        }

        // Unique filename
        $newFileName = uniqid('cv_', true) . '.pdf';
        $uploadDir = 'uploads/';
        $uploadPath = $uploadDir . $newFileName;

        // Create uploads folder if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Move file
        if (!move_uploaded_file($fileTmp, $uploadPath)) {
            die("❌ Failed to upload CV.");
        }

        // Store in MongoDB
        $application = [
            'job_id' => new MongoDB\BSON\ObjectId($jobId),
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'cv_path' => $uploadPath,
            'applied_at' => new MongoDB\BSON\UTCDateTime()
        ];

        $db->applications->insertOne($application);

        // Redirect to thank you page
        header("Location: thank_you.php");
        exit();

    } else {
        die("❌ Please upload a CV.");
    }
} else {
    die("⚠️ Invalid request.");
}
