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
/* --------------------------------------------------------------
   Web Audio API – wood-knock (no external file needed)
   -------------------------------------------------------------- */
let audioCtx = null;
let contextUnlocked = false;

function unlockAudioContext() {
  if (contextUnlocked) return;
  audioCtx = new (window.AudioContext || window.webkitAudioContext)();
  // tiny silent buffer to force the context to start
  const silent = audioCtx.createBuffer(1, 1, 22050);
  const src = audioCtx.createBufferSource();
  src.buffer = silent;
  src.connect(audioCtx.destination);
  src.start(0);
  contextUnlocked = true;
}

function playKnock() {
  if (!audioCtx) unlockAudioContext();

  const now = audioCtx.currentTime;

  // 1. White-noise source
  const bufferSize = 4096;
  const noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
  const data = noiseBuffer.getChannelData(0);
  for (let i = 0; i < bufferSize; i++) data[i] = Math.random() * 2 - 1;

  const noise = audioCtx.createBufferSource();
  noise.buffer = noiseBuffer;

  // 2. Band-pass filter → “wooden” tone
  const filter = audioCtx.createBiquadFilter();
  filter.type = 'bandpass';
  filter.frequency.setValueAtTime(600, now);
  filter.Q.setValueAtTime(0.8, now);

  // 3. Gain envelope
  const gain = audioCtx.createGain();
  gain.gain.setValueAtTime(0, now);
  gain.gain.linearRampToValueAtTime(1, now + 0.005);
  gain.gain.exponentialRampToValueAtTime(0.001, now + 0.12);

  noise.connect(filter);
  filter.connect(gain);
  gain.connect(audioCtx.destination);

  noise.start(now);
  noise.stop(now + 0.12);
}

/* ------------------- Hook the button (HOVER) ------------------- */
document.addEventListener('DOMContentLoaded', () => {
  const playBtn = document.querySelector('.play-button');
  if (!playBtn) {
    console.error('Play button not found – check the selector.');
    return;
  }

  // Play knock on **mouse enter** (hover)
  playBtn.addEventListener('mouseenter', () => {
    unlockAudioContext();   // first hover unlocks the context
    playKnock();
  });

  // Optional: play again on **touch start** for mobile
  playBtn.addEventListener('touchstart', (e) => {
    e.preventDefault();     // prevent click navigation on mobile
    unlockAudioContext();
    playKnock();
  });

  // Keep original navigation on click
  playBtn.addEventListener('click', (e) => {
    // navigation is handled by the <a> tag, nothing else needed
  });
});