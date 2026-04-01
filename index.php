<?php session_start(); ?>
<!-- SUGGESTIONS:
code organization: 
* move header outside main
* change <p> headers to <h1-3>
* move "controls" outside header
* change "game-panel" to main
* move "hud" outside main
* in "hud":
  - change span to <p>
  - wrap <strong> in <p> -->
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
    <!-- container div -->
    <div id="container">
      <!-- header and controls div -->
      <main class="app">
        <!-- header with three headings -->
        <header class="hero">
          <div>
            <a href="index.php"><p class="eyebrow">Professor Invaders </p></a>
            <h1>New Class every wave will you graduate</h1>
            <p class="subhead">
              Each wave ends with a boss Professor. Will you win ?? click restart to begin
            </p>
          </div>
          <div class="controls">
            <button id="restart" type="button">Restart</button>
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
        </header>
        <!-- game and hud div -->
        <section class="game-panel">
          <!-- game uses canvas/js -->
          <canvas id="gameCanvas" width="800" height="600" aria-label="Space invaders game"></canvas>
          <aside class="hud">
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
            <p class="hint">
              Arrow keys to move, space to shoot. Each wave ends with a Professor.
            </p>
          </aside>
        </section>
      </main>
    </div>
  </body>
</html>
