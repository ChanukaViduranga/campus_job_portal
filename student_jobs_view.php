<?php
require 'db.php'; // MongoDB connection

// Fetch all job posts (you can add filters later)
$jobs = $db->jobs->find([], ['sort' => ['posted_at' => -1]]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Jobs - CampusPortal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f9fafc;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #003b8b;
      margin-bottom: 30px;
    }

    .job-container {
      max-width: 1100px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }

    .job-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.07);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .job-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .job-card h3 {
      margin-top: 0;
      color: #004aad;
      font-size: 1.3rem;
    }

    .job-card .company {
      font-weight: bold;
      color: #333;
      margin-bottom: 8px;
    }

    .job-card .location,
    .job-card .deadline {
      font-size: 0.9rem;
      color: #666;
    }

    .job-card .description {
      margin-top: 10px;
      font-size: 0.95rem;
      color: #444;
    }

    .job-card .posted {
      margin-top: 12px;
      font-size: 0.8rem;
      color: #aaa;
    }

    @media (max-width: 600px) {
      body {
        padding: 10px;
      }
    }

    .btn-apply {
      display: inline-block;
      margin-top: 8px;
      background-color: #004aad;
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s;
    }

    .btn-apply:hover {
      background-color: #00337f;
    }

    .back-btn {
      display: inline-block;
      background-color: #004aad;
      color: white;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      margin-bottom: 30px;
      transition: background-color 0.3s;
    }

    .back-btn:hover {
      background-color: #00337f;
    }

    .top-bar {
      display: flex;
      justify-content: flex-start;
      align-items: center;
      margin-bottom: 20px;
      max-width: 1100px;
      margin-left: auto;
      margin-right: auto;
    }
  </style>
</head>
<body>

<div class="top-bar">
  <a href="homepage.php" class="back-btn">⬅ Back</a>
</div>

<h1>🔍 Explore Job & Internship Opportunities</h1>

<div class="job-container">
  <?php foreach ($jobs as $job): ?>
    <div class="job-card">
      <h3><?php echo htmlspecialchars($job['title']); ?></h3>
      <div class="company"><?php echo htmlspecialchars($job['company_name']); ?></div>
      <div class="location">📍 <?php echo htmlspecialchars($job['location']); ?></div>
      <div class="deadline">🗓️ Apply Before: <?php echo htmlspecialchars($job['deadline']); ?></div>
      <div class="description"><?php echo nl2br(htmlspecialchars(mb_strimwidth($job['description'], 0, 150, '...'))); ?></div>
      <div class="posted">Posted on: <?php echo $job['posted_at']->toDateTime()->format('Y-m-d'); ?></div>
      <div style="margin-top: 15px;">
        <a href="apply.php?id=<?php echo $job['_id']; ?>" class="btn-apply">Apply Now</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

</body>
</html>
