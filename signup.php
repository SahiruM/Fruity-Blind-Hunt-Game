<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Fruity Blind Hunt</title>
  <link rel="stylesheet" href="css/auth.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
      <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&family=Poppins:wght@300;400;500&family=Montserrat:wght@300;400;500&family=Lora:wght@400;700&family=Raleway:wght@300;400;500&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">

</head>
<body>
  <button class="home-button" onclick="window.location.href='index.php'">Home</button>

  <div class="login-box">
    <div class="title">SIGN UP</div>

    <form id="signupForm" method="POST" action="signupHandle.php">
      <div class="input-group">
        <input type="text" name="username" required>
        <label>USERNAME</label>
      </div>

      <div class="input-group">
        <input type="email" name="email" required>
        <label>EMAIL</label>
      </div>

      <div class="input-group">
        <input type="password" name="password" id="password" required>
        <label>PASSWORD</label>
        <img src="css/assets/eye-closed.png" alt="Show Password" class="eye-icon" id="toggleEye" onclick="togglePassword()">
      </div>

      <div class="input-group">
        <input type="password" name="confirm_password" id="confirm_password" required>
        <label>CONFIRM PASSWORD</label>
      </div>

      <button type="submit">REGISTER</button>
    </form>

    <div class="signup" onclick="window.location.href='login.php'">
      Already have an account? <span style="color:#fff;">Login</span>
    </div>
  </div>

<script>
function togglePassword() {
  const passField = document.getElementById('password');
  const eye = document.getElementById('toggleEye');
  const isHidden = passField.type === 'password';
  passField.type = isHidden ? 'text' : 'password';
  eye.src = isHidden ? 'css/assets/eye-open.png' : 'css/assets/eye-closed.png';
}

document.getElementById('signupForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  const response = await fetch('signupHandle.php', { method: 'POST', body: formData });
  const text = await response.text();

  if (text.trim() === 'done') {
    // Confetti and SweetAlert
    const end = Date.now() + 2 * 1000;
    (function frame() {
      confetti({ particleCount: 5, angle: 60, spread: 55, origin: { x: 0 } });
      confetti({ particleCount: 5, angle: 120, spread: 55, origin: { x: 1 } });
      if (Date.now() < end) requestAnimationFrame(frame);
    })();

Swal.fire({
  icon: 'success',
  title: 'Almost there!',
  text: 'Check your email for the verification code.',
  confirmButtonText: 'Verify Now',
  customClass: {
    popup: 'custom-popup',
    title: 'custom-title',
    content: 'custom-text',
    confirmButton: 'custom-button'
  }
}).then(() => window.location.href = 'verify.php');

  } else {
    Swal.fire({ icon: 'error', title: 'Oops...', text: text || 'Something went wrong.' });
  }
});


// particals


    const particleCount = 300;
    function createParticles() {
      // Remove old particles on refresh
      document.querySelectorAll('.particle').forEach(p => p.remove());

      for (let i = 0; i < particleCount; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.left = `${Math.random() * 100}vw`;
        p.style.width = p.style.height = `${5 + Math.random() * 4}px`;
        p.style.background = `rgba(255, 107, 107, ${0.3 + Math.random() * 0.4})`;
        p.style.animationDuration = `${10 + Math.random() * 15}s`;
        p.style.animationDelay = `${Math.random() * 5}s`;
        document.body.appendChild(p);
      }
    }
    createParticles();
</script>
</body>
</html>
