document.addEventListener("DOMContentLoaded", () => {
  // === ELEMENTS ===
  const fruitGrid = document.getElementById("fruit-grid");
  const guessArea = document.getElementById("guess-area");
  const guessInput = document.getElementById("guess-input");
  const submitGuess = document.getElementById("submit-guess");
  const messageBox = document.getElementById("message-box");
  const roundLabel = document.getElementById("round");
  const scoreLabel = document.getElementById("score");
  const timerLabel = document.getElementById("timer");
  const comboLabel = document.getElementById("combo");
  const accuracyLabel = document.getElementById("accuracy");
  const gameBox = document.querySelector(".game-box");

  const quizArea = document.getElementById("quiz-area");
  const quizQuestion = document.getElementById("quiz-question");
  const quizAnswer = document.getElementById("quiz-answer");
  const submitQuiz = document.getElementById("submit-quiz");

  const powerReveal = document.getElementById("power-reveal");
  const powerDouble = document.getElementById("power-double");
  const powerFreeze = document.getElementById("power-freeze");

  const achievementsList = document.getElementById("achievements-list");
  const leaderboardList = document.getElementById("leaderboard-list");

  const shareRoomBtn = document.getElementById("share-room");
  const soundToggleBtn = document.getElementById("sound-toggle");
  const darkModeToggleBtn = document.getElementById("dark-mode-toggle");

  // === GAME STATE ===
  let currentRound = 1;
  let fruitNumbers = [];
  let attemptsLeft = 3;
  let activeFruitIndex = null;
  let guessedFruits = [];
  let score = 0;
  let combo = 0;
  let totalGuesses = 0;
  let correctGuesses = 0;
  let timeLeft = 60;
  let timerId = null;
  let isDoubleGuess = false;
  let soundEnabled = true;
  let currentQuiz = null;
  let roomId = new URLSearchParams(location.search).get("room") || Math.random().toString(36).substring(2, 8);

  // === POWERUPS: start with 1 of each, persist all rounds ===
  let powerUps = JSON.parse(localStorage.getItem("fruit_powerups") || JSON.stringify({ reveal: 1, double: 1, freeze: 1 }));

  // === AUDIO ===
const sounds = {
    click: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-select-click-1109.mp3"),
    correct: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-correct-answer-tone-2870.mp3"),
    wrong: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-wrong-answer-fail-notification-946.mp3"),
    quiz: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-game-show-intro-331.mp3"),
    win: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-winning-chimes-2015.mp3")
};
Object.values(sounds).forEach(s => {
    s.volume = 0.5;
    s.preload = 'auto';
});

function play(sound) {
    if (soundEnabled && sounds[sound]) {
        sounds[sound].currentTime = 0;
        sounds[sound].play().catch(e => console.log("Audio play failed:", e));
    }
}
  // === BANANA QUIZ ===
  async function getBananaQuiz() {
    try {
      const res = await fetch('https://www.sanfoh.com/uob/banana/api/random');
      const data = await res.json();
      currentQuiz = data;
      return data;
    } catch (e) {
      console.error("Quiz fetch failed:", e);
      return null;
    }
  }

  // === GENERATE GRID ===
  function generateGrid(round) {
    fruitGrid.innerHTML = "";
    guessedFruits = [];
    attemptsLeft = 3;
    messageBox.textContent = "";
    guessArea.classList.add("hidden");
    quizArea.classList.add("hidden");
    fruitGrid.classList.remove("hidden");
    activeFruitIndex = null;
    isDoubleGuess = false;

    const size = round + 1;
    const total = size * size;
    fruitGrid.style.gridTemplateColumns = `repeat(${size}, 1fr)`;

    // 🔸 Randomly generate numbers (no seed)
    fruitNumbers = Array.from({ length: total }, () => Math.floor(Math.random() * 3) + 1);

    // Create fruit elements
    for (let i = 0; i < total; i++) {
      const slot = document.createElement("div");
      slot.classList.add("fruit-slot");

      const fruit = document.createElement("div");
      fruit.classList.add("fruit");
      fruit.dataset.index = i;

      fruit.addEventListener("click", () => {
        if (guessedFruits.includes(i)) return;
        play("click");
        activeFruitIndex = i;
        attemptsLeft = isDoubleGuess ? 2 : 3;
        guessArea.classList.remove("hidden");
        messageBox.textContent = `Guess the ${(i + 1)}th fruit!`;
        guessInput.value = "";
        guessInput.focus();
      });

      slot.appendChild(fruit);
      fruitGrid.appendChild(slot);
    }

    timeLeft = 60 + (round * 10);
    startTimer();
    updatePowerups();
    gameBox.classList.remove("time-warning");
  }

  // === TIMER ===
 function startTimer() {
  clearInterval(timerId);
  timerId = setInterval(() => {
    timeLeft--;
    updateTimerDisplay();

    if (timeLeft <= 0) {
      clearInterval(timerId); // stop timer

      // Hide all game areas
      quizArea.classList.add("hidden");
      fruitGrid.classList.add("hidden");
      guessArea.classList.add("hidden");

      // Play wrong sound
      play("wrong");

      // Show final score + game-over message
      Swal.fire({
        icon: 'error',
        title: 'Game Over!',
        html: `
          <p>Time's up! The fruit was <strong>${activeFruitIndex !== null ? fruitNumbers[activeFruitIndex] : "N/A"}</strong>.</p>
          <p>Your final score: <strong>${score}</strong> pts</p>
        `,
        allowOutsideClick: false,
        confirmButtonText: 'Play Again'
      }).then(() => {
        // reset everything for a fresh start
        localStorage.removeItem("fruit_powerups");
        localStorage.removeItem("fruit_achievements");
        localStorage.removeItem("fruit_highscores");
        location.reload();
      });
    }
  }, 1000);
}


  function updateTimerDisplay() {
    timerLabel.textContent = timeLeft + 's';
    const span = timerLabel.parentElement;
    span.classList.toggle('low', timeLeft <= 15);
    gameBox.classList.toggle("time-warning", timeLeft <= 10);
  }

  // === DISPLAY UPDATES ===
  function updateComboDisplay() {
    comboLabel.textContent = combo > 1 ? `${combo}x` : '1x';
  }

  function updateAccuracyDisplay() {
    const acc = totalGuesses > 0 ? Math.round((correctGuesses / totalGuesses) * 100) : 0;
    accuracyLabel.textContent = `${acc}%`;
  }

  function updateScore(points) {
    const multiplier = Math.min(combo, 4);
    const final = points * multiplier;
    score += final;
    scoreLabel.textContent = score;
    updateComboDisplay();
  }

  function updatePowerups() {
    powerReveal.innerHTML = `<span class="icon">🕵️</span>Reveal (${powerUps.reveal})`;
    powerDouble.innerHTML = `<span class="icon">x2</span>Double (${powerUps.double})`;
    powerFreeze.innerHTML = `<span class="icon">❄️</span>Freeze (${powerUps.freeze})`;
    powerReveal.disabled = powerUps.reveal === 0;
    powerDouble.disabled = powerUps.double === 0;
    powerFreeze.disabled = powerUps.freeze === 0;
    localStorage.setItem("fruit_powerups", JSON.stringify(powerUps)); // persist
  }

  // === POWER-UPS ===
  powerReveal.onclick = () => {
    if (powerUps.reveal === 0 || activeFruitIndex === null) return;
    powerUps.reveal--;
    revealFruit(activeFruitIndex);
    updatePowerups();
  };

  powerDouble.onclick = () => {
    if (powerUps.double === 0) return;
    powerUps.double--;
    isDoubleGuess = true;
    updatePowerups();
    messageBox.textContent = "Double Guess Activated!";
  };

  powerFreeze.onclick = () => {
    if (powerUps.freeze === 0) return;
    powerUps.freeze--;
    timeLeft += 15;
    updateTimerDisplay();
    updatePowerups();
    messageBox.textContent = "+15 seconds!";
  };

  function revealFruit(idx) {
    const div = fruitGrid.querySelector(`.fruit[data-index="${idx}"]`);
    div.textContent = fruitNumbers[idx];
    div.classList.add("revealed");
    guessedFruits.push(idx);
    activeFruitIndex = null;
    guessArea.classList.add("hidden");
    checkRoundComplete();
  }

  // === GUESS HANDLING ===
  submitGuess.addEventListener("click", async () => {
    if (activeFruitIndex === null) return;
    play("click");

    const guess = parseInt(guessInput.value);
    const correct = fruitNumbers[activeFruitIndex];
    totalGuesses++;

    if (isNaN(guess) || guess < 1 || guess > 9) {
      messageBox.textContent = "Enter 1–9!";
      return;
    }

    attemptsLeft--;

    if (guess === correct) {
      correctGuesses++;
      combo++;
      play("correct");
      updateScore(10);
      updateAccuracyDisplay();
      unlockAchievement("first_guess");
      if (combo >= 5) unlockAchievement("combo_king");

      revealFruit(activeFruitIndex);
      Swal.fire({
        icon: 'success',
        title: 'Correct!',
        text: `+${10 * Math.min(combo, 4)} pts!`,
        timer: 1000,
        showConfirmButton: false
      });
    } else {
      combo = 0;
      updateComboDisplay();
      play("wrong");
      const hint = guess < correct ? "higher" : "lower";

      if (attemptsLeft > 0) {
        messageBox.textContent = `Wrong! Go ${hint}. ${attemptsLeft} left.`;
      } else {
        messageBox.textContent = "No guesses! Solve Banana Quiz...";
messageBox.style.display = "none";
        fruitGrid.classList.add("hidden");
        guessArea.classList.add("hidden");
        play("quiz");

        const quiz = await getBananaQuiz();
        if (!quiz) {
          setTimeout(() => revealAndContinue(correct), 1000);
          return;
        }

        setTimeout(() => {
          quizQuestion.innerHTML = `<img src="${quiz.question}" alt="Puzzle" style="max-width:100%; border-radius:8px;" />`;
          quizArea.classList.remove("hidden");
        }, 600);
      }
    }
    guessInput.value = "";
    guessInput.focus();
  });


// === QUIZ SUBMISSION ===
  submitQuiz.onclick = () => {
    const ans = parseInt(quizAnswer.value);
    if (ans === currentQuiz.solution) {
      // ---- CORRECT ----
      play("correct");
      updateScore(50);
      timeLeft += 20;                 // +20 s on correct quiz
      updateTimerDisplay();
      unlockAchievement("quiz_master");

      // give a random power-up
      const types = ["reveal", "double", "freeze"];
      const type = types[Math.floor(Math.random() * 3)];
      powerUps[type]++;
      updatePowerups();

      messageBox.textContent = `Quiz Solved! +50 pts, +20s & ${type.toUpperCase()}!`;
      quizArea.classList.add("hidden");

      // give the player one more guess on the fruit
      setTimeout(() => {
        attemptsLeft = 1;
        fruitGrid.classList.remove("hidden");
        guessArea.classList.remove("hidden");
        guessInput.focus();
      }, 600);
    } else {
      // ---- WRONG → GAME OVER ----
      play("wrong");
      clearInterval(timerId);               // stop timer
      quizArea.classList.add("hidden");
      fruitGrid.classList.add("hidden");
      guessArea.classList.add("hidden");

      // show final score + game-over message
      Swal.fire({
        icon: 'error',
        title: 'Game Over!',
        html: `
          <p>Wrong answer! The fruit was <strong>${fruitNumbers[activeFruitIndex]}</strong>.</p>
          <p>Your final score: <strong>${score}</strong> pts</p>
        `,
        allowOutsideClick: false,
        confirmButtonText: 'Play Again'
      }).then(() => {
        // reset everything for a fresh start
        localStorage.removeItem("fruit_powerups");
        localStorage.removeItem("fruit_achievements");
        localStorage.removeItem("fruit_highscores");
        location.reload();
      });
    }
    quizAnswer.value = "";
  };

  function revealAndContinue(num) {
    const div = fruitGrid.querySelector(`.fruit[data-index="${activeFruitIndex}"]`);
    div.textContent = num;
    div.classList.add("revealed");
    guessedFruits.push(activeFruitIndex);
    activeFruitIndex = null;
    quizArea.classList.add("hidden");

    setTimeout(() => {
      fruitGrid.classList.remove("hidden");
      checkRoundComplete();
    }, 500);
  }

  // === ROUND COMPLETE ===
  function checkRoundComplete() {
    if (guessedFruits.length === fruitNumbers.length) {
      clearInterval(timerId);
      play("win");
      confetti({ particleCount: 100, spread: 70, origin: { y: 0.6 } });
      unlockAchievement("round_clear");
      if (totalGuesses === correctGuesses) unlockAchievement("perfect_round");

      // 🔸 Add 1 random power-up after each round
      const types = ["reveal", "double", "freeze"];
      const type = types[Math.floor(Math.random() * 3)];
      powerUps[type]++;
      updatePowerups();

      // Save high score for leaderboard
      saveHighScore(score);

      setTimeout(() => {
        currentRound++;
        roundLabel.textContent = currentRound;
        generateGrid(currentRound);
      }, 1500);
    }
  }

  // === ACHIEVEMENTS ===
  const achievementDefs = {
    first_guess: { name: "First Guess", desc: "Make your first correct guess" },
    combo_king: { name: "Combo King", desc: "Reach a 5x combo" },
    quiz_master: { name: "Quiz Master", desc: "Solve a Banana Quiz" },
    round_clear: { name: "Round Survivor", desc: "Complete a round" },
    perfect_round: { name: "Flawless", desc: "No wrong guesses in a round" }
  };

  function unlockAchievement(id) {
    let unlocked = JSON.parse(localStorage.getItem("fruit_achievements") || "{}");
    if (!unlocked[id]) {
      unlocked[id] = true;
      localStorage.setItem("fruit_achievements", JSON.stringify(unlocked));
      // 🔸 Visual popup for achievements (enhanced like Steam)
      const popup = document.createElement("div");
      popup.className = "achievement-popup";
      popup.textContent = `${achievementDefs[id].name}! - ${achievementDefs[id].desc}`;
      document.body.appendChild(popup);
      setTimeout(() => popup.remove(), 3000);
      // Add to list with animation
      const achDiv = document.createElement("div");
      achDiv.textContent = `${achievementDefs[id].name}: ${achievementDefs[id].desc}`;
      achDiv.classList.add("unlocked");
      achievementsList.appendChild(achDiv);
      setTimeout(() => achDiv.style.transform = 'scale(1)', 100);
    }
  }

  function loadAchievements() {
    const unlocked = JSON.parse(localStorage.getItem("fruit_achievements") || "{}");
    achievementsList.innerHTML = "";
    Object.keys(achievementDefs).forEach(id => {
      const achDiv = document.createElement("div");
      achDiv.textContent = `${achievementDefs[id].name}: ${achievementDefs[id].desc}`;
      if (unlocked[id]) achDiv.classList.add("unlocked");
      achievementsList.appendChild(achDiv);
    });
  }

  // === LEADERBOARD ===
  function saveHighScore(newScore) {
    let highScores = JSON.parse(localStorage.getItem("fruit_highscores") || "[]");
    highScores.push({ name: "Player", score: newScore, date: new Date().toLocaleDateString() });
    highScores.sort((a, b) => b.score - a.score);
    highScores = highScores.slice(0, 10);
    localStorage.setItem("fruit_highscores", JSON.stringify(highScores));
    loadLeaderboard();
  }

  function loadLeaderboard() {
    const highScores = JSON.parse(localStorage.getItem("fruit_highscores") || "[]");
    leaderboardList.innerHTML = "";
    highScores.forEach((entry, index) => {
      const li = document.createElement("li");
      li.textContent = `${index + 1}. ${entry.name} - ${entry.score} pts (${entry.date})`;
      leaderboardList.appendChild(li);
    });
    if (highScores.length === 0) {
      const li = document.createElement("li");
      li.textContent = "No scores yet!";
      leaderboardList.appendChild(li);
    }
  }

  // === TAB SWITCHING ===
  const tabs = document.querySelectorAll('.tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
      document.getElementById(`${tab.dataset.tab}-tab`).classList.remove('hidden');
    });
  });

  // === SETTINGS ===
  shareRoomBtn.onclick = () => {
    const link = `${location.origin}${location.pathname}?room=${roomId}`;
    navigator.clipboard.writeText(link).then(() => {
      Swal.fire('Room Link Copied!', link, 'success');
    });
  };

  soundToggleBtn.onclick = () => {
    soundEnabled = !soundEnabled;
    soundToggleBtn.textContent = `Sound ${soundEnabled ? 'On' : 'Off'}`;
  };

  darkModeToggleBtn.onclick = () => {
    document.body.classList.toggle('light-theme');
    // Add light theme CSS if needed
    if (document.body.classList.contains('light-theme')) {
      document.body.style.background = 'linear-gradient(135deg, #f0f0f0 0%, #d9d9d9 100%)';
      // Adjust other colors as needed
    } else {
      document.body.style.background = 'linear-gradient(135deg,#1a1a2e 0%,#16213e 100%)';
    }
  };

  // === INIT ===
  roundLabel.textContent = currentRound;
  generateGrid(currentRound);
  updatePowerups();
  loadAchievements();
  loadLeaderboard();
  soundToggleBtn.textContent = `Sound ${soundEnabled ? 'On' : 'Off'}`;
});

// particles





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
         p.style.background = `rgba(255, 107, 107, ${1 + Math.random() * 0.5})`; // Random opacity 1.0-1.5
          p.style.animationDuration = `${10 + Math.random() * 15}s`; // Random duration 10-25s
          p.style.animationDelay = `${Math.random() * 5}s`; // Random delay 0-5s
          document.body.appendChild(p);
        }
      }

      // Call createParticles on load
      createParticles();
