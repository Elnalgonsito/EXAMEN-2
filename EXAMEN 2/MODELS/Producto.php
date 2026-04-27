<?php
namespace EXAMEN2\Models;

// Estudiante: Manuel de Jesús Hurtado Peinado
class Producto {
    private $id, $nombre, $descripcion, $existencia, $precio;

    public function __construct($id = null, $nombre = "", $descripcion = "", $existencia = 0, $precio = 0.00) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->existencia = $existencia;
        $this->precio = $precio;
    }

    // Getters y Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getDescripcion() { return $this->descripcion; }
    public function setDescripcion($desc) { $this->descripcion = $desc; }
    public function getExistencia() { return $this->existencia; }
    public function setExistencia($ex) { $this->existencia = $ex; }
    public function getPrecio() { return $this->precio; }
    public function setPrecio($pr) { $this->precio = $pr; }
}