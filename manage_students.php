<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_logged'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'], $_POST['new_status'])) {
    $id = new MongoDB\BSON\ObjectId($_POST['student_id']);
    $newStatus = $_POST['new_status'];
    $allowedStatuses = ['active', 'blocked', 'pending'];

    if (in_array($newStatus, $allowedStatuses)) {
        $db->students->updateOne(['_id' => $id], ['$set' => ['status' => $newStatus]]);
    }
    header("Location: manage_students.php");
    exit();
}

// Block or delete logic
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = new MongoDB\BSON\ObjectId($_GET['id']);

    if ($action === 'delete') {
        $db->students->deleteOne(['_id' => $id]);
    } elseif ($action === 'block') {
        $db->students->updateOne(['_id' => $id], ['$set' => ['status' => 'blocked']]);
    }
    header("Location: manage_students.php");
    exit();
}

// Fetch students
$cursor = $db->students->find([], ['sort' => ['name' => 1]]);
$students = iterator_to_array($cursor, false);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Students - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f4fa;
      font-family: 'Segoe UI', sans-serif;
      padding: 30px;
    }
    h2 {
      color: #004aad;
      margin-bottom: 25px;
      text-align: center;
    }
    .back-button {
      margin-bottom: 25px;
    }
    .back-btn {
      display: inline-block;
      padding: 10px 20px;
      background: #004aad;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(0, 74, 173, 0.2);
      transition: background 0.3s ease;
    }
    .back-btn:hover {
      background-color: #00307d;
    }
    .table-container {
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
    }
    .btn-block {
      background-color: #ffc107;
      color: #fff;
    }
    .btn-block:hover {
      background-color: #e0a800;
    }
    .btn-delete {
      background-color: #dc3545;
      color: #fff;
    }
    .btn-delete:hover {
      background-color: #bb2d3b;
    }
    .cv-link {
      color: #0d6efd;
      text-decoration: none;
    }
    .cv-link:hover {
      text-decoration: underline;
    }
    .no-data {
      text-align: center;
      color: #888;
      padding: 20px;
    }
    form.status-form {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    select.status-dropdown {
      padding: 4px 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .status-label-active {
      color: #198754;
      font-weight: bold;
    }
    .status-label-blocked {
      color: #dc3545;
      font-weight: bold;
    }
    .status-label-pending {
      color: #fd7e14;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="back-button">
    <a href="admin_dashboard.php" class="back-btn">← Back</a>
  </div>

  <h2>👨‍🎓 Manage Registered Students</h2>

  <div class="table-container table-responsive">
    <?php if (count($students) === 0): ?>
      <div class="no-data">No students registered yet.</div>
    <?php else: ?>
      <table class="table table-striped align-middle">
        <thead class="table-primary">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Degree</th>
            <th>Status</th>
            <th>Change Status</th>
            <th>CV</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $student): ?>
            <?php
              $status = $student['status'] ?? 'active';
              $statusClass = 'status-label-' . strtolower($status);
            ?>
            <tr>
              <td><?= htmlspecialchars($student['name'] ?? '-') ?></td>
              <td><?= htmlspecialchars($student['email']) ?></td>
              <td><?= htmlspecialchars($student['degree'] ?? '-') ?></td>
              <td class="<?= $statusClass ?>"><?= htmlspecialchars(ucfirst($status)) ?></td>
              <td>
                <form method="POST" class="status-form">
                  <input type="hidden" name="student_id" value="<?= $student['_id'] ?>">
                  <select name="new_status" class="status-dropdown" required>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="blocked" <?= $status === 'blocked' ? 'selected' : '' ?>>Blocked</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-success">Update</button>
                </form>
              </td>
              <td>
                <?php if (!empty($student['cv_path'])): ?>
                  <a class="cv-link" href="<?= htmlspecialchars($student['cv_path']) ?>" target="_blank">View CV</a>
                <?php else: ?>
                  <span class="text-muted">Not uploaded</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="?action=block&id=<?= $student['_id'] ?>" class="btn btn-sm btn-block me-2">Block</a>
                <a href="?action=delete&id=<?= $student['_id'] ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
