<?php
function displayPet($username, $column)
{
    $user = new User($username);

    return $user->loadPet($username, $column);
}