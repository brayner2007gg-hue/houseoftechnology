<?php

require_once __DIR__ . "/../models/Pedido.php";

class PedidoController
{
    public function index()
    {
        $pedidoModel = new Pedido();
        $pedidos = $pedidoModel->getAll();
        require_once __DIR__ . "/../views/pedidos/index.php";
    }

    public function crear()
    {
        $pedidoModel = new Pedido();
        $clientes = $pedidoModel->getClientes();
        $productos = $pedidoModel->getProductos();
        $error = null;
        require_once __DIR__ . "/../views/pedidos/crear.php";
    }

    public function guardar()
    {
        $idCliente = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
        $fecha = $_POST['fecha'] ?? '';
        $productosPost = $_POST['productos'] ?? [];

        if (!$idCliente || !$fecha || !is_array($productosPost)) {
            http_response_code(400);
            echo "Verifica el cliente, la fecha y los productos.";
            return;
        }

        try {
            $pedidoModel = new Pedido();
            $pedidoModel->guardar($idCliente, $fecha, $productosPost);
            header("Location: /pedidos");
            exit;
        } catch (Throwable $e) {
            http_response_code(400);
            $error = $e->getMessage();
            $pedidoModel = new Pedido();
            $clientes = $pedidoModel->getClientes();
            $productos = $pedidoModel->getProductos();
            require __DIR__ . "/../views/pedidos/crear.php";
        }
    }

    public function detalle()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            http_response_code(400);
            echo "El ID del pedido no es válido.";
            return;
        }

        $pedidoModel = new Pedido();
        $pedido = $pedidoModel->getById($id);
        if (!$pedido) {
            http_response_code(404);
            echo "Pedido no encontrado.";
            return;
        }
        $detalles = $pedidoModel->getDetalles($id);
        require_once __DIR__ . "/../views/pedidos/detalle.php";
    }
}
