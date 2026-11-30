<?php

require_once __DIR__ . "/../models/Compra.php";

class CompraController
{
    public function index()
    {
        $compraModel = new Compra();
        $compras = $compraModel->getAll();
        require_once __DIR__ . "/../views/compras/index.php";
    }

    public function crear()
    {
        $compraModel = new Compra();
        $proveedores = $compraModel->getProveedores();
        $productos = $compraModel->getProductos();
        $error = null;
        require_once __DIR__ . "/../views/compras/crear.php";
    }

    public function guardar()
    {
        $idProveedor = filter_input(INPUT_POST, 'id_proveedor', FILTER_VALIDATE_INT);
        $fecha = $_POST['fecha'] ?? '';
        $productos = $_POST['productos'] ?? [];

        if (!$idProveedor || !$fecha || !is_array($productos)) {
            http_response_code(400);
            echo "Verifica el proveedor, la fecha y los productos.";
            return;
        }

        $detalles = [];
        foreach ($productos as $producto) {
            if (!is_array($producto)) {
                continue;
            }
            $detalles[] = [
                'id_producto' => $producto['id_producto'] ?? null,
                'cantidad' => $producto['cantidad'] ?? null,
                'precio_compra' => $producto['precio_compra'] ?? null
            ];
        }

        try {
            $compraModel = new Compra();
            $compraModel->guardar($idProveedor, $fecha, $detalles);
            header("Location: /compras");
            exit;
        } catch (Throwable $e) {
            http_response_code(400);
            $error = $e->getMessage();
            $compraModel = new Compra();
            $proveedores = $compraModel->getProveedores();
            $productos = $compraModel->getProductos();
            require __DIR__ . "/../views/compras/crear.php";
        }
    }

    public function detalle()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            http_response_code(400);
            echo "El ID de la compra no es válido.";
            return;
        }

        $compraModel = new Compra();
        $compra = $compraModel->getById($id);
        if (!$compra) {
            http_response_code(404);
            echo "Compra no encontrada.";
            return;
        }

        $detalles = $compraModel->getDetalles($id);
        require_once __DIR__ . "/../views/compras/detalle.php";
    }
}
