<?php
session_start();
require 'connection.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fruity Blind Hunt</title>
  <link rel="stylesheet" href="css/indexStyles.css">

</head>
<body>
<audio id="bg-music" src="css/assets/index-bg-music.mp3" loop></audio>

  <!-- CENTERED GAME CONTAINER -->
  <div class="game-container">
    <div class="game-title">
      <span style="font-size: 4rem;">Fruity</span>
      <span style="font-size: 4rem;">Blind</span>
      <span style="font-size: 2.3rem;"><br>Hunt</span>
    </div>


  <a href="gameswitch.php" class="button play-button float"><span>PLAY</span></a>
  </div>

<?php include 'navbar.php'; ?>
  <button id="music-toggle"
  style="
    position: fixed;
    bottom: 2%;
    left: 2%;
    background: transparent;
    border: none;
    padding: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
  ">
  <img id="music-icon"
       src="css\assets\unmute.png"
       alt="Music Toggle"
       style="
         width: 50px;
         height: 50px;
         filter: brightness(0) invert(1);
         transition: transform 0.2s ease;
       "
       onmouseover="this.style.transform='scale(1.2)'"
       onmouseout="this.style.transform='scale(1)'">
</button>
  <script src="scripts/indexscipt.js"></script>
</body>
</html>