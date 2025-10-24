const particleCount = 100;
for (let i = 0; i < particleCount; i++) {
  const p = document.createElement('div');
  p.className = 'particle';
  p.style.left = `${Math.random() * 100}vw`;
  p.style.animationDuration = `${15 + Math.random() * 10}s`;
  p.style.animationDelay = `${Math.random() * 15}s`;
  document.body.appendChild(p);
}
