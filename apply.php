<?php
require 'db.php';

$jobId = $_GET['id'] ?? null;
$job = null;

if ($jobId) {
    $job = $db->jobs->findOne(['_id' => new MongoDB\BSON\ObjectId($jobId)]);
    if (!$job) {
        die("Job not found.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for Job - CampusPortal</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background: #e9f0f5;
      padding: 30px;
    }

    .container {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    h2 {
      color: #004aad;
      margin-bottom: 10px;
    }

    p {
      margin-bottom: 15px;
      color: #555;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      background-color: #004aad;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
    }

    button:hover {
      background-color: #003481;
    }

    .job-summary {
      background: #f6f9fc;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Apply for "<?php echo htmlspecialchars($job['title']); ?>"</h2>
  <div class="job-summary">
    <strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?><br>
    <strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?><br>
    <strong>Deadline:</strong> <?php echo htmlspecialchars($job['deadline']); ?>
  </div>

  <form action="submit_application.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="job_id" value="<?php echo $job['_id']; ?>">

    <label for="name">Your Full Name</label>
    <input type="text" name="name" required>

    <label for="email">Your Email</label>
    <input type="email" name="email" required>

    <label for="cv">Upload CV (PDF only)</label>
    <input type="file" name="cv" accept=".pdf" required>

    <label for="message">Cover Letter / Message</label>
    <textarea name="message" rows="4"></textarea>

    <button type="submit">Submit Application</button>
  </form>
</div>

</body>
</html>
