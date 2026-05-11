<?php
require 'db.php';
session_start();
if (!isset($_SESSION['student_email'])) {
  header("Location: student_login_register.php");
  exit();
}
$notifications = $db->notifications->find(['to' => $_SESSION['student_email']], ['sort' => ['sent_at' => -1]]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Alerts</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    body { background: #f9fbff; font-family: 'Poppins', sans-serif; }
    .container { margin-top: 60px; }
    .alert-box { box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08); }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="mb-4">📢 Your Notifications</h2>
    <?php foreach ($notifications as $note): ?>
      <div class="alert alert-warning alert-box mb-3">
        <strong><?= htmlspecialchars($note['title']) ?></strong><br>
        <?= htmlspecialchars($note['message']) ?>
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>
