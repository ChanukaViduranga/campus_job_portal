<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Experience</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #eaf4ff, #ffffff);
      color: #333;
    }

    .section {
      padding: 80px 20px;
      text-align: center;
    }

    .section h2 {
      font-size: 2.5rem;
      font-weight: 600;
      margin-bottom: 20px;
      background: linear-gradient(90deg, #004aad, #00bcd4);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .section p.lead {
      max-width: 700px;
      margin: auto;
      font-size: 1.1rem;
      line-height: 1.7;
    }

    .img-container {
      max-width: 750px;
      margin: 40px auto 0;
      overflow: hidden;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      transition: transform 0.4s ease;
    }

    .img-container img {
      transition: transform 0.5s ease;
    }

    .img-container:hover img {
      transform: scale(1.05);
    }

    .feature-row {
      margin-top: 80px;
    }

    .feature-card {
      border: none;
      border-radius: 16px;
      padding: 30px 20px;
      background: white;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
    }

    .feature-icon {
      font-size: 2rem;
      color: #004aad;
      margin-bottom: 12px;
    }

    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease-out;
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    body.dark-mode {
  background: linear-gradient(to bottom right, #0f172a, #1e293b);
  color: #f1f5f9;
}

.dark-mode .section h2 {
  background: linear-gradient(90deg, #22d3ee, #facc15);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.dark-mode .lead {
  color: #cbd5e1;
}

.dark-mode .feature-card {
  background: #1e293b;
  color: #e2e8f0;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3);
}

.dark-mode .feature-icon {
  color: #22d3ee;
}

.dark-mode .img-container {
  box-shadow: 0 12px 32px rgba(255, 255, 255, 0.05);
}

  </style>
</head>
<body>

  <div class="section">
    <h2>🤝 Student Friendly Portal</h2>
    <div class="form-check form-switch d-flex justify-content-center align-items-center gap-2 mt-3">
  <input class="form-check-input" type="checkbox" role="switch" id="darkModeToggle">
  <label class="form-check-label" for="darkModeToggle">Dark Mode</label>
</div>

    <p class="lead mt-3 mb-4">The entire Campus Portal is built with mobile responsiveness and simplicity in mind. Whether on a phone, tablet, or desktop, you get smooth navigation and clean design.</p>

    <div class="img-container">
      <img src="assets/student_ui_preview.png" alt="Student UI Preview" class="img-fluid">
    </div>

    <!-- New Feature Cards Section -->
    <div class="container feature-row">
      <div class="row g-4">
        <div class="col-md-4 reveal">
          <div class="feature-card">
            <div class="feature-icon">📱</div>
            <h5>Responsive Design</h5>
            <p>Optimized for mobile, tablet, and desktop screens with intuitive navigation.</p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h5>Fast Performance</h5>
            <p>Loads instantly with smooth transitions and minimal load times.</p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="feature-card">
            <div class="feature-icon">🎨</div>
            <h5>Clean UI</h5>
            <p>Simple and elegant UI design helps students focus on what matters.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scroll Reveal Script -->
  <script>
    const revealElements = document.querySelectorAll('.reveal');

    const scrollReveal = () => {
      const triggerBottom = window.innerHeight * 0.9;
      revealElements.forEach(el => {
        const boxTop = el.getBoundingClientRect().top;
        if (boxTop < triggerBottom) {
          el.classList.add('active');
        } else {
          el.classList.remove('active');
        }
      });
    };

    window.addEventListener('scroll', scrollReveal);
    window.addEventListener('load', scrollReveal);

    const toggle = document.getElementById('darkModeToggle');

  // Apply theme on load
  window.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('theme') === 'dark') {
      document.body.classList.add('dark-mode');
      toggle.checked = true;
    }
  });

  // Toggle switch logic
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
