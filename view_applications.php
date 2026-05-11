<?php
session_start();
require 'db.php';

// Make sure company is logged in
if (!isset($_SESSION['company_email'])) {
    header("Location: company_login.php");
    exit();
}

$companyEmail = $_SESSION['company_email'];

// Fetch all jobs posted by this company
$jobs = $db->jobs->find(['company_email' => $companyEmail]);

// Build job ID to title mapping
$jobMap = [];
$jobIds = [];

foreach ($jobs as $job) {
    $id = (string)$job['_id'];
    $jobMap[$id] = $job['title'];
    $jobIds[] = new MongoDB\BSON\ObjectId($id);
}

// Fetch all applications for these jobs
$applications = $db->applications->find(['job_id' => ['$in' => $jobIds]]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Applications - CampusPortal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f7fa;
      font-family: 'Poppins', sans-serif;
      padding: 30px;
    }

    h2 {
      color: #004aad;
      margin-bottom: 30px;
    }

    .app-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
      padding: 20px;
      margin-bottom: 20px;
    }

    .cv-link {
      color: #007bff;
      text-decoration: none;
    }

    .cv-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📂 Applications for Your Job Postings</h2>

  <?php
  $count = 0;
  foreach ($applications as $app):
    $jobId = (string)$app['job_id'];
    $jobTitle = $jobMap[$jobId] ?? 'Unknown';
    $count++;
  ?>
    <div class="app-card">
      <h5>👤 <?php echo htmlspecialchars($app['name']); ?> <small class="text-muted">(<?php echo htmlspecialchars($app['email']); ?>)</small></h5>
      <p><strong>Job Title:</strong> <?php echo htmlspecialchars($jobTitle); ?></p>
      <p><strong>Cover Letter / Message:</strong><br><?php echo nl2br(htmlspecialchars($app['message'])); ?></p>
      <p><strong>Applied On:</strong> <?php echo $app['applied_at']->toDateTime()->format('Y-m-d H:i'); ?></p>
      <a class="cv-link" href="<?php echo $app['cv_path']; ?>" target="_blank">📄 Download CV</a>
    </div>
  <?php endforeach; ?>

  <?php if ($count === 0): ?>
    <div class="alert alert-info">No applications found for your job posts yet.</div>
  <?php endif; ?>
</div>

</body>
</html>
