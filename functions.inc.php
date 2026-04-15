<?php


spl_autoload_register(function ($class) {
    include 'classes/' . $class . '.class.php';
});

function login($username, $password)
{
    $Auth = new Auth();

    if (isset($_POST["action"]) && $_POST["action"] == "login") {
        $allowed = $Auth->checkLogin($username, $password);
        if ($allowed) {
            $_SESSION["allowed"] = true;
            $_SESSION["username"] = $username;

            if($_SESSION['hasPet'] == false){
                header('Location: characterCreation.php');
                exit();
            }


            header('Location: game.php');
        } else {
            $_SESSION["allowed"] = false;
            header('Location: index.php?error=1');
        }
    }

    if (isset($_POST["action"]) && $_POST["action"] == "register") {
        if (!($username) || !$password) {
            header('Location: index.php?error=2');
        } else {
            $Auth->register($username, $password);
            header('Location: index.php?registered=1');
        }
    }
    echo "Ungültige Aktion.";
}

function logout($logout)
{
    if (isset($logout)) {
        $_SESSION["allowed"] = false;
        session_destroy();
        header('Location: index.php');
    }
}
function createPet($petName, $bodyType, $bodyColour, $eyeStyle, $eyeColour)
{
    $petBody = new PetBody($petName, $bodyType, $bodyColour, $eyeStyle, $eyeColour);
    $pet = new Pet($petName, $petBody);
    $pet->addPet($pet, $_SESSION['username']);
    header('Location: game.php');

}

function feedPet($username)
{
    $user = new User($username);
    $user->feedPet($username);
}

function playWithPet($username)
{
    $user = new User($username);
    $user->playWithPet($username);
}

function cleanPet($username)
{
    $user = new User($username);
    $user->cleanPet($username);
}

function loseStats($username)
{
    $user = new User($username);
    $user->loseStats($username);
}

