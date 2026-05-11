<?php
session_start();
if (!isset($_SESSION['student_email'])) {
  header("Location: student_login_register.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Easy Job Search</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f3f7ff; }
    .container { margin-top: 60px; }
    .card { box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="mb-4">🎯 Filter Jobs by Skills, Department & CGPA</h2>
    <form action="jobs.php" method="get" class="row g-3">
      <div class="col-md-4">
        <input type="text" name="department" class="form-control" placeholder="Department">
      </div>
      <div class="col-md-4">
        <input type="text" name="skills" class="form-control" placeholder="Skills (comma separated)">
      </div>
      <div class="col-md-4">
        <input type="number" step="0.01" name="cgpa" class="form-control" placeholder="Minimum CGPA">
      </div>
      <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary">Search Jobs</button>
      </div>
    </form>
  </div>
</body>
</html>
