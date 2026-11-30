<?php

require_once __DIR__ . "/../../config/Database.php";

class Pedido
{
    private $connection;

    public function __construct()
    {
        $db = new Database();
        $this->connection = $db->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT p.id_pedido, p.id_cliente, c.direccion AS cliente,
                       p.fecha, p.total, p.estado,
                       COUNT(DISTINCT dp.id_producto) AS cantidad_productos
                FROM pedido p
                INNER JOIN cliente c ON c.id_cliente = p.id_cliente
                LEFT JOIN detallepedido dp ON dp.id_pedido = p.id_pedido
                GROUP BY p.id_pedido, p.id_cliente, c.direccion, p.fecha, p.total, p.estado
                ORDER BY p.id_pedido DESC";
        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClientes()
    {
        $sql = "SELECT id_cliente, direccion, telefono FROM cliente ORDER BY id_cliente DESC";
        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductos()
    {
        $sql = "SELECT id_producto, nombre, precio, stock FROM producto WHERE stock > 0 ORDER BY nombre";
        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT p.id_pedido, p.id_cliente, c.direccion AS cliente,
                       c.telefono, p.fecha, p.total, p.estado
                FROM pedido p
                INNER JOIN cliente c ON c.id_cliente = p.id_cliente
                WHERE p.id_pedido = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDetalles($id)
    {
        $sql = "SELECT pr.nombre AS producto_nombre, dp.cantidad,
                       dp.precio_unitario, (dp.cantidad * dp.precio_unitario) AS subtotal
                FROM detallepedido dp
                INNER JOIN producto pr ON pr.id_producto = dp.id_producto
                WHERE dp.id_pedido = :id
                ORDER BY pr.nombre";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($idCliente, $fecha, $detalles)
    {
        if (empty($detalles)) {
            throw new InvalidArgumentException("Agrega al menos un producto al pedido.");
        }

        $this->connection->beginTransaction();
        try {
            $cliente = $this->connection->prepare("SELECT id_cliente FROM cliente WHERE id_cliente = :id");
            $cliente->execute([':id' => $idCliente]);
            if (!$cliente->fetch(PDO::FETCH_ASSOC)) {
                throw new RuntimeException("El cliente seleccionado no existe.");
            }

            $total = 0;
            $lineas = [];
            $consultaProducto = $this->connection->prepare(
                "SELECT nombre, stock, precio FROM producto WHERE id_producto = :id FOR UPDATE"
            );

            foreach ($detalles as $detalle) {
                $idProducto = filter_var($detalle['id_producto'] ?? null, FILTER_VALIDATE_INT);
                $cantidad = filter_var($detalle['cantidad'] ?? null, FILTER_VALIDATE_INT);
                if (!$idProducto || !$cantidad || $cantidad < 1) {
                    throw new InvalidArgumentException("Verifica los productos y sus cantidades.");
                }

                $consultaProducto->execute([':id' => $idProducto]);
                $producto = $consultaProducto->fetch(PDO::FETCH_ASSOC);
                if (!$producto) {
                    throw new RuntimeException("Uno de los productos seleccionados no existe.");
                }
                if ((int) $producto['stock'] < $cantidad) {
                    throw new RuntimeException("Stock insuficiente para " . $producto['nombre'] . ". Disponible: " . (int) $producto['stock'] . ".");
                }

                $precio = (float) $producto['precio'];
                $subtotal = $precio * $cantidad;
                $total += $subtotal;
                $lineas[] = ['id_producto' => $idProducto, 'cantidad' => $cantidad, 'precio' => $precio];
            }

            $insertPedido = $this->connection->prepare(
                "INSERT INTO pedido (id_cliente, fecha, total, estado)
                 VALUES (:cliente, :fecha, :total, 'Pendiente')"
            );
            $insertPedido->execute([
                ':cliente' => $idCliente,
                ':fecha' => $fecha,
                ':total' => $total
            ]);
            $idPedido = (int) $this->connection->lastInsertId();

            $insertDetalle = $this->connection->prepare(
                "INSERT INTO detallepedido (id_pedido, id_producto, cantidad, precio_unitario)
                 VALUES (:pedido, :producto, :cantidad, :precio)"
            );
            $actualizarStock = $this->connection->prepare(
                "UPDATE producto SET stock = stock - :cantidad WHERE id_producto = :producto AND stock >= :cantidad"
            );

            foreach ($lineas as $linea) {
                $actualizarStock->execute([
                    ':cantidad' => $linea['cantidad'],
                    ':producto' => $linea['id_producto']
                ]);
                if ($actualizarStock->rowCount() !== 1) {
                    throw new RuntimeException("No fue posible actualizar el inventario. Verifica el stock disponible.");
                }
                $insertDetalle->execute([
                    ':pedido' => $idPedido,
                    ':producto' => $linea['id_producto'],
                    ':cantidad' => $linea['cantidad'],
                    ':precio' => $linea['precio']
                ]);
            }

            $this->connection->commit();
            return $idPedido;
        } catch (Throwable $e) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $e;
        }
    }
}
