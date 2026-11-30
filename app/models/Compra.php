<?php

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/DetalleCompra.php";

class Compra
{
    private $connection;

    public function __construct()
    {
        $db = new Database();
        $this->connection = $db->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT c.id_compra, c.id_proveedor, pr.nombre AS proveedor_nombre,
                       c.fecha, c.total,
                       COUNT(dc.id_detalle_compra) AS cantidad_lineas
                FROM compra c
                INNER JOIN proveedor pr ON pr.id_proveedor = c.id_proveedor
                LEFT JOIN detallecompra dc ON dc.id_compra = c.id_compra
                GROUP BY c.id_compra, c.id_proveedor, pr.nombre, c.fecha, c.total
                ORDER BY c.id_compra DESC";
        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT c.id_compra, c.id_proveedor, pr.nombre AS proveedor_nombre,
                       c.fecha, c.total
                FROM compra c
                INNER JOIN proveedor pr ON pr.id_proveedor = c.id_proveedor
                WHERE c.id_compra = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProveedores()
    {
        return $this->connection
            ->query("SELECT id_proveedor, nombre FROM proveedor ORDER BY nombre")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductos()
    {
        return $this->connection
            ->query("SELECT id_producto, nombre, precio, stock FROM producto ORDER BY nombre")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetalles($id)
    {
        $detalleModel = new DetalleCompra($this->connection);
        return $detalleModel->getByCompra($id);
    }

    public function guardar($idProveedor, $fecha, $detalles)
    {
        $this->connection->beginTransaction();
        try {
            $this->validarProveedor($idProveedor);
            $total = $this->calcularTotal($detalles);

            $stmt = $this->connection->prepare(
                "INSERT INTO compra (id_proveedor, fecha, total)
                 VALUES (:proveedor, :fecha, :total)"
            );
            $stmt->execute([
                ':proveedor' => $idProveedor,
                ':fecha' => $fecha,
                ':total' => $total
            ]);

            $idCompra = (int) $this->connection->lastInsertId();
            $this->guardarDetallesYActualizarStock($idCompra, $detalles);
            $this->connection->commit();
            return $idCompra;
        } catch (Throwable $e) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $e;
        }
    }

    public function actualizar($id, $idProveedor, $fecha, $detalles)
    {
        $this->connection->beginTransaction();
        try {
            $this->validarProveedor($idProveedor);
            $compra = $this->getById($id);
            if (!$compra) {
                throw new RuntimeException("La compra no existe.");
            }

            $detalleModel = new DetalleCompra($this->connection);
            $detallesAnteriores = $detalleModel->getByCompra($id);

            // Revertir primero el stock que había sumado la compra anterior.
            foreach ($detallesAnteriores as $detalle) {
                $this->modificarStock((int) $detalle['id_producto'], -(int) $detalle['cantidad']);
            }

            $detalleModel->eliminarPorCompra($id);
            $total = $this->calcularTotal($detalles);

            $stmt = $this->connection->prepare(
                "UPDATE compra SET id_proveedor = :proveedor, fecha = :fecha, total = :total
                 WHERE id_compra = :id"
            );
            $stmt->execute([
                ':proveedor' => $idProveedor,
                ':fecha' => $fecha,
                ':total' => $total,
                ':id' => $id
            ]);

            $this->guardarDetallesYActualizarStock($id, $detalles);
            $this->connection->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $e;
        }
    }

    public function eliminar($id)
    {
        $this->connection->beginTransaction();
        try {
            $compra = $this->getById($id);
            if (!$compra) {
                throw new RuntimeException("La compra no existe.");
            }

            $detalleModel = new DetalleCompra($this->connection);
            $detalles = $detalleModel->getByCompra($id);

            // Al eliminar una compra, descontamos del inventario lo que había ingresado.
            foreach ($detalles as $detalle) {
                $this->modificarStock((int) $detalle['id_producto'], -(int) $detalle['cantidad']);
            }

            $detalleModel->eliminarPorCompra($id);
            $stmt = $this->connection->prepare("DELETE FROM compra WHERE id_compra = :id");
            $stmt->execute([':id' => $id]);

            $this->connection->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $e;
        }
    }

    private function validarProveedor($idProveedor)
    {
        $stmt = $this->connection->prepare(
            "SELECT COUNT(*) FROM proveedor WHERE id_proveedor = :id"
        );
        $stmt->execute([':id' => $idProveedor]);
        if (!(int) $stmt->fetchColumn()) {
            throw new InvalidArgumentException("Selecciona un proveedor válido.");
        }
    }

    private function calcularTotal($detalles)
    {
        if (!is_array($detalles) || count($detalles) === 0) {
            throw new InvalidArgumentException("Agrega al menos un producto a la compra.");
        }

        $total = 0;
        foreach ($detalles as $detalle) {
            $producto = filter_var($detalle['id_producto'] ?? null, FILTER_VALIDATE_INT);
            $cantidad = filter_var($detalle['cantidad'] ?? null, FILTER_VALIDATE_INT);
            $precio = filter_var($detalle['precio_compra'] ?? null, FILTER_VALIDATE_FLOAT);

            if (!$producto || !$cantidad || $cantidad < 1 || $precio === false || $precio < 0) {
                throw new InvalidArgumentException("Revisa los productos, cantidades y precios de compra.");
            }
            $total += $cantidad * $precio;
        }
        return $total;
    }

    private function guardarDetallesYActualizarStock($idCompra, $detalles)
    {
        $detalleModel = new DetalleCompra($this->connection);
        foreach ($detalles as $detalle) {
            $idProducto = (int) $detalle['id_producto'];
            $cantidad = (int) $detalle['cantidad'];
            $precio = (float) $detalle['precio_compra'];

            $detalleModel->guardar($idCompra, $idProducto, $cantidad, $precio);
            $this->modificarStock($idProducto, $cantidad);
        }
    }

    private function modificarStock($idProducto, $cantidad)
    {
        $stmt = $this->connection->prepare(
            "UPDATE producto SET stock = stock + :cantidad WHERE id_producto = :id"
        );
        $stmt->execute([':cantidad' => $cantidad, ':id' => $idProducto]);
        if ($stmt->rowCount() === 0) {
            $check = $this->connection->prepare("SELECT COUNT(*) FROM producto WHERE id_producto = :id");
            $check->execute([':id' => $idProducto]);
            if (!(int) $check->fetchColumn()) {
                throw new InvalidArgumentException("Uno de los productos seleccionados no existe.");
            }
        }

        $stmt = $this->connection->prepare("SELECT stock FROM producto WHERE id_producto = :id");
        $stmt->execute([':id' => $idProducto]);
        if ((int) $stmt->fetchColumn() < 0) {
            throw new RuntimeException("No se puede eliminar o modificar la compra: el stock resultaría negativo.");
        }
    }
}
