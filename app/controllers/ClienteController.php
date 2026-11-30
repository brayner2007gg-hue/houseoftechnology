<?php

require_once __DIR__ . "/../models/Cliente.php";

class ClienteController
{
    public function index()
    {
        $clienteModel = new Cliente();
        $clientes = $clienteModel->getAll();

        require_once __DIR__ . "/../views/clientes/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/clientes/crear.php";
    }

    public function guardar()
    {
        $id_usuario = isset($_POST['id_usuario']) && $_POST['id_usuario'] !== ''
            ? filter_var($_POST['id_usuario'], FILTER_VALIDATE_INT)
            : null;

        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($direccion === '' || $telefono === '' || (isset($_POST['id_usuario']) && $_POST['id_usuario'] !== '' && $id_usuario === false)) {
            http_response_code(400);
            echo "Verifica los datos del formulario.";
            return;
        }

        $clienteModel = new Cliente();
        if ($clienteModel->guardar($id_usuario, $direccion, $telefono)) {
            header("Location: /clientes");
            exit;
        }

        http_response_code(500);
        echo "No fue posible guardar el cliente. Verifica que el ID de usuario exista o déjalo vacío.";
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            echo "El ID del cliente no es válido.";
            return;
        }

        $clienteModel = new Cliente();
        $cliente = $clienteModel->getById($id);

        if (!$cliente) {
            http_response_code(404);
            echo "Cliente no encontrado.";
            return;
        }

        require_once __DIR__ . "/../views/clientes/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $id_usuario = isset($_POST['id_usuario']) && $_POST['id_usuario'] !== ''
            ? filter_var($_POST['id_usuario'], FILTER_VALIDATE_INT)
            : null;

        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if (!$id || $direccion === '' || $telefono === '' || (isset($_POST['id_usuario']) && $_POST['id_usuario'] !== '' && $id_usuario === false)) {
            http_response_code(400);
            echo "Verifica los datos del formulario.";
            return;
        }

        $clienteModel = new Cliente();
        if ($clienteModel->actualizar($id, $id_usuario, $direccion, $telefono)) {
            header("Location: /clientes");
            exit;
        }

        http_response_code(500);
        echo "No fue posible actualizar el cliente. Verifica que el ID de usuario exista o déjalo vacío.";
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            echo "El ID del cliente no es válido.";
            return;
        }

        $clienteModel = new Cliente();
        $resultado = $clienteModel->eliminar($id);

        if ($resultado === true) {
            header("Location: /clientes");
            exit;
        }

        if ($resultado === 'relacionado') {
            http_response_code(409);
            echo "No se puede eliminar este cliente porque tiene pedidos, carritos u otros registros relacionados.";
            return;
        }

        http_response_code(500);
        echo "No fue posible eliminar el cliente.";
    }
}
