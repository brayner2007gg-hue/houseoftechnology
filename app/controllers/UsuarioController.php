<?php
require_once __DIR__ . "/../models/Usuario.php";

class UsuarioController {
    public function index() {
        $usuarios = (new Usuario())->getAll();
        require_once __DIR__ . "/../views/usuarios/index.php";
    }

    public function crear() {
        $personas = (new Usuario())->getPersonasDisponibles();
        $error = '';
        require_once __DIR__ . "/../views/usuarios/crear.php";
    }

    public function guardar() {
        $idPersona = filter_var($_POST['id_persona'] ?? '', FILTER_VALIDATE_INT);
        $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        if (!$idPersona || $nombreUsuario === '' || strlen($nombreUsuario) > 50 || strlen($contrasena) < 8) {
            http_response_code(400);
            $error = 'Selecciona una persona, escribe un usuario (máximo 50 caracteres) y una contraseña de mínimo 8 caracteres.';
            $personas = (new Usuario())->getPersonasDisponibles();
            require __DIR__ . "/../views/usuarios/crear.php";
            return;
        }

        try {
            (new Usuario())->crear($idPersona, $nombreUsuario, $contrasena);
            header("Location: /usuarios");
            exit;
        } catch (PDOException $e) {
            http_response_code(400);
            $error = $e->getCode() === '23000'
                ? 'Ese usuario ya existe o la persona ya tiene cuenta.'
                : 'No fue posible crear el usuario.';
            $personas = (new Usuario())->getPersonasDisponibles();
            require __DIR__ . "/../views/usuarios/crear.php";
        }
    }

    public function login() {
        $error = '';
        require_once __DIR__ . "/../views/usuarios/login.php";
    }

    public function autenticar() {
        $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        if ($nombreUsuario === '' || $contrasena === '') {
            $error = 'Escribe tu nombre de usuario y contraseña.';
            require __DIR__ . "/../views/usuarios/login.php";
            return;
        }

        $usuario = (new Usuario())->autenticar($nombreUsuario, $contrasena);

        if ($usuario === false) {
            http_response_code(401);
            $error = 'Usuario o contraseña incorrectos, o cuenta inactiva.';
            require __DIR__ . "/../views/usuarios/login.php";
            return;
        }

        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        header("Location: /");
        exit;
    }

    public function cerrarSesion() {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }

        session_destroy();
        header("Location: /");
        exit;
    }
}
