<?php
class Database {
    private $host = "localhost";       // MySQL server
    private $db_name = "class_schedule"; // Database name
    private $username = "root";        // MySQL username (default XAMPP)
    private $password = "";            // MySQL password (default XAMPP)
    private $conn;

    public function getConnection(){
        $this->conn = null;
        try{
            $this->conn = new PDO(
                "mysql:host=".$this->host.";dbname=".$this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception){
            echo "Connection error: " . $exception->getMessage();
            exit;
        }
        return $this->conn;
    }
}
?>
