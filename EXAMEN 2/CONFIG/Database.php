<?php
namespace CONFIG;
use PDO;
use PDOException;

// Estudiante: Manuel de Jesús Hurtado Peinado
class Database {
    private $host = "localhost";
    private $dbname = "phppdobd"; 
    private $username = "root";
    private $password = "";
    private $connection;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $this->connection = new PDO($dsn, $this->username, $this->password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage()); 
        }
    }

    public function getConnection() {
        return $this->connection; 
    }
}