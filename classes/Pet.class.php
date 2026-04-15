<?php



spl_autoload_register(function ($class) {
    require_once 'classes/' . $class . '.class.php';
});

class Pet
{
    private $name;
    private $hunger;
    private $happiness;
    private $hygiene;
    private PetBody $petBody;
    private $db;

    public function __construct($name, $petBody)
    {
        $this->name = $name;
        $this->hunger = 50;
        $this->happiness = 50;
        $this->hygiene = 50;
        $this->petBody = $petBody;

        try {
            $this->db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PW);
        } catch (PDOException $e) {
            echo "Verbindung fehlgeschlagen";
            die();
        }


    }

    public function getName()
    {
        return $this->name;
    }

    public function addPet($pet, $username)
    {
        $petBody = $pet->petBody;
        $stmt = $this->db->prepare("UPDATE user SET hasPet = 1 WHERE username = :username");
        $stmt->bindValue(":username", $username);
        $stmt->execute();
        print_r($stmt->errorInfo());
        $stmt = $this->db->prepare("INSERT INTO pet (name, owner, bodyType, bodyColour, eyesType, eyesColour, hunger, happiness, hygiene) VALUES (:name, :owner, :bodyType, :bodyColour, :eyesType, :eyesColour, :hunger, :happiness, :hygiene)");
        $stmt->bindValue(":hunger", $this->hunger);
        $stmt->bindValue(":happiness", $this->happiness);
        $stmt->bindValue(":hygiene", $this->hygiene);
        $stmt->bindValue(":bodyType", $petBody->bodyType);
        $stmt->bindValue(":bodyColour", $petBody->bodyColour);
        $stmt->bindValue(":eyesType", $petBody->eyesType);
        $stmt->bindValue(":eyesColour", $petBody->eyesColour);
        $stmt->bindValue(":name", $this->getName());
        $stmt->bindValue(":owner", $username);
        $stmt->execute();
        print_r($stmt->errorInfo());

    }

    public function savePet($happiness, $hunger, $hygiene, $username)
    {
        $stmt = $this->db->prepare("UPDATE pet SET happiness = :happiness, hunger = :hunger, hygiene = :hygiene WHERE owner = :owner");
        $stmt->bindValue(":happiness", $happiness);
        $stmt->bindValue(":hunger", $hunger);
        $stmt->bindValue(":hygiene", $hygiene);
        $stmt->bindValue(":owner", $username);
        $stmt->execute();
        print_r($stmt->errorInfo());

    }


}



