<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professor Invaders</title>
    <link rel="stylesheet" href="styles.css">
    <!-- CHANGE: added Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/7171ae1460.js" crossorigin="anonymous"></script>
    <!-- CHANGE: moved .js here and added defer -->
    <script src="game.js" defer></script>
  </head>
  <body>
      <!-- header and controls div -->
      <main class="app">
        <!-- header with three headings -->
          <header id="titleScreen" class="hero" aria-live="polite">
          <div>
            <p class="eyebrow">Professor Invaders </p>
            <h1>New Class Every Wave — Will You Graduate?</h1>
            <p class="subhead">
              Each wave ends with a boss Professor. Press Play to begin.
            </p>
          </div>
          <div class="controls">
            <button id="playButton" type="button">Play</button>
          </div>
        </header>
        <!-- game and hud div -->
        <section id="gameScreen" class="game-panel hidden">
          <!-- game uses canvas/js -->
          <canvas id="gameCanvas" width="800" height="600" aria-label="Space invaders game"></canvas>
          <aside class="hud">
            <div class="stat">
              <a href="index.php"><p class="eyebrow"  id="title">Professor Invaders </p></a>
              <ul id="login">
                <li><i class="fas fa-user"></i>
                <?php 
                if(isset($_SESSION['user'])) {
                  echo $_SESSION['user'];
                } else {
                  echo "Guest";
                } 
                ?>
                </li>
                <li>
                <?php 
                if (isset($_SESSION['user'])) {
                  echo "<a href='logout.php'>Logout</a>";
                } else {
                  echo "<a href='login.php'>Login</a>";
                } 
                ?></li>
              </ul> 
            </div>
            <div class="stat">
              <span>Score</span>
              <strong id="score">0</strong>
            </div>
            <!-- health bar uses css transition -->
            <div class="stat">
              <span>Health</span>
              <div class="health-bar">
                <span id="healthFill" class="health-fill"></span>
              </div>
            </div>
            <div class="stat">
              <span>Lives</span>
              <strong id="lives">3</strong>
            </div>
            <div class="stat">
              <span>Wave</span>
              <strong id="wave">1</strong>
            </div>
            <button id="restart" type="button">Restart</button>
            <p class="hint">
              Arrow keys to move, space to shoot. Each wave ends with a Professor.
            </p>
          </aside>
        </section>
      </main>
  </body>
</html>
