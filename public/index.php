<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../app/controllers/CategoriaController.php";
require_once __DIR__ . "/../app/controllers/ProveedorController.php";
require_once __DIR__ . "/../app/controllers/ProductoController.php";
require_once __DIR__ . "/../app/controllers/ClienteController.php";
require_once __DIR__ . "/../app/controllers/EspecificacionController.php";
require_once __DIR__ . "/../app/controllers/CompraController.php";
require_once __DIR__ . "/../app/controllers/PedidoController.php";
require_once __DIR__ . "/../app/controllers/PagoController.php";
require_once __DIR__ . "/../app/controllers/CarritoController.php";
require_once __DIR__ . "/../app/controllers/HomeController.php";
require_once __DIR__ . "/../app/controllers/PersonaController.php";
require_once __DIR__ . "/../app/controllers/UsuarioController.php";

$rutas = require_once dirname(__DIR__) . "/rutas/web.php";

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$ruta = parse_url($uri, PHP_URL_PATH);

$enrutamiento = $rutas[$method][$ruta] ?? null;

if ($enrutamiento != null) {
    $ncontrolador = $enrutamiento[0];
    $nMetodo = $enrutamiento[1];

    $controlador = new $ncontrolador();
    $controlador->$nMetodo();

} else {
    http_response_code(404);
    echo "Ruta no encontrada";
}

?>
