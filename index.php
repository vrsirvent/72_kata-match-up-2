<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Matching Card Game</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <script src="js/game.js"></script>
  <div class="wrapper">
    <h1>Card Game</h1>
    <p class="subtitle">Find the matching pairs</p>
    <table class="scoreboard">
      <thead>
        <tr>
          <th>Points</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="points" id="points">0</td>
          <td class="points" id="timer">0s</td>
        </tr>
      </tbody>
    </table>
    <table class="board">
      <tbody>
        <tr>  
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
        </tr>
        <tr>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
        </tr>
        <tr>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
        </tr>
        <tr>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
          <td><div class="card" onclick="flipCard(this)">
            <img class="face-down" src="img/0.png" alt="Card back">
            <img class="face-up"   src="img/1.png" alt="Card front">
          </div></td>
        </tr>
      </tbody>
    </table>
  </div>
</body>
</html>
