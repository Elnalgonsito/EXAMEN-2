<?php
namespace CONTROLLERS;
use CONFIG\Database;
use MODELS\Producto;
use PDO;

// Estudiante: Manuel de Jesús Hurtado Peinado
class ProductoController {
    private $connection;

    public function __construct() {
        $database = new Database();
        $this->connection = $database->getConnection(); 
    }

    public function listar() {
        $sql = "SELECT * FROM productos ORDER BY id DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(); 
    }

    // Método solicitado para la búsqueda
    public function buscar($termino) {
        $sql = "SELECT * FROM productos WHERE nombre LIKE :termino OR descripcion LIKE :termino ORDER BY id DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':termino', '%' . $termino . '%'); 
        $stmt->execute();
        return $stmt->fetchAll(); 
    }
}