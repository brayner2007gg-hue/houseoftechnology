<?php

$rutas = [

    "GET" => [
        "/" => ["HomeController", "index"],

        "/productos" => ["ProductoController", "index"],
        "/api/productos" => ["ProductoController", "listarJson"],
        "/productos/crear" => ["ProductoController", "crear"],
        "/productos/editar" => ["ProductoController", "editar"],
        "/productos/eliminar" => ["ProductoController", "eliminar"],

        "/personas" => ["PersonaController", "index"],
        "/personas/crear" => ["PersonaController", "crear"],
        "/usuarios" => ["UsuarioController", "index"],
        "/usuarios/crear" => ["UsuarioController", "crear"],
        "/usuarios/login" => ["UsuarioController", "login"],
        "/usuarios/cerrar-sesion" => ["UsuarioController", "cerrarSesion"],

        "/clientes" => ["ClienteController", "index"],
        "/clientes/crear" => ["ClienteController", "crear"],
        "/clientes/editar" => ["ClienteController", "editar"],

        "/proveedores" => ["ProveedorController", "index"],
        "/proveedores/crear" => ["ProveedorController", "crear"],
        "/proveedores/editar" => ["ProveedorController", "editar"],
        "/proveedores/eliminar" => ["ProveedorController", "eliminar"],

        "/ventas" => ["VentaController", "index"],
        "/ventas/crear" => ["VentaController", "crear"],
        "/ventas/editar" => ["VentaController", "editar"],

        "/compras" => ["CompraController", "index"],
        "/compras/crear" => ["CompraController", "crear"],
        "/compras/detalle" => ["CompraController", "detalle"],

        "/pedidos" => ["PedidoController", "index"],
        "/pedidos/crear" => ["PedidoController", "crear"],
        "/pedidos/detalle" => ["PedidoController", "detalle"]
    ],

    "POST" => [
        "/api/productos" => ["ProductoController", "guardarJson"],
        "/productos/crear" => ["ProductoController", "guardar"],
        "/productos/actualizar" => ["ProductoController", "actualizar"],

        "/personas/crear" => ["PersonaController", "guardar"],
        "/usuarios/crear" => ["UsuarioController", "guardar"],
        "/usuarios/login" => ["UsuarioController", "autenticar"],

        "/clientes/crear" => ["ClienteController", "guardar"],
        "/clientes/actualizar" => ["ClienteController", "actualizar"],
        "/clientes/eliminar" => ["ClienteController", "eliminar"],

        "/proveedores/crear" => ["ProveedorController", "guardar"],
        "/proveedores/actualizar" => ["ProveedorController", "actualizar"],

        "/ventas/crear" => ["VentaController", "guardar"],
        "/ventas/actualizar" => ["VentaController", "actualizar"],
        "/ventas/eliminar" => ["VentaController", "eliminar"],

        "/compras/crear" => ["CompraController", "guardar"],
        "/pedidos/crear" => ["PedidoController", "guardar"]
    ]

];

return $rutas;
