<?php
session_start();
require 'db.php'; // MongoDB connection

// Simulated login (Replace this with actual session check)
$studentEmail = $_SESSION['student_email'] ?? 'student@example.com';
$studentName = $_SESSION['student_name'] ?? 'Anonymous';

// Upload logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qualifications = $_POST['qualifications'];
    $skills = $_POST['skills'];
    $cvPath = '';

    // Handle CV file upload
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/cvs/';
        $filename = basename($_FILES['cv']['name']);
        $targetPath = $uploadDir . time() . '_' . $filename;
        move_uploaded_file($_FILES['cv']['tmp_name'], $targetPath);
        $cvPath = $targetPath;
    }

    // Store in DB
    $studentData = [
        'email' => $studentEmail,
        'name' => $studentName,
        'qualifications' => $qualifications,
        'skills' => $skills,
        'cv_path' => $cvPath,
        'uploaded_at' => new MongoDB\BSON\UTCDateTime()
    ];

    $db->students->updateOne(
        ['email' => $studentEmail],
        ['$set' => $studentData],
        ['upsert' => true]
    );

    header("Location: student_cv_upload.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Upload CV - CampusPortal</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      padding: 30px;
      background: #f0f4f8;
    }

    .container {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #003b8b;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      background: #004aad;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 6px;
      margin-top: 15px;
      cursor: pointer;
    }

    .success {
      color: green;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📤 Upload Your CV & Qualifications</h2>

  <?php if (isset($_GET['success'])): ?>
    <p class="success">✅ Your CV was uploaded successfully!</p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <textarea name="qualifications" rows="4" placeholder="Your qualifications (e.g., BSc in CS, GPA 3.6, A/Ls...)" required></textarea>
    <input type="text" name="skills" placeholder="Key Skills (e.g., Java, Python, React)" required>
    <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
    <button type="submit">Upload CV</button>
  </form>
</div>

</body>
</html>
