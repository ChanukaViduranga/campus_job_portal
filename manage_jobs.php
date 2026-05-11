<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_logged'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle delete action
if (isset($_GET['delete']) && $_GET['delete']) {
    $jobId = new MongoDB\BSON\ObjectId($_GET['delete']);
    $db->jobs->deleteOne(['_id' => $jobId]);
    header("Location: manage_jobs.php");
    exit();
}

// Fetch jobs
$jobs = $db->jobs->find([], ['sort' => ['posted_at' => -1]]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Jobs - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f1f5fc;
      font-family: 'Segoe UI', sans-serif;
      padding: 30px;
    }

    h2 {
      color: #004aad;
      margin-bottom: 25px;
    }

    .table-wrapper {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .btn-delete {
      background-color: #dc3545;
      color: white;
    }

    .btn-delete:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📄 Manage Job Posts</h2>

  <div class="table-wrapper table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Job Title</th>
          <th>Company</th>
          <th>Location</th>
          <th>Deadline</th>
          <th>Posted On</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($jobs as $job): ?>
          <tr>
            <td><?= htmlspecialchars($job['title']) ?></td>
            <td><?= htmlspecialchars($job['company_name']) ?></td>
            <td><?= htmlspecialchars($job['location']) ?></td>
            <td><?= htmlspecialchars($job['deadline']) ?></td>
            <td><?= $job['posted_at']->toDateTime()->format('Y-m-d') ?></td>
            <td>
              <a href="?delete=<?= $job['_id'] ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure to delete this job post?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
