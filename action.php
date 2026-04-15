<?php
session_start();
require_once("config.inc.php");

//Login
if (isset($_POST['username1']) && isset($_POST['password'])) {
    login($_POST['username1'], $_POST['password']);
}

//Logout
if (isset($_POST['Logout'])) {
    logout($_POST['Logout']);
}

//Create Avatar
if (isset($_POST['characterCreate'])) {
    createPet($_POST['pet-name'], $_POST['body-type'], $_POST['body-colour'], $_POST['eye-style'], $_POST['eye-colour']);
}

//Feed Pet
if ($_POST['action'] === 'feed') {
    feedPet($_SESSION['username']);
}

//Play with Pet
if ($_POST['action'] === 'play') {
    playWithPet($_SESSION['username']);
}

//Clean Pet
if ($_POST['action'] === 'clean') {
    cleanPet($_SESSION['username']);
}

//Auto Stat Decay
if($_POST['action'] === 'loseStats') {
    loseStats($_SESSION['username']);
}