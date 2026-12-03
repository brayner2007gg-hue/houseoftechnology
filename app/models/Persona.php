<?php
require_once __DIR__ . "/../../config/Database.php";
class Persona {
    private $connection;
    public function __construct() { $db = new Database(); $this->connection = $db->conectar(); }
    public function getAll() {
        return $this->connection->query("SELECT id,nombre,apellido,documento,correo,telefono FROM personas ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function crear($nombre,$apellido,$documento,$correo,$telefono) {
        $sql="INSERT INTO personas (nombre,apellido,documento,correo,telefono) VALUES (?,?,?,?,?)";
        $stmt=$this->connection->prepare($sql);
        return $stmt->execute([$nombre,$apellido,$documento,$correo ?: null,$telefono ?: null]);
    }
}