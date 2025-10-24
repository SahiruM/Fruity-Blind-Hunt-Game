document.addEventListener("DOMContentLoaded", () => {
      const appleGrid = document.getElementById("apple-grid");
      const messageBox = document.getElementById("message-box");
      const roundLabel = document.getElementById("round");

      let currentRound = 1;
      let activeAppleIndex = null;
      let guessedApples = [];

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
    });

