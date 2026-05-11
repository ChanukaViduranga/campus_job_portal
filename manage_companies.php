<?php
session_start();
if (!isset($_SESSION['admin_logged'])) {
    header("Location: admin_login.php");
    exit();
}

require 'db.php'; // your MongoDB connection

$updateMessage = '';
$deleteMessage = '';

// Handle status update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['company_id'], $_POST['new_status'])) {
        $companyId = $_POST['company_id'];
        $newStatus = $_POST['new_status'];

        // Validate status input
        $allowedStatuses = ['Pending', 'Approved', 'Rejected'];
        if (in_array($newStatus, $allowedStatuses)) {
            try {
                $db->companies->updateOne(
                    ['_id' => new MongoDB\BSON\ObjectId($companyId)],
                    ['$set' => ['status' => $newStatus]]
                );
                $updateMessage = "Status updated successfully.";
            } catch (Exception $e) {
                $updateMessage = "Failed to update status: " . $e->getMessage();
            }
        } else {
            $updateMessage = "Invalid status selected.";
        }
    }
    // Handle delete company
    elseif (isset($_POST['delete_company_id'])) {
        $deleteCompanyId = $_POST['delete_company_id'];
        try {
            $result = $db->companies->deleteOne(['_id' => new MongoDB\BSON\ObjectId($deleteCompanyId)]);
            if ($result->getDeletedCount() > 0) {
                $deleteMessage = "Company deleted successfully.";
            } else {
                $deleteMessage = "Company not found or already deleted.";
            }
        } catch (Exception $e) {
            $deleteMessage = "Failed to delete company: " . $e->getMessage();
        }
    }
}

// Fetch all companies
$companies = $db->companies->find([], ['sort' => ['registered_at' => -1]]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Companies - Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: #f5f9ff;
      padding: 40px 20px;
      color: #333;
    }
    h2 {
      color: #004aad;
      text-align: center;
      margin-bottom: 15px;
    }
    .back-button-container {
      max-width: 700px;
      margin: 10 auto 30px;
      text-align: left;
    }
    .back-btn {
      display: inline-block;
      padding: 10px 18px;
      background: #004aad;
      color: white;
      font-weight: 600;
      border-radius: 8px;
      text-decoration: none;
      box-shadow: 0 4px 10px rgba(0, 74, 173, 0.3);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      font-family: 'Inter', sans-serif;
    }
    .back-btn:hover {
      background-color: #00307d;
      box-shadow: 0 6px 15px rgba(0, 48, 125, 0.5);
    }
    .message {
      max-width: 700px;
      margin: 0 auto 20px;
      padding: 10px 15px;
      border-radius: 6px;
      background-color: #d4edda;
      color: #155724;
      font-weight: 600;a
      text-align: center;
    }
    .error-message {
      background-color: #f8d7da;
      color: #721c24;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #eee;
      text-align: left;
      vertical-align: middle;
    }
    th {
      background-color: #004aad;
      color: white;
    }
    tr:hover {
      background-color: #f0f5ff;
    }
    select.status-select {
      padding: 6px 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-weight: 600;
      cursor: pointer;
    }
    button.update-btn, button.delete-btn {
      background-color: #004aad;
      color: white;
      border: none;
      padding: 7px 14px;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button.update-btn:hover {
      background-color: #00307d;
    }
    button.delete-btn {
      background-color: #b22222;
    }
    button.delete-btn:hover {
      background-color: #7a1212;
    }
    .status-pending {
      color: #b8860b;
      font-weight: 600;
    }
    .status-approved {
      color: #2e8b57;
      font-weight: 600;
    }
    .status-rejected {
      color: #b22222;
      font-weight: 600;
    }
    .no-data {
      text-align: center;
      padding: 20px;
      color: #777;
    }
    form.status-form, form.delete-form {
      margin: 0;
      display: flex;
      gap: 8px;
      align-items: center;
    }
  </style>
</head>
<body>

  <div class="back-button-container">
    <a href="admin_dashboard.php" class="back-btn">← Back</a>
  </div>

  <h2>Manage Companies</h2>

  <?php if (!empty($updateMessage)): ?>
    <div class="message"><?= htmlspecialchars($updateMessage) ?></div>
  <?php endif; ?>

  <?php if (!empty($deleteMessage)): ?>
    <div class="message <?= strpos($deleteMessage, 'Failed') !== false ? 'error-message' : '' ?>">
      <?= htmlspecialchars($deleteMessage) ?>
    </div>
  <?php endif; ?>

  <table>
    <thead>
      <tr>
        <th>Company Name</th>
        <th>Email</th>
        <th>Status</th>
        <th>Change Status</th>
        <th>Registered At</th>
        <th>Delete</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($companies->isDead()) : ?>
        <tr><td colspan="6" class="no-data">No companies found.</td></tr>
      <?php else: ?>
        <?php foreach ($companies as $company): ?>
          <?php
            $currentStatus = $company['status'] ?? 'Pending';
            $statusClass = 'status-' . strtolower($currentStatus);
          ?>
          <tr>
            <td><?= htmlspecialchars($company['company_name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($company['company_email'] ?? 'N/A') ?></td>
            <td class="<?= $statusClass ?>"><?= htmlspecialchars($currentStatus) ?></td>
            <td>
              <form method="POST" class="status-form">
                <input type="hidden" name="company_id" value="<?= htmlspecialchars($company['_id']) ?>">
                <select name="new_status" class="status-select" required>
                  <option value="Pending" <?= $currentStatus === 'Pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="Approved" <?= $currentStatus === 'Approved' ? 'selected' : '' ?>>Approved</option>
                  <option value="Rejected" <?= $currentStatus === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
                <button type="submit" class="update-btn">Update</button>
              </form>
            </td>
            <td>
              <?php 
                if (isset($company['registered_at']) && $company['registered_at'] instanceof MongoDB\BSON\UTCDateTime) {
                  echo $company['registered_at']->toDateTime()->format('Y-m-d');
                } else {
                  echo 'N/A';
                }
              ?>
            </td>
            <td>
              <form method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this company?');">
                <input type="hidden" name="delete_company_id" value="<?= htmlspecialchars($company['_id']) ?>">
                <button type="submit" class="delete-btn">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

</body>
</html>
