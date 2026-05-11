<?php
require 'db.php';
session_start();

if (!isset($_SESSION['student_email']) || !isset($_GET['job_id'])) {
    header("Location: student_login.php");
    exit();
}

$jobId = new MongoDB\BSON\ObjectId($_GET['job_id']);
$studentEmail = $_SESSION['student_email'];

$job = $db->jobs->findOne(['_id' => $jobId]);
if (!$job) {
    echo "Job not found.";
    exit();
}

$db->applications->insertOne([
    'job_id' => $jobId,
    'student_email' => $studentEmail,
    'company_email' => $job['company_email'],
    'applied_at' => new MongoDB\BSON\UTCDateTime()
]);

echo "<script>alert('Applied successfully!'); window.location.href='student_homepage.php';</script>";
?>
