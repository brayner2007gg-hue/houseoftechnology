<?php
// La variable $productos llega desde HomeController.
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HouseTechnology | Tecnología para tu hogar</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
            background: #f3f6fb;
        }
        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 20px 7%;
            color: #fff;
            background: #14213d;
        }
        .marca { margin: 0; font-size: 24px; }
        .navegacion a {
            margin-left: 18px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
        .portada {
            padding: 65px 7%;
            color: #fff;
            background: linear-gradient(120deg, #14213d, #2457a7);
        }
        .portada h2 { margin: 0 0 12px; font-size: 38px; }
        .portada p { max-width: 620px; line-height: 1.6; }
        .contenedor { padding: 35px 7%; }
        .contenedor h2 { margin-top: 0; }
        .productos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .tarjeta {
            padding: 22px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .08);
        }
        .tarjeta h3 { margin-top: 0; color: #14213d; }
        .descripcion { min-height: 48px; color: #64748b; line-height: 1.5; }
        .precio { color: #176b45; font-size: 20px; font-weight: bold; }
        .categoria { color: #64748b; font-size: 13px; }
        .boton {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            border-radius: 7px;
            color: #fff;
            background: #2457a7;
            text-decoration: none;
        }
        .vacio {
            padding: 25px;
            border-radius: 10px;
            background: #fff;
        }
        footer {
            padding: 22px;
            color: #cbd5e1;
            text-align: center;
            background: #14213d;
        }
        @media (max-width: 600px) {
            .encabezado { align-items: flex-start; flex-direction: column; }
            .navegacion a { margin: 0 14px 0 0; }
            .portada h2 { font-size: 30px; }
        }
    </style>
</head>
<body>

<header class="encabezado">
    <h1 class="marca">HouseTechnology</h1>
    <nav class="navegacion">
        <a href="/">Inicio</a>
        <a href="/productos">Administrar productos</a>
    </nav>
</header>

<section class="portada">
    <h2>Tecnología para tu hogar</h2>
    <p>
        Descubre soluciones inteligentes, productos de seguridad, audio e
        iluminación para hacer tu hogar más cómodo y conectado.
    </p>
    <a class="boton" href="/productos">Ver productos</a>
</section>

<main class="contenedor">
    <h2>Nuestros productos</h2>

    <?php if (!empty($productos)): ?>
        <div class="productos">
            <?php foreach ($productos as $producto): ?>
                <article class="tarjeta">
                    <h3><?= htmlspecialchars($producto['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>

                    <p class="descripcion">
                        <?= htmlspecialchars($producto['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p class="precio">
                        $<?= number_format((float) ($producto['precio'] ?? 0), 0, ',', '.') ?>
                    </p>

                    <p class="categoria">
                        Categoría:
                        <?= htmlspecialchars($producto['categoria'] ?? 'Sin categoría', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p>
                        Disponibles: <?= (int) ($producto['stock'] ?? 0) ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="vacio">Todavía no hay productos registrados en la tienda.</p>
    <?php endif; ?>
</main>

<footer>
    HouseTechnology - Tecnología para tu hogar
</footer>

</body>
</html>
