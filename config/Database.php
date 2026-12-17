<?php



class Database{

private $host = "mysql-jihenmah.alwaysdata.net";
    private $dbname = "jihenmah_saveurs";
    private $username = "jihenmah";
    private $password = "0745476033";

public function connect(){
    try{
        $pdo = new PDO(
            "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
            $this->username,
            $this->password
        );

        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        return $pdo;

    }catch(PDOException $e){

    die("Erreur connexion :" . $e->getMessage());

    }
}

}
?>