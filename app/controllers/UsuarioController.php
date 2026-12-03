<?php
require_once __DIR__ . "/../models/Usuario.php";
class UsuarioController {
    public function index() {
        $usuarios=(new Usuario())->getAll();
        require_once __DIR__ . "/../views/usuarios/index.php";
    }
    public function crear() {
        $personas=(new Usuario())->getPersonasDisponibles(); $error='';
        require_once __DIR__ . "/../views/usuarios/crear.php";
    }
    public function guardar() {
        $idPersona=filter_var($_POST['id_persona']??'',FILTER_VALIDATE_INT);
        $nombreUsuario=trim($_POST['nombre_usuario']??''); $contrasena=$_POST['contrasena']??'';
        if(!$idPersona||$nombreUsuario===''||strlen($nombreUsuario)>50||strlen($contrasena)<8) {
            http_response_code(400); $error='Selecciona una persona, escribe un usuario (máximo 50 caracteres) y una contraseña de mínimo 8 caracteres.';
            $personas=(new Usuario())->getPersonasDisponibles(); require __DIR__ . "/../views/usuarios/crear.php"; return;
        }
        try { (new Usuario())->crear($idPersona,$nombreUsuario,$contrasena); header("Location: /usuarios"); exit; }
        catch(PDOException $e) {
            http_response_code(400); $error=$e->getCode()==='23000'?'Ese usuario ya existe o la persona ya tiene cuenta.':'No fue posible crear el usuario.';
            $personas=(new Usuario())->getPersonasDisponibles(); require __DIR__ . "/../views/usuarios/crear.php";
        }
    }
}