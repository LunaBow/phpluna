<?php

require_once 'config.inc.php';

class User
{


    private $username;
    private $db;
    public function __construct($username)
    {
        $this->username = $username;

        try {
            $this->db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PW);
        } catch (PDOException $e) {
            echo "Verbindung fehlgeschlagen";
            die();
        }
    }

    public function loadPet($username, $column)
    {
        $allowedColumns = ['name', 'bodyType', 'bodyColour', 'eyesType', 'eyesColour', 'owner', 'hunger', 'happiness', 'hygiene']; // whitelist
        if (!in_array($column, $allowedColumns)) {
            throw new InvalidArgumentException("Invalid column name");
        }

        $stmt = $this->db->prepare(
            "SELECT $column FROM pet WHERE owner = :owner LIMIT 1"
        );
        $stmt->bindValue(":owner", $username);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    public function feedPet($username){
        $currentHunger = $this->loadPet($username, 'hunger');
        $newHunger = min(100, $currentHunger + 10); // Ensure hunger does not exceed 100

        $stmt = $this->db->prepare("UPDATE pet SET hunger = :hunger WHERE owner = :owner");
        $stmt->bindValue(":hunger", $newHunger);
        $stmt->bindValue(":owner", $username);
        $stmt->execute();

    }

    public function playWithPet($username){
        $currentHappiness = $this->loadPet($username, 'happiness');
        $newHappiness = min(100, $currentHappiness + 10); // Ensure happiness does not exceed 100

        $stmt = $this->db->prepare("UPDATE pet SET happiness = :happiness WHERE owner = :owner");
        $stmt->bindValue(":happiness", $newHappiness);
        $stmt->bindValue(":owner", $username);
        $stmt->execute();
    }

    public function cleanPet($username){
        $currentHygiene = $this->loadPet($username, 'hygiene');
        $newHygiene = min(100, $currentHygiene + 10); // Ensure hygiene does not exceed 100

        $stmt = $this->db->prepare("UPDATE pet SET hygiene = :hygiene WHERE owner = :owner");
        $stmt->bindValue(":hygiene", $newHygiene);
        $stmt->bindValue(":owner", $username);
        $stmt->execute();
    }

    public function loseStats($username){
        $currentHunger = $this->loadPet($username, 'hunger');
        $currentHappiness = $this->loadPet($username, 'happiness');
        $currentHygiene = $this->loadPet($username, 'hygiene');

        $newHunger = max(0, $currentHunger - 3); // Ensure hunger does not go below 0
        $newHappiness = max(0, $currentHappiness - 5); // Ensure happiness does not go below 0
        $newHygiene = max(0, $currentHygiene - 10); // Ensure hygiene does not go below 0

        $stmt = $this->db->prepare("UPDATE pet SET hunger = :hunger, happiness = :happiness, hygiene = :hygiene WHERE owner = :owner");
        $stmt->bindValue(":hunger", $newHunger);
        $stmt->bindValue(":happiness", $newHappiness);
        $stmt->bindValue(":hygiene", $newHygiene);
        $stmt->bindValue(":owner", $username);
        $stmt->execute();
    }


}