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
  <style>
    /* ---- FACT CARD (appears under the sidebar) ---- */
 #fact-card {
  margin: 10px auto;           /* auto centers horizontally */
  padding: 12px;
  width: 97%;                  /* reduce width to 80% of container */
  max-width: 400px;            /* optional: limit max width */
  background: rgba(255, 255, 255, 0);
  border-radius: 12px;
  backdrop-filter: blur(6px);
  color: #fff;
  font-size: 0.9rem;
  line-height: 1.4;
  display: none;               /* hidden until first fact loads */
}

    #fact-card img {
      width: 80px; height: 80px;
      border-radius: 50%;
      object-fit: cover;
      float: left;
      margin-right: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    #fact-card .fact-name { font-weight: 600; margin: 4px 0; }
    #fact-card .fact-text { clear: both; }
  </style>
</head>
<body>
  <div id="preloader" class="preloader">
    <div class="preloader-bg"></div>
    <img src="css/assets/apple.png" alt="Apple" class="preloader-apple">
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

    <div class="game-box">
      <div class="info-bar">
        <div class="info-right">
          <span>Round: <span id="round">1</span></span>
          <span>Score: <span id="score">0</span></span>
          <span>Timer: <span id="timer">60</span></span>
          <span>Combo: <span id="combo">1x</span></span>
          <span>Acc: <span id="accuracy">0%</span></span>
          <?php if (isset($_SESSION['username'])): ?>
            <span id="personal-best"><?php echo $userBestScore ?? 'Best: 0'; ?></span>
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
      <div class="tab" data-tab="settings">Settings</div> 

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
        <button id="theme-toggle" class="power-btn">Dark Mode</button>
      </div>

      <!-- FACT CARD WILL BE INSERTED HERE -->
      <div id="fact-card"></div>
    </div>
  </div>

<script>
const FRUIT_BACKUP = [
  { name:"Apple", fact:"Apples float in water because they are 25% air.", emoji:"apple" },
  { name:"Banana", fact:"Bananas are berries, but strawberries aren't!", emoji:"banana" },
  { name:"Orange", fact:"Oranges were once a luxury gift in Victorian times.", emoji:"orange" },
  { name:"Mango", fact:"Mangoes are related to poison ivy.", emoji:"mango" },
  { name:"Pineapple", fact:"It takes 2 years for a pineapple to grow.", emoji:"pineapple" }
];

/* ---- Emoji lookup (Twemoji 72×72 – fast CDN) ---- */
const EMOJI_CDN = 'https://cdnjs.cloudflare.com/ajax/libs/twemoji/15.0.3/72x72';
const emojiMap = {
  apple:      '1f34e',
  apricot:    '1f96d',
  avocado:    '1f951',
  banana:     '1f34c',
  blueberry:  '1fad0',
  cherry:     '1f352',
  coconut:    '1f965',
  dragonfruit:'1f436',
  grape:      '1f347',
  kiwi:       '1f95d',
  lemon:      '1f34b',
  lime:       '1f34b',
  mango:      '1f96d',
  melon:      '1f348',
  orange:     '1f34a',
  peach:      '1f351',
  pear:       '1f350',
  pineapple:  '1f34d',
  strawberry: '1f353',
  watermelon: '1f349'
};
function getEmojiUrl(name) {
  const key = name.toLowerCase().replace(/[^a-z]/g,'');
  const code = emojiMap[key] || emojiMap.strawberry; // fallback
  return `${EMOJI_CDN}/${code}.png`;
}

/* ---- Three working APIs (no CORS, no 404) ---- */
const API_SOURCES = [
  {
    name: "Fruityvice-All",
    async fetch() {
      const r = await fetch('https://www.fruityvice.com/api/fruit/all', { signal: AbortSignal.timeout(5000) });
      if (!r.ok) throw new Error(`HTTP ${r.status}`);
      const list = await r.json();
      const fruit = list[Math.floor(Math.random() * list.length)];
      const fact = `A ${fruit.name} has ${fruit.nutritions.calories} kcal and ${fruit.nutritions.sugar}g sugar per 100g.`;
      return { name: fruit.name, fact, emoji: getEmojiUrl(fruit.name) };
    }
  },
  {
    name: "Random-Data-API",
    async fetch() {
      const r = await fetch('https://random-data-api.com/api/v2/fruit', { signal: AbortSignal.timeout(5000) });
      if (!r.ok) throw new Error(`HTTP ${r.status}`);
      const d = await r.json();
      const fact = `A ${d.name} belongs to the ${d.family} family.`;
      return { name: d.name, fact, emoji: getEmojiUrl(d.name) };
    }
  },
  {
    name: "Static-Fallback",
    async fetch() {
      const r = await fetch('https://api.npoint.io/6c5a5f8e6b3e3f8e6b3e', { signal: AbortSignal.timeout(5000) });
      if (!r.ok) throw new Error(`HTTP ${r.status}`);
      const arr = await r.json();
      return arr[Math.floor(Math.random() * arr.length)];
    }
  }
];

/* ---- Try one source ---- */
async function trySource(src) {
  try { return await src.fetch(); }
  catch (e) { console.warn(`[${src.name}] failed:`, e.message); return null; }
}

/* ---- Get one fact (shuffle → first success → backup) ---- */
async function getFruitFact() {
  const shuffled = API_SOURCES.sort(() => Math.random() - 0.5);
  for (const src of shuffled) {
    const data = await trySource(src);
    if (data) { console.info(`Fact from ${src.name}`); return data; }
  }
  console.info('All APIs down – using local backup');
  const b = FRUIT_BACKUP[Math.floor(Math.random() * FRUIT_BACKUP.length)];
  return { name: b.name, fact: b.fact, emoji: getEmojiUrl(b.name) };
}

/* ---------- CARD UPDATE (every 10 s) ---------- */
const factCard = document.getElementById('fact-card');

async function updateFactCard() {
  const f = await getFruitFact();
  factCard.innerHTML = `
    <img src="${f.emoji}" alt="${f.name}" width="72" height="72" style="image-rendering:pixelated;">
    <div class="fact-name">${f.name}</div>
    <div class="fact-text">${f.fact}</div>
  `;
  factCard.style.display = 'block';
}

/* Run now + every 10 s */
updateFactCard();
setInterval(updateFactCard, 10000);


const userButton = document.getElementById('user-button');
const dropdownContent = document.querySelector('.dropdown-content');
if(userButton){
  userButton.addEventListener('click', () => dropdownContent.classList.toggle('show'));
  document.addEventListener('click', e => {
    if(!userButton.contains(e.target) && !dropdownContent.contains(e.target))
      dropdownContent.classList.remove('show');
  });
}

const themeToggle = document.getElementById('theme-toggle');
const body = document.body;
let isDark = true;
themeToggle.addEventListener('click', () => {
  isDark = !isDark;
  body.classList.toggle('light-mode', !isDark);
  themeToggle.textContent = isDark ? 'Dark Mode' : 'Light Mode';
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
  const soundToggleBtn   = document.getElementById("sound-toggle");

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

  let powerUps = { reveal:1, double_guess:1, freeze:1 };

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
    isDoubleGuess = false;
    fruitGrid.innerHTML=''; guessedFruits=[]; attemptsLeft=3; messageBox.textContent=''; guessArea.classList.add('hidden'); quizArea.classList.add('hidden'); fruitGrid.classList.remove('hidden'); activeFruitIndex=null;
    const size=round+1, total=size*size;
    fruitGrid.style.gridTemplateColumns=`repeat(${size},1fr)`;
    fruitNumbers = Array.from({length:total},()=>Math.floor(Math.random()*9)+1);
    for(let i=0;i<total;i++){
      const slot=document.createElement('div'); slot.className='fruit-slot';
      const fruit=document.createElement('div'); fruit.className='fruit'; fruit.dataset.index=i;
      fruit.setAttribute('role','button');
      fruit.setAttribute('aria-label', `Fruit slot ${i+1}`);
      fruit.setAttribute('tabindex','0');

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
      fruit.onkeydown = ev => { if(ev.key==='Enter'||ev.key===' ') { ev.preventDefault(); openGuess(); } };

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
        submitGuess.disabled = true;
        powerReveal.disabled = true;
        powerDouble.disabled = true;
        powerFreeze.disabled = true;
        play('wrong');

        Swal.fire({
          icon: 'error',
          title: 'Game Over!',
          html: `<p>Time's up!</p><p>Your final score: <strong>${score}</strong> pts</p>`,
          allowOutsideClick: false,
          confirmButtonText: 'Play Again',
          customClass: { popup: 'fruit-gameover-popup', title: 'fruit-gameover-title', confirmButton: 'fruit-restart-btn' },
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
  async function loadPowerups() {
    const res = await fetch('powerups.php?action=get');
    const data = await res.json();
    powerUps = { reveal: data.reveal, double_guess: data.double_guess, freeze: data.freeze };
    updatePowerups();
  }
  async function usePowerup(type) {
    await fetch('powerups.php?action=use', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `type=${encodeURIComponent(type)}`
    });
  }

  powerReveal.onclick = async () => {
    if (powerUps.reveal === 0 || activeFruitIndex === null) return;
    powerUps.reveal--;
    await usePowerup('reveal');
    revealFruit(activeFruitIndex, true);
    updatePowerups();
  };
  powerDouble.onclick = async () => {
    if (powerUps.double_guess === 0) return;
    powerUps.double_guess--;
    await usePowerup('double_guess');
    isDoubleGuess = true;
    updatePowerups();
    messageBox.textContent = 'Double Guess Activated!';
  };
  powerFreeze.onclick = async () => {
    if (powerUps.freeze === 0) return;
    powerUps.freeze--;
    await usePowerup('freeze');
    timeLeft += 15;
    updateTimerDisplay();
    updatePowerups();
    messageBox.textContent = '+15 seconds!';
  };
  loadPowerups();

  function revealFruit(idx, viaPower=false){
    if(idx===null) return;
    const div=fruitGrid.querySelector(`.fruit[data-index="${idx}"]`);
    if(!div) return;
    div.textContent=fruitNumbers[idx];
    div.classList.add('revealed');
    if(viaPower) div.classList.add('power-revealed');
    guessedFruits.push(idx);
    activeFruitIndex=null;
    isDoubleGuess = false;
    guessArea.classList.add('hidden');
    messageBox.classList.remove('hidden');
    checkRoundComplete();
  }

  function updateAttemptMessage(){
    if(activeFruitIndex===null){ messageBox.textContent=''; return; }
    messageBox.textContent=`Guess the ${(activeFruitIndex+1)}th fruit! Attempts left: ${attemptsLeft}`;
  }

  submitGuess.onclick=async()=>{
    if(activeFruitIndex===null) return;
    submitGuess.disabled=true;
    play('click');
    const guess=parseInt(guessInput.value);
    const correct=fruitNumbers[activeFruitIndex];
    totalGuesses++;
    if(isNaN(guess)||guess<1||guess>9){ messageBox.textContent='Enter 1–9!'; submitGuess.disabled=false; return; }
    attemptsLeft--;
    if(guess===correct){
      correctGuesses++; combo++; play('correct'); updateScore(10); updateAccuracyDisplay(); unlockAchievement('first_guess');
      if(combo>=5) unlockAchievement('combo_king');
      revealFruit(activeFruitIndex, false);
      submitGuess.disabled=false;
    } else {
      combo=0; updateComboDisplay(); play('wrong');
      const hint=guess<correct?'higher':'lower';
      if(attemptsLeft>0){
        messageBox.textContent=`Wrong! Go ${hint}. ${attemptsLeft} left.`;
        submitGuess.disabled=false;
      } else {
        messageBox.classList.add('hidden');
        fruitGrid.classList.add('hidden');
        guessArea.classList.add('hidden');
        play('quiz');
        const quiz = await getBananaQuiz();
        if(!quiz){
          setTimeout(()=>revealAndContinue(correct),1000);
          submitGuess.disabled=false;
          return;
        }
        quizQuestion.innerHTML = `<img src="${quiz.question}" alt="Puzzle" style="max-width:100%;border-radius:8px;">`;
        quizArea.classList.remove('hidden');
        quizAnswer.focus();
        submitGuess.disabled=false;
      }
    }
    guessInput.value=''; guessInput.focus();
  };

  guessInput.addEventListener('keydown', e => { if(e.key==='Enter'){ e.preventDefault(); submitGuess.click(); } });

  submitQuiz.onclick=()=>{
    const ans=parseInt(quizAnswer.value);
    if(ans===currentQuiz.solution){
      play('correct'); updateScore(50); timeLeft+=20; updateTimerDisplay(); unlockAchievement('quiz_master');
      const types=['reveal','double_guess','freeze']; const type=types[Math.floor(Math.random()*3)];
      powerUps[type]++; updatePowerups();
      messageBox.textContent=`Quiz Solved! +50 pts, +20s & ${type.toUpperCase()}!`; quizArea.classList.add('hidden');
      setTimeout(()=>{ attemptsLeft=1; fruitGrid.classList.remove('hidden'); guessArea.classList.remove('hidden'); guessInput.focus(); },600);
    } else {
      play('wrong'); clearInterval(timerId); quizArea.classList.add('hidden'); fruitGrid.classList.add('hidden'); guessArea.classList.add('hidden');
      submitGuess.disabled=true;
      Swal.fire({
        icon: 'error',
        title: 'Game Over!',
        html: `<p>Wrong answer! The fruit was <strong>${fruitNumbers[activeFruitIndex]}</strong>.</p><p>Your final score: <strong>${score}</strong> points</p>`,
        allowOutsideClick: false,
        confirmButtonText: 'Play Again',
        customClass: { popup: 'fruit-gameover-popup', title: 'fruit-gameover-title', confirmButton: 'fruit-restart-btn' },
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

  async function checkRoundComplete(){
    if(guessedFruits.length===fruitNumbers.length){
      clearInterval(timerId); play('win'); confetti({particleCount:100,spread:70,origin:{y:0.6}});
      unlockAchievement('round_clear');
      if(totalGuesses===correctGuesses) unlockAchievement('perfect_round');
      const types=['reveal','double_guess','freeze']; const type=types[Math.floor(Math.random()*3)]; powerUps[type]++; updatePowerups();
      await saveHighScore(score);
      setTimeout(()=>{ currentRound++; roundLabel.textContent=currentRound; generateGrid(currentRound); },1500);
    }
  }

  /* ------------------- ACHIEVEMENTS ------------------- */
  const achievementDefs = {
    first_guess: { name: "First Guess", desc: "Make your first correct guess" },
    combo_king: { name: "Combo King", desc: "Reach a 5x combo" },
    quiz_master: { name: "Quiz Master", desc: "Solve a Banana Quiz" },
    round_clear: { name: "Round Survivor", desc: "Complete a round" },
    perfect_round: { name: "Flawless", desc: "No wrong guesses in a round" }
  };
  let unlockedAchievements = {};

  async function loadAchievements() {
    const res = await fetch("achievements.php?action=get");
    const data = await res.json();
    unlockedAchievements = {}; data.forEach(id => unlockedAchievements[id]=true);
    achievementsList.innerHTML='';
    Object.keys(achievementDefs).forEach(id=>{
      const d=document.createElement('div'); d.dataset.achievementId=id;
      d.textContent=`${achievementDefs[id].name}: ${achievementDefs[id].desc}`;
      if(unlockedAchievements[id]) d.classList.add('unlocked');
      achievementsList.appendChild(d);
    });
  }
  async function unlockAchievement(id){
    if(unlockedAchievements[id]) return;
    unlockedAchievements[id]=true;
    await fetch("achievements.php?action=unlock",{method:"POST",headers:{"Content-Type":"application/x-www-form-urlencoded"},body:`id=${encodeURIComponent(id)}`});
    const popup=document.createElement('div'); popup.className='achievement-popup';
    popup.textContent=`${achievementDefs[id].name}! - ${achievementDefs[id].desc}`;
    document.body.appendChild(popup); requestAnimationFrame(()=>popup.classList.add('show'));
    setTimeout(()=>{popup.classList.remove('show'); setTimeout(()=>popup.remove(),500);},3000);
    const existing=achievementsList.querySelector(`[data-achievement-id="${id}"]`);
    if(existing) existing.classList.add('unlocked');
  }
  loadAchievements();

  async function fetchGlobalLeaderboard(){
    try{
      const r=await fetch('leaderboard.php?action=global',{credentials:'include'});
      const data=await r.json(); leaderboardList.innerHTML='';
      if(!data.length){ leaderboardList.innerHTML='<li>No scores yet!</li>'; return; }
      data.forEach((e,i)=>{ const li=document.createElement('li');
        li.textContent=`${i+1}. ${e.username} - ${e.score} points`;
        leaderboardList.appendChild(li);
      });
    }catch(e){console.error(e);}
  }
  async function saveHighScore(currentScore){
    try{
      await fetch('leaderboard.php?action=save',{method:'POST',credentials:'include',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`score=${encodeURIComponent(currentScore)}`});
      fetchGlobalLeaderboard(); fetchPersonalBest();
    }catch(e){console.error(e);}
  }
  async function fetchPersonalBest(){
    try{
      const r=await fetch('leaderboard.php?action=personal',{credentials:'include'});
      const d=await r.json();
      const el=document.getElementById('personal-best');
      if(!el){ const c=document.querySelector('.info-right'); const s=document.createElement('span'); s.id='personal-best'; s.style.marginLeft='12px'; c.appendChild(s); }
      document.getElementById('personal-best').textContent=`Best: ${d.personal}`;
    }catch(e){console.error(e);}
  }

  document.querySelectorAll('.tab').forEach(t=>t.onclick=()=>{
    document.querySelectorAll('.tab').forEach(x=>x.classList.remove('active')); t.classList.add('active');
    document.querySelectorAll('.tab-content').forEach(c=>c.classList.add('hidden'));
    document.getElementById(`${t.dataset.tab}-tab`).classList.remove('hidden');
  });

  soundToggleBtn.onclick=()=>{ soundEnabled=!soundEnabled; soundToggleBtn.textContent=`Sound ${soundEnabled?'On':'Off'}`; };

  /* ------------------- INIT ------------------- */
  <?php if (!isset($_SESSION['username'])): ?>
    localStorage.removeItem('fruit_powerups');
    localStorage.removeItem('fruit_achievements');
    powerUps = { reveal: 1, double_guess: 1, freeze: 1 };
    localStorage.setItem('fruit_powerups', JSON.stringify(powerUps));
  <?php else: ?>
    powerUps = JSON.parse(localStorage.getItem("fruit_powerups") || JSON.stringify({ reveal:1, double_guess:1, freeze:1 }));
  <?php endif; ?>

  roundLabel.textContent=currentRound; generateGrid(currentRound); updatePowerups(); loadAchievements();
  fetchGlobalLeaderboard(); fetchPersonalBest();
  soundToggleBtn.textContent=`Sound ${soundEnabled?'On':'Off'}`;

  /* ------------------- PARTICLES ------------------- */
  const particleCount=100;
  function createParticles(){
    document.querySelectorAll('.particle').forEach(p=>p.remove());
    for(let i=0;i<particleCount;i++){
      const p=document.createElement('div'); p.className='particle';
      p.style.left=`${Math.random()*100}vw`;
      p.style.width=p.style.height=`${3+Math.random()*3}px`;
      p.style.background=`rgba(0,198,255,${0.6+Math.random()*0.4})`;
      p.style.animationDuration=`${10+Math.random()*15}s`;
      p.style.animationDelay=`${Math.random()*5}s`;
      document.body.appendChild(p);
    }
  }
  createParticles();
// preloader
  const preloader = document.getElementById('preloader');
  if(preloader){
    const fill = preloader.querySelector('.preloader-fill');
    const totalTime = 3000;
    const start = performance.now();
    preloader.classList.remove('hidden');
    function step(now){
      const elapsed = now - start;
      const progress = Math.min(elapsed / totalTime, 1);
      if(fill) fill.style.width = (progress * 100) + '%';
      if(progress < 1) requestAnimationFrame(step);
      else { preloader.classList.add('hidden'); setTimeout(()=>preloader.remove(),500); }
    }
    requestAnimationFrame(step);
  }
});
</script>
</body>
</html>