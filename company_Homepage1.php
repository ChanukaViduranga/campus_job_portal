<?php
require 'db.php'; // MongoDB connection
session_start();

if (!isset($_SESSION['company_email'])) {
    header("Location: company_login.php");
    exit();
}

$companyEmail = $_SESSION['company_email'];

$collection = $db->companies;
$company = $collection->findOne(['email' => $companyEmail]);

if (!$company) {
    echo "<script>alert('Company not found. Please log in again.'); window.location.href='company_login.php';</script>";
    exit();
}

$profilePic = isset($company['profile_pic']) ? $company['profile_pic'] : 'default.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .sidebar {
      height: 100vh;
      background: linear-gradient(180deg, #ffffff, #e7f0ff);
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
      transition: all 0.3s;
    }

    .sidebar a {
      display: block;
      padding: 14px 26px;
      color: #333;
      text-decoration: none;
      transition: 0.3s;
      border-radius: 12px;
      margin-bottom: 5px;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background: #e0ebff;
      color: #0056b3;
      font-weight: 500;
    }

    .topbar {
      background: #fff;
      padding: 14px 24px;
      border-bottom: 1px solid #ccc;
      box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
    }

    .profile-img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .btn-blue {
      background: linear-gradient(90deg, #007bff, #0056b3);
      color: white;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-blue:hover {
      background: linear-gradient(90deg, #0056b3, #003f80);
      transform: scale(1.05);
    }

    .card {
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .modal-content {
      border-radius: 16px;
      animation: fadeInUp 0.5s ease;
    }

    @keyframes fadeInUp {
      from {
        transform: translateY(50px);
        opacity: 0;
      }
      to {
        transform: translateY(0px);
        opacity: 1;
      }
    }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar p-3">
    <h4 class="text-center text-primary">Campus Portal</h4>
    <a href="#" class="active">Recruit</a>
    <a href="#">Reminder</a>
    <a href="#">Messages</a>
    <a href="#">Estimate</a>
    <a href="#">Settings</a>
    <hr>
    <a href="logout.php" class="text-danger">Logout</a>
    

  </div>

  <!-- Main Content -->
  <div class="flex-grow-1">
    <div class="topbar d-flex justify-content-between align-items-center">
      <h5>Welcome, <?php echo htmlspecialchars($company['company_name']); ?></h5>
      <img src="<?php echo $profilePic; ?>" class="profile-img" alt="Profile Picture">
    </div>

    <div class="container py-4">
      <div class="d-flex justify-content-between mb-4">
        <h4>Student Profiles</h4>
        <button class="btn btn-blue" onclick="window.location.href='job_post.php'">Post New Job</button>
      </div>

      <div class="row">
        <?php for ($i = 1; $i <= 6; $i++) { ?>
          <div class="col-md-4 mb-4" data-aos="zoom-in">
            <div class="card p-3">
              <div class="d-flex justify-content-between">
                <div>
                  <h5>Student <?php echo $i; ?></h5>
                  <p class="text-muted mb-1">Role: Developer</p>
                  <p class="text-muted">Rating: <?php echo rand(3, 10); ?>/10</p>
                </div>
                <img src="https://randomuser.me/api/portraits/men/<?php echo rand(1, 99); ?>.jpg" class="profile-img" alt="Student">
              </div>
              <div class="d-flex justify-content-between mt-3">
                <button class="btn btn-sm btn-blue">Book</button>
                <button class="btn btn-sm btn-outline-secondary">View</button>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true
  });
</script>
</body>
</html>
