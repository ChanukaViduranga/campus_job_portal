<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Campus Portal - Select Role</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }

    body, html {
      height: 100%;
      margin: 0;
      overflow: hidden;
    }

    /* Background Video */
    .video-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -2;
    }

    /* Overlay blur */
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      backdrop-filter: blur(6px);
      background: rgba(0, 0, 0, 0.3);
      z-index: -1;
    }

    .card {
      background: rgba(255, 255, 255, 0.54);
      padding: 50px 30px;
      border-radius: 20px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
      text-align: center;
      max-width: 400px;
      width: 100%;
      animation: slideIn 1s ease;
    }

    h1 {
      color: #004aad;
      font-weight: 600;
      margin-bottom: 25px;
    }

    .btn-custom {
      padding: 12px 30px;
      font-size: 1.1rem;
      border-radius: 30px;
      background-color: #004aad;
      color: white;
      border: none;
      margin: 10px 0;
      transition: all 0.3s ease;
      display: block;
      text-decoration: none;
    }

    .btn-custom:hover {
      background-color: #0073e6;
      transform: translateY(-2px);
      color: white;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>

  <!-- Background Video -->
  <video autoplay muted loop class="video-bg">
    <source src="Video/background.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Blur Overlay -->
  <div class="overlay"></div>

  <!-- Content -->
  <div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card">
      <h1>Select Login Type</h1>
      
      <!-- Student Button -->
      <a href="student_login_register.php" class="btn btn-custom w-100">🎓 Student</a>

      <!-- Company Button -->
      <a href="company_login_register.php" class="btn btn-custom w-100">🏢 Company</a>
    </div>
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
