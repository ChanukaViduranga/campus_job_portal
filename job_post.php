<?php
session_start();
require 'db.php'; // MongoDB connection

if (!isset($_SESSION['company_email'])) {
    header("Location: company_login_register.php");
    exit();
}

$companyEmail = $_SESSION['company_email'];
$companyName = $_SESSION['company_name'] ?? 'Company';

// Handle new job post submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $jobData = [
        'company_email' => $companyEmail,
        'company_name' => $companyName,
        'title' => $_POST['title'],
        'description' => $_POST['description'],
        'location' => $_POST['location'],
        'deadline' => $_POST['deadline'],
        'posted_at' => new MongoDB\BSON\UTCDateTime()
    ];
    $db->jobs->insertOne($jobData);
    header("Location: company_homepage1.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Dashboard - CampusPortal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f2f5;
      padding: 20px;
      color: #333;
    }

    h1 {
      text-align: center;
      color: #004aad;
    }

    .post-job {
      max-width: 800px;
      background: white;
      margin: 30px auto;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .post-job form input,
    .post-job form textarea {
      width: 100%;
      margin-bottom: 12px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .post-job form button {
      background: #004aad;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .alert-success {
      max-width: 600px;
      margin: 20px auto;
      text-align: center;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h1>Welcome, <?php echo htmlspecialchars($companyName); ?> 👋</h1>

<?php if (isset($_GET['success'])): ?>
  <div class="alert alert-success">
    ✅ Your job has been posted successfully!
  </div>
<?php endif; ?>

<!-- Post New Job -->
<div class="post-job">
  <h2>📢 Post a New Job / Internship</h2>
  <form method="POST">
    <input type="text" name="title" placeholder="Job Title" required>
    <textarea name="description" rows="4" placeholder="Job Description" required></textarea>
    <input type="text" name="location" placeholder="Location (e.g., Remote / On-site)" required>
    <input type="date" name="deadline" required>
    <button type="submit">Post Job</button>
  </form>
</div>

</body>
</html>
