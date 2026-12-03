<?php
require_once __DIR__ . "/../../config/Database.php";

class Usuario {
    private $connection;

    public function __construct() {
        $db = new Database();
        $this->connection = $db->conectar();
    }

    public function getAll() {
        $sql = "SELECT u.id_usuario,u.nombre_usuario,u.activo,u.creado_en,p.nombre,p.apellido,p.documento
                FROM usuarios u INNER JOIN personas p ON p.id=u.id_persona
                ORDER BY u.id_usuario DESC";
        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPersonasDisponibles() {
        $sql = "SELECT p.id,p.nombre,p.apellido,p.documento FROM personas p
                WHERE NOT EXISTS (SELECT 1 FROM usuarios u WHERE u.id_persona=p.id)
                ORDER BY p.apellido,p.nombre";
        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($idPersona, $nombreUsuario, $contrasena) {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $this->connection->prepare(
            "INSERT INTO usuarios (id_persona,nombre_usuario,password_hash) VALUES (?,?,?)"
        );
        return $stmt->execute([$idPersona, $nombreUsuario, $hash]);
    }

    public function autenticar($nombreUsuario, $contrasena) {
        $stmt = $this->connection->prepare(
            "SELECT id_usuario, nombre_usuario, password_hash, activo
             FROM usuarios
             WHERE nombre_usuario = ?
             LIMIT 1"
        );
        $stmt->execute([$nombreUsuario]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario || !(int)$usuario["activo"] ||
            !password_verify($contrasena, $usuario["password_hash"])) {
            return false;
        }

        return [
            "id_usuario" => (int)$usuario["id_usuario"],
            "nombre_usuario" => $usuario["nombre_usuario"]
        ];
    }
}
