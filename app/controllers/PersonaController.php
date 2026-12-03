<?php
require_once __DIR__ . "/../models/Persona.php";
class PersonaController {
    public function index() {
        $personas=(new Persona())->getAll();
        require_once __DIR__ . "/../views/personas/index.php";
    }
    public function crear() {
        $error='';
        require_once __DIR__ . "/../views/personas/crear.php";
    }
    public function guardar() {
        $nombre=trim($_POST['nombre']??''); $apellido=trim($_POST['apellido']??'');
        $documento=trim($_POST['documento']??''); $correo=trim($_POST['correo']??''); $telefono=trim($_POST['telefono']??'');
        if($nombre===''||$apellido===''||$documento==='') { http_response_code(400); $error='Nombre, apellido y documento son obligatorios.'; require __DIR__ . "/../views/personas/crear.php"; return; }
        if($correo!==''&&!filter_var($correo,FILTER_VALIDATE_EMAIL)) { http_response_code(400); $error='El correo no tiene un formato válido.'; require __DIR__ . "/../views/personas/crear.php"; return; }
        try { (new Persona())->crear($nombre,$apellido,$documento,$correo,$telefono); header("Location: /personas"); exit; }
        catch(PDOException $e) { http_response_code(400); $error=$e->getCode()==='23000'?'Ya existe una persona con ese documento.':'No fue posible guardar la persona.'; require __DIR__ . "/../views/personas/crear.php"; }
    }
}