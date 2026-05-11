<?php require 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Campus Portal - Company Login</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --main-blue: #007bff;
      --bg-light: #f0f2f5;
      --white: #fff;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 500px;
      margin: 60px auto;
      background: var(--white);
      padding: 30px;
      border-radius: 12px;
      box-shadow: var(--shadow);
      transition: all 0.3s ease;
    }

    h1 {
      text-align: center;
      color: var(--main-blue);
      margin-bottom: 20px;
    }

    .tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .tabs button {
      flex: 1;
      padding: 12px;
      border: none;
      background: #e9ecef;
      color: #333;
      cursor: pointer;
      transition: background 0.3s;
      font-weight: bold;
    }

    .tabs button.active {
      background-color: var(--main-blue);
      color: white;
    }

    .form {
      display: none;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.4s ease;
    }

    .form.active {
      display: block;
      opacity: 1;
      transform: translateY(0);
    }

    form {
      display: flex;
      flex-direction: column;
    }

    input {
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      transition: 0.3s;
    }

    input:focus {
      border-color: var(--main-blue);
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
    }

    button[type="submit"] {
      padding: 12px;
      background-color: var(--main-blue);
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    button[type="submit"]:hover {
      background-color: #0056b3;
    }

    .error {
      color: red;
      font-size: 0.9rem;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Campus Portal - Company</h1>

  <div class="tabs">
    <button id="loginTab" class="active">Login</button>
    <button id="registerTab">Register</button>
  </div>

  <!-- Login Form -->
  <div id="loginForm" class="form active">
    <h2 style="text-align:center;">Login</h2>
    <form action="company_login.php" method="POST">
      <input type="email" name="email" placeholder="Company Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>

  <!-- Register Form -->
  <div id="registerForm" class="form">
    <h2 style="text-align:center;">Register</h2>
    <form action="company_register.php" method="POST" enctype="multipart/form-data" onsubmit="return validateRegisterForm()">
  <input type="text" name="company_name" placeholder="Company Name" required>
  <input type="email" name="email" placeholder="Company Email" required>
  <input type="text" name="contact_person" placeholder="Contact Person Name" required>
  <input type="text" name="industry" placeholder="Industry Type" required>
  <input type="file" name="profile_pic" accept="image/*" required>
  <input type="password" name="password" id="regPassword" placeholder="Password" required>
  <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm Password" required>
  <div class="error" id="passwordError"></div>
  <button type="submit">Register Company</button>
</form>

  </div>
</div>

<script>
  const loginTab = document.getElementById("loginTab");
  const registerTab = document.getElementById("registerTab");
  const loginForm = document.getElementById("loginForm");
  const registerForm = document.getElementById("registerForm");

  loginTab.addEventListener("click", () => {
    loginTab.classList.add("active");
    registerTab.classList.remove("active");
    loginForm.classList.add("active");
    registerForm.classList.remove("active");
  });

  registerTab.addEventListener("click", () => {
    registerTab.classList.add("active");
    loginTab.classList.remove("active");
    registerForm.classList.add("active");
    loginForm.classList.remove("active");
  });

  function validateRegisterForm() {
    const pass = document.getElementById("regPassword").value;
    const confirm = document.getElementById("confirmPassword").value;
    const errorBox = document.getElementById("passwordError");

    if (pass !== confirm) {
      errorBox.textContent = "Passwords do not match.";
      return false;
    }

    if (pass.length < 6) {
      errorBox.textContent = "Password must be at least 6 characters.";
      return false;
    }

    return true;
  }
</script>

</body>
</html>
