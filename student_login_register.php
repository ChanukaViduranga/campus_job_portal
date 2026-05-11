<?php require 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Campus Portal - Student Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #a1c4fd 0%, #c2e9fb 100%);
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      transition: background 0.4s ease;
    }

    body.dark {
      background: linear-gradient(120deg, #232526, #414345);
      color: #f1f1f1;
    }

    .container {
      width: 100%;
      max-width: 480px;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(15px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
      animation: fadeIn 0.6s ease-in-out;
    }

    body.dark .container {
      background: rgba(34, 34, 34, 0.85);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .tabs button {
      width: 50%;
      font-weight: 500;
      transition: all 0.3s;
      border-radius: 10px;
    }

    .tabs button.active {
      background: linear-gradient(to right, #4facfe, #00f2fe);
      color: white;
      font-weight: bold;
      border: none;
      transform: scale(1.05);
    }

    .form {
      display: none;
      animation: fadeUp 0.4s ease;
    }

    .form.active {
      display: block;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-control {
      border-radius: 12px;
      transition: box-shadow 0.3s;
    }

    .form-control:focus {
      box-shadow: 0 0 6px rgba(79, 172, 254, 0.4);
      border-color: #4facfe;
    }

    .btn-primary, .btn-success {
      border-radius: 30px;
      font-weight: 600;
      transition: all 0.3s;
    }

    .btn-primary:hover, .btn-success:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .error {
      color: #e74c3c;
      font-size: 0.9rem;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #999;
    }

    .input-group {
      position: relative;
    }

    /* Dark mode toggle */
    .dark-toggle {
      position: absolute;
      top: 20px;
      right: 20px;
      cursor: pointer;
      font-size: 1.3rem;
      color: #333;
      transition: transform 0.3s;
    }
    .dark-toggle:hover {
      transform: rotate(20deg);
    }

    /* Toast notification */
    .toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 2000;
    }
  </style>
</head>
<body>

<!-- Dark mode button -->
<div class="dark-toggle" onclick="toggleDarkMode()">
  <i class="fas fa-moon"></i>
</div>

<div class="container" data-aos="zoom-in">
  <h3 class="text-center text-primary mb-4"><i class="fas fa-user-graduate me-2"></i>Student Portal</h3>

  <div class="d-flex tabs mb-4">
    <button id="loginTab" class="btn btn-outline-primary active">Login</button>
    <button id="registerTab" class="btn btn-outline-secondary">Register</button>
  </div>

  <!-- Login Form -->
  <div id="loginForm" class="form active">
    <form action="student_login.php" method="POST" data-aos="fade-up">
      <input type="email" class="form-control mb-3" name="email" placeholder="Email Address" required>
      <div class="input-group mb-3">
        <input type="password" class="form-control" name="password" id="loginPassword" placeholder="Password" required>
        <span class="password-toggle" onclick="toggleVisibility('loginPassword', this)">
          <i class="fa fa-eye"></i>
        </span>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>

  <!-- Register Form -->
  <div id="registerForm" class="form">
    <form action="student_register.php" method="POST" enctype="multipart/form-data" onsubmit="return validateStudentForm()" data-aos="fade-up">
      <input type="text" class="form-control mb-3" name="name" placeholder="Full Name" required>
      <input type="email" class="form-control mb-3" name="email" placeholder="Email Address" required>
      <input type="text" class="form-control mb-3" name="course" placeholder="Course / Degree" required>
      <input type="file" class="form-control mb-3" name="profile_pic" accept="image/*" required>
      <div class="input-group mb-3">
        <input type="password" class="form-control" name="password" id="stuPassword" placeholder="Password" required>
        <span class="password-toggle" onclick="toggleVisibility('stuPassword', this)">
          <i class="fa fa-eye"></i>
        </span>
      </div>
      <div class="input-group mb-2">
        <input type="password" class="form-control" id="stuConfirmPassword" name="confirm_password" placeholder="Confirm Password" required>
        <span class="password-toggle" onclick="toggleVisibility('stuConfirmPassword', this)">
          <i class="fa fa-eye"></i>
        </span>
      </div>
      <div class="error" id="stuPasswordError"></div>
      <button type="submit" class="btn btn-success w-100">Register</button>
    </form>
  </div>
</div>

<!-- Toast notification container -->
<div class="toast-container">
  <div id="liveToast" class="toast align-items-center text-bg-success border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body">
        🎉 Action successful!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();

  const loginTab = document.getElementById("loginTab");
  const registerTab = document.getElementById("registerTab");
  const loginForm = document.getElementById("loginForm");
  const registerForm = document.getElementById("registerForm");

  loginTab.onclick = () => {
    loginForm.classList.add("active");
    registerForm.classList.remove("active");
    loginTab.classList.add("active");
    registerTab.classList.remove("active");
  };

  registerTab.onclick = () => {
    registerForm.classList.add("active");
    loginForm.classList.remove("active");
    registerTab.classList.add("active");
    loginTab.classList.remove("active");
  };

  function validateStudentForm() {
    const pass = document.getElementById("stuPassword").value;
    const confirm = document.getElementById("stuConfirmPassword").value;
    const error = document.getElementById("stuPasswordError");

    if (pass !== confirm) {
      error.textContent = "❌ Passwords do not match.";
      return false;
    }

    if (pass.length < 6) {
      error.textContent = "⚠️ Password must be at least 6 characters.";
      return false;
    }

    error.textContent = "";
    showToast("✅ Registration successful!");
    return true;
  }

  function toggleVisibility(id, icon) {
    const input = document.getElementById(id);
    const type = input.getAttribute("type") === "password" ? "text" : "password";
    input.setAttribute("type", type);
    icon.querySelector('i').classList.toggle("fa-eye");
    icon.querySelector('i').classList.toggle("fa-eye-slash");
  }

  // Dark mode toggle
  function toggleDarkMode() {
    document.body.classList.toggle("dark");
    const icon = document.querySelector(".dark-toggle i");
    icon.classList.toggle("fa-moon");
    icon.classList.toggle("fa-sun");
  }

  // Toast notification
  function showToast(msg) {
    const toastEl = document.getElementById("liveToast");
    toastEl.querySelector(".toast-body").innerText = msg;
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
  }
</script>
</body>
</html>
