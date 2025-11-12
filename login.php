<?php
session_start();
require 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Your Game</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&family=Poppins:wght@300;400;500&family=Montserrat:wght@300;400;500&family=Lora:wght@400;700&family=Raleway:wght@300;400;500&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="auth.css">
</head>
<body>
  <div id="page-loader">
    <div class="loading-bar"></div>
  </div>

  <button class="home-button" onclick="window.location.href='index.php'">
    <span>Home</span>
  </button>

  <!-- LOGIN BOX -->
  <div class="login-box">
    <div class="title">LOGIN</div>

    <?php if (!empty($error)): ?>
      <p style="color:#ff5555;margin-bottom:15px;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form id="loginForm" method="POST">
      <div class="input-group">
        <input type="text" name="username" id="username" required>
        <label for="username">USERNAME</label>
      </div>

      <div class="input-group">
        <input type="password" name="password" id="password" required>
        <label for="password">PASSWORD</label>
        <img src="assets/eye-closed.png" alt="Show Password" class="eye-icon" id="toggleEye" onclick="togglePassword()">
      </div>

      <button type="submit">ENTER</button>
    </form>

    <div class="social-buttons">
      <!-- OAuth placeholders -->
    </div>

    <div class="signup" onclick="window.location.href='signup.php'">
      Don’t have an account? <span style="color:#ffffff;">Sign Up</span>
    </div>
  </div>

  <script>
    // Hide loader when page fully loads
    window.addEventListener('load', () => {
      document.getElementById('page-loader').style.display = 'none';
    });

    // Generate floating particles
    const particleCount = 300;
    function createParticles() {
      // Remove old particles on refresh
      document.querySelectorAll('.particle').forEach(p => p.remove());

      for (let i = 0; i < particleCount; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.left = `${Math.random() * 100}vw`;
        p.style.width = p.style.height = `${5 + Math.random() * 4}px`;
        // Fixed opacity (was 1-4 → invalid, now 0.3-0.8)
        p.style.background = `rgba(255, 107, 107, ${0.3 + Math.random() * 0.5})`;
        p.style.animationDuration = `${10 + Math.random() * 15}s`;
        p.style.animationDelay = `${Math.random() * 5}s`;
        document.body.appendChild(p);
      }
    }
    createParticles();

    // Toggle password visibility
    function togglePassword() {
      const passField = document.getElementById('password');
      const toggleEye = document.getElementById('toggleEye');
      const isPassword = passField.type === 'password';
      passField.type = isPassword ? 'text' : 'password';
      toggleEye.src = isPassword ? 'assets/eye-open.png' : 'assets/eye-closed.png';
      toggleEye.classList.add('flash');
      setTimeout(() => toggleEye.classList.remove('flash'), 400);
    }

    // Form submit handler
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const formData = new FormData(e.target);

      try {
        const response = await fetch('loginhandle.php', {
          method: 'POST',
          body: formData
        });

        const text = await response.text();   // ← only once!

        if (text.trim() === 'done') {
          // ---------- SUCCESS ----------
          // Confetti burst
          const end = Date.now() + 2 * 1000;
          (function frame() {
            confetti({
              particleCount: 8,
              angle: 60,
              spread: 55,
              origin: { x: 0 }
            });
            confetti({
              particleCount: 8,
              angle: 120,
              spread: 55,
              origin: { x: 1 }
            });
            if (Date.now() < end) requestAnimationFrame(frame);
          }());

          Swal.fire({
            icon: 'success',
            title: 'Welcome back!',
            text: 'You are now logged in.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,   // we create custom buttons
            customClass: {
              popup: 'animated zoomIn'
            },
            didOpen: () => {
              const actions = Swal.getActions();

              // Home button
              const homeBtn = document.createElement('button');
              homeBtn.type = 'button';
              homeBtn.className = 'swal2-confirm swal2-styled';
              homeBtn.innerHTML = 'Home';
              homeBtn.style.marginRight = '15px';
              homeBtn.onclick = () => window.location.href = 'index.php';

              // Play button
              const playBtn = document.createElement('button');
              playBtn.type = 'button';
              playBtn.className = 'swal2-confirm swal2-styled';
              playBtn.innerHTML = 'Play';
              playBtn.style.backgroundColor = '#ff6b6b';
              playBtn.onclick = () => window.location.href = 'xx.php';

              actions.appendChild(homeBtn);
              actions.appendChild(playBtn);
            }
          });

        } else {
          // ---------- ERROR ----------
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: text.trim() || 'Invalid username or password.'
          });
        }
      } catch (err) {
        Swal.fire({
          icon: 'error',
          title: 'Network error',
          text: err.message
        });
      }
    });
  </script>
</body>
</html>