<?php
require 'db.php';
session_start();

if (!isset($_SESSION['company_email'])) {
    header("Location: company_login.php");
    exit();
}

$companyEmail = $_SESSION['company_email'];
$applications = $db->applications->find(['company_email' => $companyEmail]);

echo "<h2>Applicants</h2>";
foreach ($applications as $app) {
    $student = $db->students->findOne(['email' => $app['student_email']]);
    echo "<div style='margin-bottom: 20px; padding: 10px; border: 1px solid #ccc;'>";
    echo "<strong>Name:</strong> " . htmlspecialchars($student['name']) . "<br>";
    echo "<strong>Email:</strong> " . htmlspecialchars($student['email']) . "<br>";
    echo "<strong>Applied Job ID:</strong> " . $app['job_id'] . "<br>";
    echo "<strong>Applied on:</strong> " . $app['applied_at']->toDateTime()->format('Y-m-d') . "<br>";
    if (!empty($student['resume'])) {
        echo "<a href='" . $student['resume'] . "' target='_blank'>View Resume</a><br>";
    }
    echo "</div>";
}
?>
