<?php
require 'db.php'; // MongoDB connection

$latestJobs = $db->jobs->find([], [
  'limit' => 5,
  'sort' => ['posted_at' => -1]
]);

session_start();
if (!isset($_SESSION['student_email'])) {
    header("Location: student_login_register.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Campus Recruitment Portal - Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --main-blue: #004aad;
      --accent: #ffd700;
      --bg-light: #f3f7ff;
      --box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: var(--bg-light);
      color: #333;
      overflow-x: hidden;
      transition: background 0.3s ease, color 0.3s ease;
    }

    body.dark-mode {
      background-color: #0f172a;
      color: #f1f5f9;
    }

    header {
      background: var(--main-blue);
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: var(--box-shadow);
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 700;
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 25px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      position: relative;
    }

    nav a::after {
      content: '';
      width: 0;
      height: 2px;
      background: var(--accent);
      position: absolute;
      left: 0;
      bottom: -5px;
      transition: width 0.3s ease;
    }

    nav a:hover::after {
      width: 100%;
    }

    .dark-toggle {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-left: 20px;
    }

    .dark-toggle input {
      transform: scale(1.3);
      cursor: pointer;
    }

    .hero {
      background: linear-gradient(135deg, #6dd5fa, #2980b9);
      color: white;
      padding: 100px 20px;
      text-align: center;
      position: relative;
      overflow: hidden;
      transition: background 0.3s ease;
    }

    body.dark-mode .hero {
      background: linear-gradient(135deg, #0d1b2a, #1b263b);
      color: #e2e8f0;
    }

    .hero h1, .hero p {
      opacity: 0;
      transform: translateY(40px);
      animation: fadeInUp 1s forwards;
    }

    .hero h1 {
      font-size: 3rem;
      animation-delay: 0.2s;
    }

    .hero p {
      font-size: 1.2rem;
      margin: 20px 0 30px;
      animation-delay: 0.4s;
    }

    .btn {
      background: white;
      color: var(--main-blue);
      padding: 12px 30px;
      border: none;
      border-radius: 25px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      z-index: 1;
      animation: fadeInUp 1s forwards;
      animation-delay: 0.6s;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background: var(--accent);
      color: black;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 300%;
      height: 300%;
      background: rgba(255, 255, 255, 0.4);
      transition: all 0.6s ease;
      border-radius: 50%;
      transform: translate(-50%, -50%) scale(0);
      z-index: -1;
    }

    .btn:active::before {
      transform: translate(-50%, -50%) scale(1);
    }

    .features {
      padding: 60px 40px;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .feature-box {
      background: white;
      padding: 30px;
      border-radius: 18px;
      width: 280px;
      box-shadow: var(--box-shadow);
      transition: transform 0.4s ease, box-shadow 0.4s ease, border 0.4s ease;
      opacity: 0;
      transform: translateY(30px);
      text-decoration: none;
      color: inherit;
      border: 2px solid transparent;
      position: relative;
      overflow: hidden;
    }

    .feature-box::before {
      content: "";
      position: absolute;
      top: -2px;
      left: -2px;
      right: -2px;
      bottom: -2px;
      background: linear-gradient(135deg, #00f0ff, #ffaf00, #00f0ff);
      z-index: -1;
      border-radius: 20px;
      background-size: 300% 300%;
      opacity: 0;
      transition: opacity 0.5s ease;
      animation: gradientMove 5s infinite linear;
    }

    .feature-box:hover::before {
      opacity: 1;
    }

    .feature-box:hover {
      transform: translateY(-12px) scale(1.02);
      box-shadow: 0 16px 32px rgba(0, 0, 0, 0.15);
    }

    .feature-box .icon {
      font-size: 2.5rem;
      margin-bottom: 10px;
      transition: transform 0.4s ease;
    }

    .feature-box:hover .icon {
      transform: scale(1.25);
    }

    .feature-box h3 {
      color: var(--main-blue);
      font-size: 1.2rem;
      position: relative;
    }

    .feature-box h3::after {
      content: '';
      display: block;
      width: 0%;
      height: 3px;
      background: var(--accent);
      transition: width 0.3s ease;
      margin-top: 6px;
    }

    .feature-box:hover h3::after {
      width: 40%;
    }

    .feature-box p {
      color: #555;
      font-size: 0.95rem;
    }

    body.dark-mode .feature-box {
      background: #1e293b;
      color: #e2e8f0;
    }

    body.dark-mode .feature-box p {
      color: #cbd5e1;
    }

    footer {
      background: var(--main-blue);
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }

    .notification-container {
      position: fixed;
      top: 100px;
      right: 20px;
      z-index: 10000;
      width: 300px;
    }

    .notification {
      background: #fff9e6;
      border-left: 5px solid #ffc107;
      padding: 15px;
      margin-bottom: 12px;
      border-radius: 6px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
      animation: slideIn 0.5s ease forwards;
      position: relative;
    }

    body.dark-mode .notification {
      background: #1f2937;
      color: #fffbe6;
      border-left-color: #facc15;
    }

    .close-btn {
      position: absolute;
      right: 10px;
      top: 8px;
      background: transparent;
      border: none;
      font-size: 1.2rem;
      cursor: pointer;
      color: #555;
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">CampusPortal</div>
    <nav>
      <ul>
        <li><a href="homepage.php">Home</a></li>
        <li><a href="student_jobs_view.php">Jobs</a></li>
        <li><a href="student_profile.php">Profile</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
    <div class="dark-toggle">
      <input type="checkbox" id="darkModeToggle" title="Toggle Dark Mode">
      <label for="darkModeToggle" style="color:white;">🌙</label>
    </div>
  </header>

  <section class="hero">
    <h1 id="welcomeText">Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h1>
    <p>Your gateway to internships, jobs, and career success.</p>
    <a href="jobs.php" class="btn">Explore Jobs</a>
  </section>

  <section class="features">
    <a href="student_jobs_view.php" class="feature-box">
      <div class="icon">🎯</div>
      <h3>Easy Job Search</h3>
      <p>Filter jobs based on department, skills, and CGPA.</p>
    </a>

    <a href="student_cv_upload.php" class="feature-box">
      <div class="icon">🤝</div>
      <h3></h3>
      <p>Minimal UI for a smoother experience across all devices.</p>
    </a>

    <a href="alerts.php" class="feature-box">
      <div class="icon">📢</div>
      <h3>Instant Alerts</h3>
      <p>Get real-time updates for interviews and results.</p>
    </a>
  </section>

  <footer>
    <p>© 2025 CampusPortal. All rights reserved.</p>
  </footer>

  <div id="jobNotifications" class="notification-container">
    <?php foreach ($latestJobs as $job): ?>
      <div class="notification">
        <strong><?php echo htmlspecialchars($job['title']); ?></strong><br>
        <?php echo htmlspecialchars($job['company_name']); ?> |
        <?php echo htmlspecialchars($job['location']); ?>
        <button class="close-btn">&times;</button>
      </div>
    <?php endforeach; ?>
  </div>

  <script>
    // Feature box fade-in
    const boxes = document.querySelectorAll('.feature-box');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = 1;
          entry.target.style.transform = "translateY(0)";
        }
      });
    }, { threshold: 0.5 });
    boxes.forEach(box => observer.observe(box));

    // Welcome typing effect
    const welcome = document.getElementById("welcomeText");
    const text = welcome.innerText;
    let i = 0;
    function typeWriter() {
      if (i <= text.length) {
        welcome.innerText = text.substring(0, i);
        i++;
        setTimeout(typeWriter, 50);
      }
    }
    typeWriter();

    // Notification dismiss
    document.querySelectorAll('.close-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        this.parentElement.style.display = 'none';
      });
    });

    setTimeout(() => {
      document.querySelectorAll('.notification').forEach(note => {
        note.style.opacity = '0';
        setTimeout(() => note.remove(), 500);
      });
    }, 10000);

    // 🌙 Dark Mode Toggle
    const toggle = document.getElementById('darkModeToggle');
    window.addEventListener('DOMContentLoaded', () => {
      if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
        toggle.checked = true;
      }
    });
    toggle.addEventListener('change', () => {
      if (toggle.checked) {
        document.body.classList.add('dark-mode');
        localStorage.setItem('theme', 'dark');
      } else {
        document.body.classList.remove('dark-mode');
        localStorage.setItem('theme', 'light');
      }
    });
  </script>

</body>
</html>
