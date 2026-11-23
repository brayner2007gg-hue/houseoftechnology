<?php

$productos = [
    [
        "id" => 1,
        "nombre" => "Mouse",
        "precio" => 35000,
        "stock" => 12,
        "disponibilidad" => true
    ],
    [
        "id" => 2,
        "nombre" => "Teclado",
        "precio" => 65000,
        "stock" => 8,
        "disponibilidad" => true
    ],
    [
        "id" => 3,
        "nombre" => "Monitor",
        "precio" => 780000,
        "stock" => 6,
        "disponibilidad" => true
    ]
];


$json = json_encode($productos);


echo $json;





$json = file_get_contents(__DIR__ . "/productos.json");


$productos = json_decode($json, true);



echo "<h2>Listado de productos</h2>";

foreach ($productos as $producto) {

    // 4. Mostrar el nombre y el precio
    echo "Nombre: " . $producto["nombre"] . "<br>";
    echo "Precio: $" . $producto["precio"] . "<br>";
    echo "<hr>";

}

// 5. Mostrar productos con precio superior a $100.000

echo "<h2>Productos con precio superior a $100.000</h2>";

foreach ($productos as $producto) {

    if ($producto["precio"] > 100000) {

        echo "Nombre: " . $producto["nombre"] . "<br>";
        echo "Precio: $" . $producto["precio"] . "<br>";
        echo "<hr>";

    }

}

?>


