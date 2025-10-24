document.addEventListener("DOMContentLoaded", () => {
      const appleGrid = document.getElementById("apple-grid");
      const messageBox = document.getElementById("message-box");
      const roundLabel = document.getElementById("round");

      let currentRound = 1;
      let activeAppleIndex = null;
      let guessedApples = [];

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
          p.style.background = `rgba(255, 107, 107, ${0.3 + Math.random() * 0.4})`; // Random opacity 0.3-0.7
          p.style.animationDuration = `${10 + Math.random() * 15}s`; // Random duration 10-25s
          p.style.animationDelay = `${Math.random() * 5}s`; // Random delay 0-5s
          document.body.appendChild(p);
        }
      }

      // Call createParticles on load
      createParticles();

      function generateGrid(round) {
        appleGrid.innerHTML = "";
        guessedApples = [];
        messageBox.textContent = "";
        activeAppleIndex = null;

        const gridSize = round + 1;
        const totalApples = gridSize * gridSize;

        appleGrid.style.gridTemplateColumns = `repeat(${gridSize}, 1fr)`;
        appleGrid.style.gridTemplateRows = `repeat(${gridSize}, 1fr)`;

        for (let i = 0; i < totalApples; i++) {
          const slot = document.createElement("div");
          slot.classList.add("apple-slot");

          const apple = document.createElement("div");
          apple.classList.add("apple");
          apple.dataset.index = i;

          apple.addEventListener("click", () => {
            if (guessedApples.includes(i)) return;
            activeAppleIndex = i;
            messageBox.textContent = `You selected apple #${i + 1}.`;
          });

          slot.appendChild(apple);
          appleGrid.appendChild(slot);
        }
      }

      roundLabel.textContent = currentRound;
      generateGrid(currentRound);
      document.getElementById("version").textContent = "v1.0";

      // Ensure particles restart on page refresh
      window.addEventListener('load', createParticles);
    });