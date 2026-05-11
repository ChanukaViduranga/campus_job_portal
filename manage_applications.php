<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_logged'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle delete application
if (isset($_GET['delete']) && $_GET['delete']) {
    $appId = new MongoDB\BSON\ObjectId($_GET['delete']);
    $db->applications->deleteOne(['_id' => $appId]);
    header("Location: manage_applications.php");
    exit();
}

// Fetch all applications
$applications = $db->applications->find([], ['sort' => ['applied_at' => -1]]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Applications - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #eef3f9;
      font-family: 'Segoe UI', sans-serif;
      padding: 30px;
    }

    h2 {
      color: #004aad;
      margin-bottom: 25px;
    }

    .table-container {
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .btn-danger {
      background-color: #dc3545;
      color: white;
    }

    .btn-danger:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📥 Manage Job Applications</h2>

  <div class="table-container table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Student Name</th>
          <th>Email</th>
          <th>Applied Job</th>
          <th>Company</th>
          <th>Applied On</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($applications as $app): ?>
          <tr>
            <td><?= htmlspecialchars($app['student_name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($app['student_email'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($app['job_title'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($app['company_name'] ?? 'N/A') ?></td>
            <td><?= isset($app['applied_at']) ? $app['applied_at']->toDateTime()->format('Y-m-d') : '—' ?></td>
            <td>
              <a href="?delete=<?= $app['_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this application?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
