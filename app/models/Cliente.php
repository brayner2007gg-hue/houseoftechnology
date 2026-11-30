<?php

require_once __DIR__ . "/../../config/Database.php";

class Cliente
{
    private $connection;

    public function __construct()
    {
        try {
            $db = new Database();
            $this->connection = $db->conectar();
        } catch (PDOException $e) {
            echo "Error al conectar: " . $e->getMessage();
        }
    }

    public function getAll()
    {
        try {
            $sql = "SELECT id_cliente, id_usuario, direccion, telefono
                    FROM cliente
                    ORDER BY id_cliente DESC";

            $consulta = $this->connection->query($sql);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener los clientes: " . $e->getMessage();
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT id_cliente, id_usuario, direccion, telefono
                    FROM cliente
                    WHERE id_cliente = :id";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute([':id' => $id]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener el cliente: " . $e->getMessage();
            return false;
        }
    }

    public function guardar($id_usuario, $direccion, $telefono)
    {
        try {
            $sql = "INSERT INTO cliente (id_usuario, direccion, telefono)
                    VALUES (:id_usuario, :direccion, :telefono)";

            $consulta = $this->connection->prepare($sql);
            $consulta->bindValue(':id_usuario', $id_usuario, $id_usuario === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $consulta->bindValue(':direccion', $direccion);
            $consulta->bindValue(':telefono', $telefono);

            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el cliente: " . $e->getMessage();
            return false;
        }
    }

    public function actualizar($id, $id_usuario, $direccion, $telefono)
    {
        try {
            $sql = "UPDATE cliente
                    SET id_usuario = :id_usuario,
                        direccion = :direccion,
                        telefono = :telefono
                    WHERE id_cliente = :id";

            $consulta = $this->connection->prepare($sql);
            $consulta->bindValue(':id_usuario', $id_usuario, $id_usuario === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $consulta->bindValue(':direccion', $direccion);
            $consulta->bindValue(':telefono', $telefono);
            $consulta->bindValue(':id', $id, PDO::PARAM_INT);

            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar el cliente: " . $e->getMessage();
            return false;
        }
    }

    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM cliente WHERE id_cliente = :id";
            $consulta = $this->connection->prepare($sql);
            return $consulta->execute([':id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return 'relacionado';
            }

            echo "Error al eliminar el cliente: " . $e->getMessage();
            return false;
        }
    }
}
