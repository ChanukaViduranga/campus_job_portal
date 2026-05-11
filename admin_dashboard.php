<?php
session_start();
if (!isset($_SESSION['admin_logged'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Campus Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #004aad;
      --accent: #00c2cb;
      --bg: #f5f9ff;
    }

    body {
      background-color: var(--bg);
      font-family: 'Inter', sans-serif;
      padding: 30px;
    }

    .dashboard-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      padding: 30px;
      margin-bottom: 30px;
      text-align: center;
    }

    .dashboard-card h2 {
      color: var(--primary);
      margin-bottom: 20px;
    }

    .admin-options a {
      display: block;
      margin: 15px auto;
      padding: 14px 20px;
      max-width: 300px;
      font-weight: 600;
      text-decoration: none;
      border-radius: 10px;
      color: white;
      background-color: var(--primary);
      transition: 0.3s;
    }

    .admin-options a:hover {
      background-color: var(--accent);
      transform: translateY(-2px);
    }

    .logout-link {
      background-color: #dc3545 !important;
    }

    @media (max-width: 600px) {
      .dashboard-card {
        padding: 20px;
      }

      .admin-options a {
        font-size: 0.95rem;
        padding: 12px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="dashboard-card">
    <h2>👋 Welcome, Admin</h2>
    <p class="text-muted mb-4">Manage the portal users and activities from here.</p>
    <div class="admin-options">
      <a href="manage_students.php">👨‍🎓 Manage Students</a>
      <a href="manage_companies.php">🏢 Manage Companies</a>
      <a href="manage_jobs.php">📄 View All Job Posts</a>
      <a href="manage_applications.php">📂 View Student Applications</a>
      <a href="admin_login.php" class="logout-link">🚪 Logout</a>
    </div>
  </div>
</div>

</body>
</html>
