<?php
require 'db.php';
session_start();

if (!isset($_SESSION['student_email'])) {
    header("Location: student_login.php");
    exit();
}

$email = $_SESSION['student_email'];
$students = $db->students;
$student = $students->findOne(['email' => $email]);

if (!$student) {
    echo "<script>alert('Student not found.'); window.location.href='student_login.php';</script>";
    exit();
}

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $skills = $_POST['skills'];
    $contact = $_POST['contact'];
    $bio = $_POST['bio'];

    if (!empty($_FILES['profile_pic']['tmp_name'])) {
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $newName = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'uploads/' . $newName);
        $students->updateOne(['email' => $email], ['$set' => ['profile_pic' => 'uploads/' . $newName]]);
        $student['profile_pic'] = 'uploads/' . $newName;
    }

    if (!empty($_FILES['resume']['tmp_name'])) {
        $resumeName = uniqid() . '_' . basename($_FILES['resume']['name']);
        move_uploaded_file($_FILES['resume']['tmp_name'], 'uploads/' . $resumeName);
        $students->updateOne(['email' => $email], ['$set' => ['resume' => 'uploads/' . $resumeName]]);
        $student['resume'] = 'uploads/' . $resumeName;
    }

    $students->updateOne(['email' => $email], ['$set' => [
        'name' => $name,
        'course' => $course,
        'skills' => $skills,
        'contact' => $contact,
        'bio' => $bio
    ]]);

    $student['name'] = $name;
    $student['course'] = $course;
    $student['skills'] = $skills;
    $student['contact'] = $contact;
    $student['bio'] = $bio;
    $success = 'Profile updated successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile – Campus Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: var(--bg-color, #eef2f7);
      font-family: 'Segoe UI', sans-serif;
      transition: background 0.5s, color 0.5s;
    }
    .profile-card {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
      animation: fadeIn 1s ease-in-out;
    }
    .profile-img {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #4facfe;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .profile-img:hover {
      transform: scale(1.05);
    }
    .btn-upload, .btn-update {
      border-radius: 30px;
      transition: transform 0.3s;
    }
    .btn-upload:hover, .btn-update:hover {
      transform: scale(1.05);
    }
    .input-group-text {
      background: #4facfe;
      color: white;
      border: none;
    }
    .dark-mode {
      --bg-color: #121212;
      background-color: var(--bg-color);
      color: white;
    }
    .back-btn {
      background-color: #4facfe;
      color: white;
      font-weight: bold;
      padding: 8px 20px;
      border-radius: 30px;
      text-decoration: none;
      transition: 0.3s;
    }
    .back-btn:hover {
      background-color: #3a8cd8;
    }
    .form-label {
      font-weight: 600;
      color: #333;
    }
    .dark-mode .form-label {
      color: #ddd;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<div class="container">
  <div class="d-flex justify-content-between align-items-center mt-4 mb-3 px-2" data-aos="fade-down">
    <a href="homepage.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    <div class="form-check form-switch d-flex align-items-center">
      <label class="form-check-label me-2 fw-bold" for="darkModeSwitch">Dark</label>
      <input class="form-check-input" type="checkbox" id="darkModeSwitch" onchange="toggleDarkMode()">
    </div>
  </div>

  <div class="profile-card" data-aos="fade-up">
    <h3 class="mb-4 text-center text-primary">👩‍🎓 Your Student Profile</h3>

    <?php if ($success): ?>
      <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true" style="position: absolute; top: 20px; right: 20px; z-index: 1000;">
        <div class="d-flex">
          <div class="toast-body">
            <?= htmlspecialchars($success) ?>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    <?php endif; ?>

    <div class="text-center mb-4">
      <img src="<?= htmlspecialchars($student['profile_pic'] ?? 'default_student.jpg') ?>" class="profile-img" alt="Profile Picture">
    </div>

    <form method="POST" enctype="multipart/form-data" data-aos="fade-up" data-aos-delay="200">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($student['name']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Course / Degree</label>
        <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($student['course']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Skills</label>
        <input type="text" name="skills" class="form-control" value="<?= htmlspecialchars($student['skills'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Contact</label>
        <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($student['contact'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="3"><?= htmlspecialchars($student['bio'] ?? '') ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Change Profile Picture</label>
        <input type="file" name="profile_pic" accept="image/*" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Upload Resume (PDF)</label>
        <input type="file" name="resume" accept="application/pdf" class="form-control">
        <?php if (!empty($student['resume'])): ?>
          <a href="<?= $student['resume'] ?>" target="_blank" class="btn btn-outline-primary mt-2"><i class="fas fa-file-pdf"></i> View Uploaded Resume</a>
        <?php endif; ?>
      </div>

      <button type="submit" name="update_profile" class="btn btn-update btn-primary w-100 mt-3">✅ Update Profile</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
  AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

  window.addEventListener('DOMContentLoaded', () => {
    const darkMode = localStorage.getItem('darkMode') === 'true';
    document.getElementById('darkModeSwitch').checked = darkMode;
    if (darkMode) document.body.classList.add('dark-mode');
  });

  function toggleDarkMode() {
    const enabled = document.getElementById('darkModeSwitch').checked;
    document.body.classList.toggle('dark-mode', enabled);
    localStorage.setItem('darkMode', enabled);
  }
</script>
</body>
</html>
