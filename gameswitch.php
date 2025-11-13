<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Your Game</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&family=Poppins:wght@300;400;500&family=Montserrat:wght@300;400;500&family=Lora:wght@400;700&family=Raleway:wght@300;400;500&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/gameswitch.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="main-container">
        <div class="achievements-sidebar">
  <a href="game1.php" class="how-to-play-btn">
    <div class="how-to-play-content">
       <div class="game-title">
      <span style="font-size: 4rem;">Fruity</span>
      <span style="font-size: 4rem;">Blind</span>
      <span style="font-size: 4rem;"><br>Hunt</span>
    </div>
      <p>Tap a fruit to guess its number (1–9). You have <strong>3 attempts</strong> per fruit. Use power-ups wisely: <strong>Reveal</strong> shows the answer, <strong>Double</strong> gives 2 tries, <strong>Freeze</strong> adds time. Solve the Banana Quiz to continue after 3 wrong guesses!</p>
    </div>
  </a>
</div>



          <div class="game-box">
                 <a href="fruity-memory-flip.php" class="how-to-play-btn">
    <div class="how-to-play-content">
       <div class="game-title2">
      <span style="font-size: 4rem;">Fruity</span>
      <span style="font-size: 4rem;">Memory</span>
      <span style="font-size: 4rem;"><br>Hunt</span>
    </div>
      <p>Tap a fruit to guess its number (1–9). You have <strong>3 attempts</strong> per fruit. Use power-ups wisely: <strong>Reveal</strong> shows the answer, <strong>Double</strong> gives 2 tries, <strong>Freeze</strong> adds time. Solve the Banana Quiz to continue after 3 wrong guesses!</p>
    </div>
  </a>
</div>
      </div>


<script>
     // Generate particles
      const particleCount = 300;
      function createParticles() {
        // Clear existing particles to ensure fresh start on refresh
        document.querySelectorAll('.particle').forEach(p => p.remove());
        for (let i = 0; i < particleCount; i++) {
          const p = document.createElement('div');
          p.className = 'particle';
          p.style.left = `${Math.random() * 100}vw`; // Random horizontal position
          p.style.width = `${5 + Math.random() * 4}px`; // Random size 3-6px
          p.style.height = p.style.width;
          p.style.background = `rgba(255, 107, 107, ${1 + Math.random() * 3})`; // Random opacity 0.3-0.7
          p.style.animationDuration = `${10 + Math.random() * 15}s`; // Random duration 10-25s
          p.style.animationDelay = `${Math.random() * 5}s`; // Random delay 0-5s
          document.body.appendChild(p);
        }
      }

      // Call createParticles on load
      createParticles();


</script>
</body>
</html>