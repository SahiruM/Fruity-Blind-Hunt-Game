const particleCount = 200;
for (let i = 0; i < particleCount; i++) {
  const p = document.createElement('div');
  p.className = 'particle';
  p.style.left = `${Math.random() * 100}vw`;
  p.style.animationDuration = `${15 + Math.random() * 10}s`;
  p.style.animationDelay = `${Math.random() * 15}s`;
  document.body.appendChild(p);
}

const appleCount = 70;
const apples = [];

for (let i = 0; i < appleCount; i++) {
  const apple = document.createElement('div');
  apple.classList.add('apple');
  if (Math.random() < 0.7) {
    apple.baseX = Math.random() * window.innerWidth;
    apple.baseY = Math.random() * window.innerHeight * 0.5;
  } else {
    apple.baseX = window.innerWidth + Math.random() * 200;
    apple.baseY = Math.random() * window.innerHeight * 0.8;
  }
  apple.x = apple.baseX;
  apple.y = apple.baseY;
  apple.speed = 1 + Math.random() * 0.1;
  apple.floatRadius = 10 + Math.random() * 20;
  apple.floatSpeed = 0.02 + Math.random() * 0.0;
  apple.floatAngle = Math.random() * Math.PI * 2;
  const size = 100 + Math.random() * 50;
  apple.style.width = size + 'px';
  apple.style.height = size + 'px';
  document.body.appendChild(apple);
  apples.push(apple);
}

function animate() {
  for (let apple of apples) {
    apple.x -= apple.speed * (0.8 + Math.random() * 0.4);
    apple.y += apple.speed;
    apple.floatAngle += apple.floatSpeed;
    const offsetX = Math.sin(apple.floatAngle) * apple.floatRadius;
    const offsetY = Math.cos(apple.floatAngle) * (apple.floatRadius / 2);
    apple.style.left = (apple.x + offsetX) + 'px';
    apple.style.top = (apple.y + offsetY) + 'px';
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
