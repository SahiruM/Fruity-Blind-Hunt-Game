// Generate particles
const particleCount = 100;
function createParticles() {
  // Clear existing particles to ensure fresh start on refresh
  document.querySelectorAll('.particle').forEach(p => p.remove());
  for (let i = 0; i < particleCount; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.left = `${Math.random() * 100}vw`; // Random horizontal position
    p.style.width = `${3 + Math.random() * 3}px`; // Random size 3-6px
    p.style.height = p.style.width;
    p.style.background = `rgba(255, 107, 107, ${1 + Math.random() * 3})`; // Random opacity 0.3-0.7
    p.style.animationDuration = `${10 + Math.random() * 15}s`; // Random duration 10-25s
    p.style.animationDelay = `${Math.random() * 5}s`; // Random delay 0-5s
    document.body.appendChild(p);
  }
}

// Call createParticles on load
createParticles();

const appleCount = 70;
const apples = [];

for (let i = 0; i < appleCount; i++) {
  const apple = document.createElement('div');
  apple.classList.add('apple');

  // Initial positions
  if (Math.random() < 0.7) {
    apple.baseX = Math.random() * window.innerWidth;
    apple.baseY = Math.random() * window.innerHeight * 0.5;
  } else {
    apple.baseX = window.innerWidth + Math.random() * 200;
    apple.baseY = Math.random() * window.innerHeight * 0.8;
  }
  apple.x = apple.baseX;
  apple.y = apple.baseY;

  // Floating motion
  apple.speed = 0.5 + Math.random() * 0.3;
  apple.floatRadius = 10 + Math.random() * 20;
  apple.floatSpeed = 0.02 + Math.random() * 0.01;
  apple.floatAngle = Math.random() * Math.PI * 2;

  // Size
  const size = 100 + Math.random() * 50;
  apple.style.width = size + 'px';
  apple.style.height = size + 'px';

  document.body.appendChild(apple);
  apples.push(apple);
}

// Floating animation
function animate() {
  for (let apple of apples) {
    apple.x -= apple.speed * (0.8 + Math.random() * 0.4);
    apple.y += apple.speed;

    apple.floatAngle += apple.floatSpeed;
    const offsetX = Math.sin(apple.floatAngle) * apple.floatRadius;
    const offsetY = Math.cos(apple.floatAngle) * (apple.floatRadius / 2);

    apple.style.left = (apple.x + offsetX) + 'px';
    apple.style.top = (apple.y + offsetY) + 'px';

    // Reset position if out of screen
    if (apple.x + parseFloat(apple.style.width) < 0 || apple.y > window.innerHeight) {
      if (Math.random() < 0.7) {
        apple.baseX = Math.random() * window.innerWidth;
        apple.baseY = -100;
      } else {
        apple.baseX = window.innerWidth + Math.random() * 200;
        apple.baseY = Math.random() * window.innerHeight * 0.8;
      }
      apple.x = apple.baseX;
      apple.y = apple.baseY;
    }
  }
  requestAnimationFrame(animate);
}
animate();


// SOUNDS
document.addEventListener("DOMContentLoaded", () => {
    const bgMusic = document.getElementById('bg-music');
    bgMusic.volume = 0.3;
    bgMusic.play().catch(() => {
        document.body.addEventListener('click', () => bgMusic.play(), { once: true });
    });

    const musicToggle = document.getElementById('music-toggle');
    const musicIcon = document.getElementById('music-icon');
    let musicPlaying = true;

    musicToggle.addEventListener('click', () => {
        if (musicPlaying) {
            bgMusic.pause();
            musicIcon.src = 'css/assets/mute.png';
        } else {
            bgMusic.play();
            musicIcon.src = 'css/assets/unmute.png';
        }
        musicPlaying = !musicPlaying;
    });
});

document.addEventListener("DOMContentLoaded", () => {

  const playButton = document.querySelector('.play-button');
  

  const hoverSound = new Audio('assets/hover-sound.wav');
  const clickSound = new Audio('assets/play-button-hover.wav');
  

  hoverSound.volume = 0.5;
  clickSound.volume = 0.7;


  playButton.addEventListener('mouseenter', () => {
    hoverSound.currentTime = 0; 
    hoverSound.play().catch(() => {}); 
  });


  playButton.addEventListener('click', (e) => {
    e.preventDefault(); 
    clickSound.currentTime = 0;
    clickSound.play().catch(() => {}).then(() => {

      setTimeout(() => {
        window.location.href = playButton.href;
      }, 200); 
    });
  });
});






