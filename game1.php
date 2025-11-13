<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit(); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fruit Guess Hunt</title>
      <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/game1Styles.css">
</head>
<body>
  <div id="preloader" class="preloader">
    <div class="preloader-bg"></div>

    <!-- Bouncing Apple -->
    <img src="css/assets/apple.png" alt="Apple" class="preloader-apple">

    <!-- Red Loading Bar -->
    <div class="preloader-bar">
      <div class="preloader-fill"></div>
    </div>

    <div class="preloader-text">Loading Fruit Hunt…</div>
  </div>


  <button class="home-button" onclick="window.location.href='index.php'"><span>Home</span></button>

<div class="top-buttons">
  <?php if (isset($_SESSION['username'])): 
    $username = htmlspecialchars($_SESSION['username']);
  ?>
    <div class="dropdown">
      <button class="top-button" id="user-button"><span><?php echo $username; ?></span></button>
      <div class="dropdown-content hidden">
        <form method="POST" action="logout.php">
          <button type="submit" class="home-button">Logout</button>
        </form>
      </div>
    </div>
  <?php else: ?>
    <button class="top-button" onclick="window.location.href='login.php'"><span>Login</span></button>
  <?php endif; ?>
</div>


  <div class="main-container">
    <!-- ACHIEVEMENTS SIDEBAR -->
    <div class="achievements-sidebar">
      <h4 style="display: none;">Achievements</h4>


      <div id="achievements-list" class="achievements-list"></div>
  
    </div>

    <!-- GAME BOX -->
     
    <div class="game-box">
         <!-- <div class="info-left">FRUIT GUESS HUNT</div> -->
      <div class="info-bar">
     

              <div class="info-right">
          <span>Round: <span id="round">1</span></span>
          <span>Score: <span id="score">0</span></span>
          <span>Timer: <span id="timer">60</span></span>
          <span>Combo: <span id="combo">1x</span></span>
          <span>Acc: <span id="accuracy">0%</span></span>
          <!-- PERSONAL BEST (filled by JS) -->
          <?php if (isset($_SESSION['username'])): ?>
    <span id="personal-best"><?php echo $userBestScore; ?></span>
<?php endif; ?>

        </div>

      </div>

      <div class="fruit-grid" id="fruit-grid"></div>
                <div id="message-box" class="message-box"></div>
    <div id="guess-area" class="guess-area hidden">
        <input type="number" id="guess-input" min="1" max="9" placeholder="1–9" />
        <button id="submit-guess">Submit Guess</button>
      </div>
         

     

      <div id="quiz-area" class="hidden">
        <div id="quiz-question"></div>
        <input type="number" id="quiz-answer" placeholder="Answer" />
        <button id="submit-quiz">Submit</button>
      </div>
    </div>

    <!-- RIGHT SIDEBAR -->
    <div class="sidebar">
      <div class="tab active" data-tab="powerups">Power-Ups</div>
      <div class="tab" data-tab="leaderboard">Leaderboard</div>
      <div class="tab" data-tab="settings">Settings</div> <!-- Fixed typo: dbut → data-tab -->

      <div id="powerups-tab" class="tab-content">
        <div class="powerups">
          <button id="power-reveal" class="power-btn"><span class="icon">Reveal</span></button>
          <button id="power-double" class="power-btn"><span class="icon">Double</span></button>
          <button id="power-freeze" class="power-btn"><span class="icon">Freeze</span></button>
        </div>
      </div>
       
      <div id="leaderboard-tab" class="tab-content hidden">
        <ol id="leaderboard-list" class="leaderboard-list"></ol>
      </div>

      <div id="settings-tab" class="tab-content hidden">
<button id="share-room" class="power-btn" style="display: none;">Share Room</button>
        <button id="sound-toggle" class="power-btn">Sound On</button>
      
        <button id="theme-toggle" class="power-btn">
          Dark Mode
        </button>
      </div>
    </div>
  </div>

<script>

const userButton = document.getElementById('user-button');
const dropdownContent = document.querySelector('.dropdown-content');

if(userButton){
  userButton.addEventListener('click', () => {
    dropdownContent.classList.toggle('show');
  });

  // Close dropdown if clicked outside
  document.addEventListener('click', (e) => {
    if(!userButton.contains(e.target) && !dropdownContent.contains(e.target)){
      dropdownContent.classList.remove('show');
    }
  });
}
const themeToggle = document.getElementById('theme-toggle');
const body = document.body;
let isDark = true; // default to dark

themeToggle.addEventListener('click', () => {
  isDark = !isDark;
  body.classList.toggle('light-mode', !isDark);
  themeToggle.querySelector('.icon').textContent = isDark ? 'Dark Mode' : 'Light Mode';
});



document.addEventListener("DOMContentLoaded", () => {
  const fruitGrid   = document.getElementById("fruit-grid");
  const guessArea   = document.getElementById("guess-area");
  const guessInput  = document.getElementById("guess-input");
  const submitGuess = document.getElementById("submit-guess");
  const messageBox  = document.getElementById("message-box");
  const roundLabel  = document.getElementById("round");
  const scoreLabel  = document.getElementById("score");
  const timerLabel  = document.getElementById("timer");
  const comboLabel  = document.getElementById("combo");
  const accuracyLabel = document.getElementById("accuracy");
  const gameBox     = document.querySelector(".game-box");

  const quizArea    = document.getElementById("quiz-area");
  const quizQuestion= document.getElementById("quiz-question");
  const quizAnswer  = document.getElementById("quiz-answer");
  const submitQuiz  = document.getElementById("submit-quiz");

  const powerReveal = document.getElementById("power-reveal");
  const powerDouble = document.getElementById("power-double");
  const powerFreeze = document.getElementById("power-freeze");

  const achievementsList = document.getElementById("achievements-list");
  const leaderboardList  = document.getElementById("leaderboard-list");

  const shareRoomBtn = document.getElementById("share-room");
  const soundToggleBtn = document.getElementById("sound-toggle");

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

  // Only game keys removed on game over
  let powerUps = JSON.parse(localStorage.getItem("fruit_powerups") || JSON.stringify({ reveal:1, double:1, freeze:1 }));

  /* ------------------- AUDIO ------------------- */
  const sounds = {
    click: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-select-click-1109.mp3"),
    correct: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-correct-answer-tone-2870.mp3"),
    wrong: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-wrong-answer-fail-notification-946.mp3"),
    quiz: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-game-show-intro-331.mp3"),
    win: new Audio("https://assets.mixkit.co/sfx/preview/mixkit-winning-chimes-2015.mp3")
  };
  Object.values(sounds).forEach(s=>{s.volume=0.5; s.preload='auto';});
  function play(name){ if(soundEnabled && sounds[name]) sounds[name].play().catch(()=>{}); }

  /* ------------------- BANANA QUIZ ------------------- */
  async function getBananaQuiz(){
    try{
      const r=await fetch('https://www.sanfoh.com/uob/banana/api/random');
      const d=await r.json(); currentQuiz=d; return d;
    }catch(e){console.error(e); return null;}
  }

  /* ------------------- GRID ------------------- */
  function generateGrid(round){
    // Reset state (fix for #5 — ensure double-guess doesn't persist)
    isDoubleGuess = false;

    fruitGrid.innerHTML=''; guessedFruits=[]; attemptsLeft=3; messageBox.textContent=''; guessArea.classList.add('hidden'); quizArea.classList.add('hidden'); fruitGrid.classList.remove('hidden'); activeFruitIndex=null;
    const size=round+1, total=size*size;
    fruitGrid.style.gridTemplateColumns=`repeat(${size},1fr)`;
    fruitNumbers = Array.from({length:total},()=>Math.floor(Math.random()*3)+1);
    for(let i=0;i<total;i++){
      const slot=document.createElement('div'); slot.className='fruit-slot';
      const fruit=document.createElement('div'); fruit.className='fruit'; fruit.dataset.index=i;
      // Accessibility: add ARIA + keyboard
      fruit.setAttribute('role','button');
      fruit.setAttribute('aria-label', `Fruit slot ${i+1}`);
      fruit.setAttribute('tabindex','0');
      fruit.dataset.index=i;

      const openGuess = ()=>{
        if(guessedFruits.includes(i)) return;
        play('click');
        activeFruitIndex=i;
        attemptsLeft = isDoubleGuess ? 2 : 3;
        guessArea.classList.remove('hidden');
        messageBox.classList.remove('hidden');
        updateAttemptMessage();
        guessInput.value='';
        guessInput.focus();
      };

      fruit.onclick = openGuess;
      fruit.onkeydown = (ev) => { if(ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); openGuess(); } };

      slot.appendChild(fruit); fruitGrid.appendChild(slot);
    }
    timeLeft=60+(round*10); startTimer(); updatePowerups(); gameBox.classList.remove('time-warning');
  }

  /* ------------------- TIMER ------------------- */
  function startTimer(){
    clearInterval(timerId);
    timerId=setInterval(()=>{
      timeLeft--; updateTimerDisplay();
      if(timeLeft<=0){
        clearInterval(timerId);
        activeFruitIndex = null;
        // disable inputs to prevent multiple modals (#7)
        submitGuess.disabled = true;
        powerReveal.disabled = true;
        powerDouble.disabled = true;
        powerFreeze.disabled = true;
        play('wrong');

        /* ---------- TIME-UP GAME-OVER ---------- */
        Swal.fire({
          icon: 'error',
          title: 'Game Over!',
          html: `<p>Time's up!</p><p>Your final score: <strong>${score}</strong> pts</p>`,
          allowOutsideClick: false,
          confirmButtonText: 'Play Again',
          customClass: {
            popup: 'fruit-gameover-popup',
            title: 'fruit-gameover-title',
            confirmButton: 'fruit-restart-btn'
          },
          buttonsStyling: false
        }).then(async () => {
          await fetch('powerups.php?action=reset');
          location.reload();
        });
      }
    },1000);
  }
  function updateTimerDisplay(){
    timerLabel.textContent=timeLeft+'s';
    timerLabel.parentElement.classList.toggle('low',timeLeft<=15);
    gameBox.classList.toggle('time-warning',timeLeft<=10);
  }

  /* ------------------- DISPLAY HELPERS ------------------- */
  function updateComboDisplay(){ comboLabel.textContent=combo>1?`${combo}x`:'1x'; }
  function updateAccuracyDisplay(){ const a=totalGuesses>0?Math.round((correctGuesses/totalGuesses)*100):0; accuracyLabel.textContent=`${a}%`; }
  function updateScore(points){
    const mul=Math.min(combo,4); const fin=points*mul; score+=fin; scoreLabel.textContent=score; updateComboDisplay();
  }
function updatePowerups() {
  powerReveal.innerHTML = `<span class="icon">Reveal</span> (${powerUps.reveal})`;
  powerDouble.innerHTML = `<span class="icon">x2</span>Double (${powerUps.double_guess})`;
  powerFreeze.innerHTML = `<span class="icon">Freeze</span> (${powerUps.freeze})`;

  powerReveal.disabled = powerUps.reveal === 0;
  powerDouble.disabled = powerUps.double_guess === 0;
  powerFreeze.disabled = powerUps.freeze === 0;

  localStorage.setItem('fruit_powerups', JSON.stringify(powerUps));
}


  /* ------------------- POWER-UPS ------------------- */
  // Fetch current powerups at start
async function loadPowerups() {
  const res = await fetch('powerups.php?action=get');
  const data = await res.json();
  powerUps = {
    reveal: data.reveal,
    double_guess: data.double_guess,
    freeze: data.freeze
  };
  updatePowerups();
}

// Update server when used
async function usePowerup(type) {
  await fetch('powerups.php?action=use', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `type=${encodeURIComponent(type)}`
  });
}

// Example: reveal
powerReveal.onclick = async () => {
  if (powerUps.reveal === 0 || activeFruitIndex === null) return;
  powerUps.reveal--;
  await usePowerup('reveal');
  revealFruit(activeFruitIndex, true);
  updatePowerups();
};

// Example: double
powerDouble.onclick = async () => {
  if (powerUps.double_guess === 0) return;
  powerUps.double_guess--;
  await usePowerup('power-double');
  isDoubleGuess = true;
  updatePowerups();
  messageBox.textContent = 'Double Guess Activated!';
};

// Example: freeze
powerFreeze.onclick = async () => {
  if (powerUps.freeze === 0) return;
  powerUps.freeze--;
  await usePowerup('freeze');
  timeLeft += 15;
  updateTimerDisplay();
  updatePowerups();
  messageBox.textContent = '+15 seconds!';
};

// Load powerups initially
loadPowerups();

  function revealFruit(idx, viaPower=false){
    if(idx === null || idx === undefined) return;
    const div=fruitGrid.querySelector(`.fruit[data-index="${idx}"]`);
    if(!div) return;
    div.textContent=fruitNumbers[idx];
    div.classList.add('revealed');
    if(viaPower) div.classList.add('power-revealed'); // visual distinction (#10)
    guessedFruits.push(idx);
    activeFruitIndex=null;
    // Reset double guess after reveal (#5)
    isDoubleGuess = false;
    guessArea.classList.add('hidden');
    // Re-enable message box
    messageBox.classList.remove('hidden');
    checkRoundComplete();
  }

  /* ------------------- GUESS ------------------- */
  // helper to show attempts left in messageBox (fix #6)
  function updateAttemptMessage(){
    if(activeFruitIndex === null) {
      messageBox.textContent = '';
      return;
    }
    messageBox.textContent = `Guess the ${(activeFruitIndex+1)}th fruit! Attempts left: ${attemptsLeft}`;
  }

  submitGuess.onclick=async()=>{
    if(activeFruitIndex===null) return;
    // Disable submit while processing to avoid multiple popups / race (#7)
    submitGuess.disabled = true;
    play('click');
    const guess=parseInt(guessInput.value);
    const correct=fruitNumbers[activeFruitIndex];
    totalGuesses++;
    if(isNaN(guess)||guess<1||guess>9){ messageBox.textContent='Enter 1–9!'; submitGuess.disabled=false; return; }
    attemptsLeft--;
    if(guess===correct){
      correctGuesses++; combo++; play('correct'); updateScore(10); updateAccuracyDisplay(); unlockAchievement('first_guess');
      if(combo>=5) unlockAchievement('combo_king');
      revealFruit(activeFruitIndex, false); // normal reveal

      /* ---------- CORRECT GUESS FEEDBACK ---------- */
      Swal.fire({
        icon: 'success',
        title: 'Correct!',
        text: `+${10*Math.min(combo,4)} pts!`,
        timer: 1000,
        showConfirmButton: false,
        customClass: {
          popup: 'fruit-correct-popup',
          title: 'fruit-correct-title',
          content: 'fruit-correct-text'
        },
        buttonsStyling: false
      }).then(()=>{ submitGuess.disabled=false; });
    } else {
      combo=0; updateComboDisplay(); play('wrong');
      const hint=guess<correct?'higher':'lower';
      if(attemptsLeft>0){
        // Show attempts left to player (fix #6)
        messageBox.textContent=`Wrong! Go ${hint}. ${attemptsLeft} left.`;
        submitGuess.disabled=false;
      } else {
        // out of attempts -> hide message and show quiz (if available)
        messageBox.classList.add('hidden');
        fruitGrid.classList.add('hidden');
        guessArea.classList.add('hidden');
        play('quiz');
        const quiz = await getBananaQuiz();
        if(!quiz){
          // fallback reveal and continue
          setTimeout(()=>revealAndContinue(correct),1000);
          submitGuess.disabled=false;
          return;
        }
        // show quiz area (do not delay page unnecessarily)
        quizQuestion.innerHTML = `<img src="${quiz.question}" alt="Puzzle" style="max-width:100%;border-radius:8px;">`;
        quizArea.classList.remove('hidden');
        // ensure quiz input is focused
        quizAnswer.focus();
        submitGuess.disabled=false;
      }
    }
    guessInput.value=''; guessInput.focus();
  };

  /* Allow Enter in guess input to submit */
  guessInput.addEventListener('keydown', (e) => {
    if(e.key === 'Enter') { e.preventDefault(); submitGuess.click(); }
  });
  

  /* ------------------- QUIZ ------------------- */
  submitQuiz.onclick=()=>{
    const ans=parseInt(quizAnswer.value);
    if(ans === currentQuiz.solution){
      play('correct'); updateScore(50); timeLeft+=20; updateTimerDisplay(); unlockAchievement('quiz_master');
      const types=['reveal','double_guess','freeze']; const type=types[Math.floor(Math.random()*3)];
      powerUps[type]++; updatePowerups();
      messageBox.textContent=`Quiz Solved! +50 pts, +20s & ${type.toUpperCase()}!`; quizArea.classList.add('hidden');
      setTimeout(()=>{ attemptsLeft=1; fruitGrid.classList.remove('hidden'); guessArea.classList.remove('hidden'); guessInput.focus(); },600);
    } else {
      play('wrong'); clearInterval(timerId); quizArea.classList.add('hidden'); fruitGrid.classList.add('hidden'); guessArea.classList.add('hidden');
      // disable submit while modal up (#7)
      submitGuess.disabled = true;

      /* ---------- QUIZ-FAIL GAME-OVER ---------- */
      Swal.fire({
        icon: 'error',
        title: 'Game Over!',
        html: `<p>Wrong answer! The fruit was <strong>${fruitNumbers[activeFruitIndex]}</strong>.</p><p>Your final score: <strong>${score}</strong> points</p>`,
        allowOutsideClick: false,
        confirmButtonText: 'Play Again',
        customClass: {
          popup: 'fruit-gameover-popup',
          title: 'fruit-gameover-title',
          confirmButton: 'fruit-restart-btn'
        },
        buttonsStyling: false
      }).then(()=>{ ['fruit_powerups','fruit_achievements'].forEach(k=>localStorage.removeItem(k)); location.reload(); });
    }
    quizAnswer.value='';
  };

  function revealAndContinue(num){
    const div=fruitGrid.querySelector(`.fruit[data-index="${activeFruitIndex}"]`);
    if(div){
      div.textContent=num; div.classList.add('revealed'); guessedFruits.push(activeFruitIndex); activeFruitIndex=null; quizArea.classList.add('hidden');
    }
    setTimeout(()=>{ fruitGrid.classList.remove('hidden'); checkRoundComplete(); },500);
  }

  /* ------------------- ROUND COMPLETE ------------------- */
  async function checkRoundComplete(){
    if(guessedFruits.length===fruitNumbers.length){
      clearInterval(timerId); play('win'); confetti({particleCount:100,spread:70,origin:{y:0.6}});
      unlockAchievement('round_clear');
      if(totalGuesses===correctGuesses) unlockAchievement('perfect_round');

      const types=['reveal','double_guess','freeze']; const type=types[Math.floor(Math.random()*3)]; powerUps[type]++; updatePowerups();

      // Save to MySQL via server endpoint (no inline PHP here) - server decides whether to accept
      await saveHighScore(score);

      setTimeout(()=>{
        currentRound++; roundLabel.textContent=currentRound; generateGrid(currentRound);
      },1500);
    }
  }

  /* ------------------- ACHIEVEMENTS ------------------- */
const achievementDefs = {
  first_guess: { name: "First Guess", desc: "Make your first correct guess" },
  combo_king: { name: "Combo King", desc: "Reach a 5x combo, combo_king" },
  quiz_master: { name: "Quiz Master", desc: "Solve a Banana Quiz" },
  round_clear: { name: "Round Survivor", desc: "Complete a round" },
  perfect_round: { name: "Flawless", desc: "No wrong guesses in a round" }
};

let unlockedAchievements = {};

// Load from server
async function loadAchievements() {
  const res = await fetch("achievements.php?action=get");
  const data = await res.json();

  unlockedAchievements = {};
  data.forEach(id => unlockedAchievements[id] = true);

  achievementsList.innerHTML = '';
  Object.keys(achievementDefs).forEach(id => {
    const d = document.createElement('div');
    d.dataset.achievementId = id; // <-- Add ID for easy lookup
    d.textContent = `${achievementDefs[id].name}: ${achievementDefs[id].desc}`;
    if (unlockedAchievements[id]) d.classList.add('unlocked');
    achievementsList.appendChild(d);
  });
}

// Unlock and save to server
async function unlockAchievement(id) {
  if (unlockedAchievements[id]) return; // already unlocked

  unlockedAchievements[id] = true;

  // Save to DB
  await fetch("achievements.php?action=unlock", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `id=${encodeURIComponent(id)}`
  });

  // Popup
  const popup = document.createElement('div');
  popup.className = 'achievement-popup';
  popup.textContent = `${achievementDefs[id].name}! - ${achievementDefs[id].desc}`;
  document.body.appendChild(popup);
  requestAnimationFrame(() => popup.classList.add('show'));
  setTimeout(() => {
    popup.classList.remove('show');
    setTimeout(() => popup.remove(), 500);
  }, 3000);

  // UPDATE existing item in the list instead of adding a new one
  const existingItem = achievementsList.querySelector(`[data-achievement-id="${id}"]`);
  if (existingItem) {
    existingItem.classList.add('unlocked');
  }
}

// Initialize
loadAchievements();

  /* ------------------- GLOBAL LEADERBOARD (calls server) ------------------- */
  async function fetchGlobalLeaderboard(){
    try{
      const r=await fetch('leaderboard.php?action=global', { credentials: 'include' });
      const data=await r.json(); leaderboardList.innerHTML='';
      if(!data.length){ leaderboardList.innerHTML='<li>No scores yet!</li>'; return; }
      data.forEach((e,i)=>{ const li=document.createElement('li');
        li.textContent=`${i+1}. ${e.username} - ${e.score} points`;
        leaderboardList.appendChild(li);
      });
    }catch(e){console.error(e);}
  }

  async function saveHighScore(currentScore){
    // NOTE: inline PHP removed. Server should validate session & user on its side.
    try{
      await fetch('leaderboard.php?action=save',{
        method:'POST',
        credentials: 'include',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`score=${encodeURIComponent(currentScore)}`
      });
      fetchGlobalLeaderboard();
      fetchPersonalBest();
    }catch(e){console.error(e);}
  }

  async function fetchPersonalBest(){
    try{
      const r=await fetch('leaderboard.php?action=personal', { credentials: 'include' });
      const d=await r.json();
      const el=document.getElementById('personal-best');
      if(!el){ const c=document.querySelector('.info-right'); const s=document.createElement('span'); s.id='personal-best'; s.style.marginLeft='12px'; c.appendChild(s); }
      document.getElementById('personal-best').textContent=`Best: ${d.personal}`;
    }catch(e){console.error(e);}
  }

  /* ------------------- TAB SWITCHING ------------------- */
  document.querySelectorAll('.tab').forEach(t=>t.onclick=()=>{
    document.querySelectorAll('.tab').forEach(x=>x.classList.remove('active')); t.classList.add('active');
    document.querySelectorAll('.tab-content').forEach(c=>c.classList.add('hidden'));
    document.getElementById(`${t.dataset.tab}-tab`).classList.remove('hidden');
  });

  /* ------------------- SETTINGS ------------------- */
  shareRoomBtn.onclick=()=>{ const link=`${location.origin}${location.pathname}?room=${roomId}`;
    navigator.clipboard.writeText(link).then(()=>Swal.fire('Room Link Copied!',link,'success'));
  };
  soundToggleBtn.onclick=()=>{ soundEnabled=!soundEnabled; soundToggleBtn.textContent=`Sound ${soundEnabled?'On':'Off'}`; };

  /* ------------------- INIT ------------------- */
  roundLabel.textContent=currentRound; generateGrid(currentRound); updatePowerups(); loadAchievements();
  fetchGlobalLeaderboard(); fetchPersonalBest();
  soundToggleBtn.textContent=`Sound ${soundEnabled?'On':'Off'}`;
});
// === ADD THIS BLOCK HERE ===
<?php if (!isset($_SESSION['username'])): ?>
  localStorage.removeItem('fruit_powerups');
  localStorage.removeItem('fruit_achievements');
  var powerUps = { reveal: 1, double: 1, freeze: 1 };
  localStorage.setItem('fruit_powerups', JSON.stringify(powerUps));
<?php else: ?>
  var powerUps = JSON.parse(localStorage.getItem("fruit_powerups") || JSON.stringify({ reveal:1, double:1, freeze:1 }));
<?php endif; ?>
/* ------------------- PARTICLES (unchanged - you asked to ignore #8) ------------------- */
const particleCount=100;
function createParticles(){
  document.querySelectorAll('.particle').forEach(p=>p.remove());
  for(let i=0;i<particleCount;i++){
    const p=document.createElement('div'); p.className='particle';
    p.style.left=`${Math.random()*100}vw`;
    p.style.width=p.style.height=`${3+Math.random()*3}px`;
    p.style.background=`rgba(0,198,255,${0.6+Math.random()*0.4})`;   /* cyan-pink particles */
    p.style.animationDuration=`${10+Math.random()*15}s`;
    p.style.animationDelay=`${Math.random()*5}s`;
    document.body.appendChild(p);
  }
}
createParticles();

/* ------------------- preloader (unchanged) ------------------- */
document.addEventListener('DOMContentLoaded', function () {
  const preloader = document.getElementById('preloader');
  if(!preloader) return;
  const fill      = preloader.querySelector('.preloader-fill');
  const totalTime = 3000;
  const start     = performance.now();

  preloader.classList.remove('hidden');

  function step(now) {
    const elapsed = now - start;
    const progress = Math.min(elapsed / totalTime, 1);
    if(fill) fill.style.width = (progress * 100) + '%';

    if (progress < 1) {
      requestAnimationFrame(step);
    } else {
      preloader.classList.add('hidden');
      setTimeout(() => preloader.remove(), 500);
    }
  }
  requestAnimationFrame(step);
});


</script>

</body>
</html>