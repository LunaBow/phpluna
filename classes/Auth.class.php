<?php


spl_autoload_register(function ($class) {
    require_once str_replace('\\', '/', $class) . '.class.php';
});
class Auth
{
    private $db;
    private $userlist = array();

    function __construct()
    {
        try {
            $this->db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PW);
        } catch (PDOException $e) {
            echo "Verbindung fehlgeschlagen";
            die();
        }
    }

    public function checklogin($username, $password)
    {
        $this->userlist = $this->getAll();

        foreach ($this->userlist as $user) {
            if ($user['username'] == $username && $user['password'] == md5($password)) {
                $_SESSION['is'] = $user['isadmin'];
                $_SESSION['hasPet'] = $user['hasPet'];
                return true;
            }
        }
        return false;
    }

    private function getAll()
    {

        $stmt = $this->db->prepare("SELECT * FROM user");
        $stmt->execute();
        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function register($username, $password)
    {
        $users [] = $this->getAll();
        if(in_array($username, array_column($users[0], 'username'))){
            header('Location: index.php?error=4');
            exit();
        }
        $stmt = $this->db->prepare("INSERT INTO user (isadmin,username,password,hasPet) VALUES (:isadmin,:username,:password, :hasPet)");
        $stmt->bindValue(":isadmin", 0);
        $stmt->bindValue(":username", $username);
        $stmt->bindValue(":password", md5($password));
        $stmt->bindValue(":hasPet", 0);
        $stmt->execute();
        print_r($stmt->errorInfo());
    }



}