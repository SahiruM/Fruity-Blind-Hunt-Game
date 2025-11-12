<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      /* ===== HOME BUTTON STYLES ===== */
.home-button {
  font-family: 'Hauntmark Regular', sans-serif;
  color: #ffffff;
  background: rgba(255,255,255,0.15); /* glassy background */
  border: 1px solid rgba(255,255,255,0.25);
  border-radius: 20px;
  cursor: pointer;
  text-shadow: 0 0 6px rgba(255,255,255,0.2);
  letter-spacing: 2px;
  transition: all 0.3s ease;
  position: absolute;
  top: 2%;
  left: 2%;
  font-size: clamp(1rem, 1.2vw, 1.5rem);
  padding: clamp(4px, 0.6vw, 6px) clamp(10px, 1.5vw, 14px);
  overflow: hidden;
  z-index: 9999;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow: 0 8px 25px rgba(255,255,255,0.1);
}

/* Hover & Active States */
.home-button:hover {
  background: rgba(255,255,255,0.2);
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(255,255,255,0.2);
}

.home-button:active {
  transform: translateY(3px);
  box-shadow: inset 0 0 20px rgba(255,255,255,0.2);
}

/* Text vertical offset */
.home-button span {
  display: inline-block;
  transform: translateY(0px) !important;
  padding-right: 12px;
}

/* ===== TOP BUTTONS CONTAINER ===== */
.top-buttons {
  position: absolute;
  top: 2%;
  right: 2%;
  display: flex;
  gap: clamp(8px, 1vw, 15px);
  z-index: 9999;
}

/* ===== USER BUTTON (USERNAME) ===== */
.top-button {
  font-family: 'Hauntmark Regular', sans-serif;
  color: #ffffff;
  background: rgba(255,255,255,0.15);
  border: 1px solid rgba(255,255,255,0.25);
  border-radius: 20px;
  cursor: pointer;
  text-shadow: 0 0 6px rgba(255,255,255,0.2);
  letter-spacing: 2px;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: clamp(4px, 0.8vw, 6px) clamp(10px, 2vw, 18px);
  font-size: clamp(1rem, 1.2vw, 1.5rem);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow: 0 8px 25px rgba(255,255,255,0.1);
}

/* Hover & Active */
.top-button:hover {
  background: rgba(255,255,255,0.2);
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(255,255,255,0.2);
}

.top-button:active {
  transform: translateY(3px);
  box-shadow: inset 0 0 20px rgba(255,255,255,0.2);
}

/* Text vertical offset */
button.top-button span {
  display: inline-block;
  transform: translateY(0px) !important;
  padding-right: 12px;
}

/* ===== DROPDOWN ===== */
.dropdown {
  position: relative;
}

.dropdown-content {
  position: absolute;
  top: 150%; 
  right: 0;
  padding: 10px;
  border-radius: 10px;
  display: none;
  flex-direction: column;
  gap: 5px;
  min-width: 120px;
  z-index: 9999;
}

.dropdown-content.show {
  display: flex;
}

/* ===== LOGOUT BUTTON (LIKE HOME BUTTON) ===== */
.dropdown-content .home-button {
  font-family: 'Hauntmark Regular', sans-serif;
  color: #ffffff;
  background: rgba(255,255,255,0.15);
  border: 1px solid rgba(255,255,255,0.25);
  border-radius: 20px;
  cursor: pointer;
  text-shadow: 0 0 6px rgba(255,255,255,0.2);
  letter-spacing: 2px;
  transition: all 0.3s ease;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
  padding: 5px 10px;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow: 0 8px 25px rgba(255,255,255,0.1);
}

.dropdown-content .home-button:hover {
  background: rgba(255,255,255,0.2);
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(255,255,255,0.2);
}

.dropdown-content .home-button:active {
  transform: translateY(3px);
  box-shadow: inset 0 0 20px rgba(255,255,255,0.2);
}


    </style>
<body>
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
</script>
</body>
</html>