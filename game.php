<?php
session_start();

spl_autoload_register(function ($class) {
    include 'classes/' . $class . '.class.php';
});

include 'pet.inc.php';


?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Game</title>
    <link rel="stylesheet" href="game_style.css">
    <script src="script.js" defer></script>
</head>
<body>

<div class="textstuff stuff">
<div class="userstuff stuff">
    <div class="bro">Welcome, <?php echo $_SESSION['username'] ?>!</div>
    <div class="bro">
        <form action="action.php" method="POST">
            <input type="submit" name="Logout" value="Logout">
        </form>
    </div>

</div>

<div class="petstuff stuff">
    <div class="bro name">Name: <?= displayPet($_SESSION['username'], 'name') ?></div>
    <div class="bro">Hunger: <a id="hunger"><?= displayPet($_SESSION['username'], 'hunger') ?></a>%</div>
    <div class="bro happiness">Happiness: <a id="happiness"><?= displayPet($_SESSION['username'], 'happiness') ?></a>%</div>
    <div class="bro">Hygiene: <a id="hygiene"><?= displayPet($_SESSION['username'], 'hygiene') ?></a>%</div>
    <div class="action-area">
        <div id="actions">
            <button onclick="feedPet()">Feed</button>
            <button onclick="playWithPet()">Play</button>
            <button onclick="cleanPet()">Clean</button>
        </div>
    </div>
</div>






<div class="game-area">
    <div class="preview-area">
        <img src="pictures/body/<?php echo displayPet($_SESSION['username'], 'bodyType') ?>_
<?php echo displayPet($_SESSION['username'], 'bodyColour') ?>.png"
             alt="body preview" class="body-preview" id="body-preview">
        <img src="pictures/eyes/<?php echo displayPet($_SESSION['username'], 'eyesType') ?>_
<?php echo displayPet($_SESSION['username'], 'eyesColour') ?>.png"
             alt="eyes preview" class="eyes-preview" id="eyes-preview">
    </div>
</div>


</body>

