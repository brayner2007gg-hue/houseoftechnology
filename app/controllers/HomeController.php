<?php

require_once __DIR__ . "/../models/Producto.php";

class HomeController
{
    public function index()
    {
        // Consultar los productos registrados en la base de datos.
        $productoModel = new Producto();
        $productos = $productoModel->getAll();

        // Cargar la vista principal de HouseTechnology.
        require_once __DIR__ . "/../views/home.php";
    }
}
