<?php

class DetalleCompra
{
    private $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function getByCompra($idCompra)
    {
        $sql = "SELECT dc.id_detalle_compra, dc.id_compra, dc.id_producto,
                       p.nombre AS producto_nombre, dc.cantidad, dc.precio_compra,
                       (dc.cantidad * dc.precio_compra) AS subtotal
                FROM detallecompra dc
                INNER JOIN producto p ON p.id_producto = dc.id_producto
                WHERE dc.id_compra = :id
                ORDER BY dc.id_detalle_compra";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $idCompra]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($idCompra, $idProducto, $cantidad, $precioCompra)
    {
        $sql = "INSERT INTO detallecompra (id_compra, id_producto, cantidad, precio_compra)
                VALUES (:compra, :producto, :cantidad, :precio)";
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([
            ':compra' => $idCompra,
            ':producto' => $idProducto,
            ':cantidad' => $cantidad,
            ':precio' => $precioCompra
        ]);
    }

    public function eliminarPorCompra($idCompra)
    {
        $stmt = $this->connection->prepare("DELETE FROM detallecompra WHERE id_compra = :id");
        return $stmt->execute([':id' => $idCompra]);
    }
}
