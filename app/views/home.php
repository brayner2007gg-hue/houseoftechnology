<?php
// La variable $productos llega desde HomeController.
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HouseTechnology | Tecnología para tu hogar</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">HouseTechnology</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Mostrar navegación">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/productos">Administrar productos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sección principal -->
    <header class="bg-primary text-white py-5">
        <div class="container py-3">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold">Tecnología para tu hogar</h1>
                    <p class="lead mb-4">
                        Descubre soluciones inteligentes, productos de seguridad,
                        audio e iluminación para hacer tu hogar más cómodo y conectado.
                    </p>
                    <a class="btn btn-light btn-lg text-primary fw-semibold" href="/productos">
                        Ver productos
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Productos destacados -->
    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h2 class="h3 fw-bold mb-0">Nuestros productos</h2>
            <a href="/productos" class="btn btn-outline-primary">Administrar productos</a>
        </div>

        <?php if (!empty($productos)): ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($productos as $producto): ?>
                    <div class="col">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h3 class="card-title h5 fw-bold">
                                    <?= htmlspecialchars($producto['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                                <p class="card-text text-secondary">
                                    <?= htmlspecialchars($producto['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <p class="fs-5 fw-bold text-success mb-2">
                                    $<?= number_format((float) ($producto['precio'] ?? 0), 0, ',', '.') ?>
                                </p>

                                <p class="small text-secondary mb-2">
                                    Categoría:
                                    <?= htmlspecialchars($producto['categoria'] ?? 'Sin categoría', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <p class="mb-0 mt-auto">
                                    <span class="badge text-bg-primary">
                                        Disponibles: <?= (int) ($producto['stock'] ?? 0) ?>
                                    </span>
                                </p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-0" role="alert">
                Todavía no hay productos registrados en la tienda.
            </div>
        <?php endif; ?>
    </main>

    <!-- Pie de página -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p class="mb-0">HouseTechnology - Tecnología para tu hogar</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
