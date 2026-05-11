<?php
session_start();
require 'db.php'; // MongoDB connection

$filterKeyword = $_GET['filter'] ?? '';
$query = [];

if (!empty($filterKeyword)) {
    $regex = new MongoDB\BSON\Regex($filterKeyword, 'i');
    $query = [
        '$or' => [
            ['qualifications' => $regex],
            ['skills' => $regex],
        ]
    ];
}

$students = $db->students->find($query);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>View Students - CampusPortal</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      padding: 30px;
      background: #f9fafc;
    }

    h2 {
      text-align: center;
      color: #003b8b;
    }

    .search-bar {
      max-width: 400px;
      margin: 20px auto;
      display: flex;
    }

    .search-bar input {
      flex: 1;
      padding: 10px;
      border-radius: 6px 0 0 6px;
      border: 1px solid #ccc;
    }

    .search-bar button {
      padding: 10px 15px;
      border: none;
      background: #004aad;
      color: white;
      border-radius: 0 6px 6px 0;
      cursor: pointer;
    }

    .student-card {
      max-width: 800px;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .student-card h3 {
      margin: 0;
      color: #004aad;
    }

    .student-card p {
      margin: 6px 0;
    }

    .student-card a {
      display: inline-block;
      margin-top: 10px;
      color: #004aad;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h2>🎓 Browse Students</h2>

<form class="search-bar" method="GET">
  <input type="text" name="filter" placeholder="Filter by skill or qualification" value="<?php echo htmlspecialchars($filterKeyword); ?>">
  <button type="submit">Search</button>
</form>

<?php foreach ($students as $student): ?>
  <div class="student-card">
    <h3><?php echo htmlspecialchars($student['name']); ?></h3>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
    <p><strong>Qualifications:</strong> <?php echo nl2br(htmlspecialchars($student['qualifications'])); ?></p>
    <p><strong>Skills:</strong> <?php echo htmlspecialchars($student['skills']); ?></p>
    <?php if (!empty($student['cv_path'])): ?>
      <a href="<?php echo htmlspecialchars($student['cv_path']); ?>" target="_blank">📄 View CV</a>
    <?php endif; ?>
  </div>
<?php endforeach; ?>

</body>
</html>
