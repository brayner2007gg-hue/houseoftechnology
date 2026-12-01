<?php
// La variable $productos llega desde ProductoController.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | HouseTechnology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">HouseTechnology</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Mostrar navegación">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="/productos">Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/clientes">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="/proveedores">Proveedores</a></li>
                    <li class="nav-item"><a class="nav-link" href="/compras">Compras</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pedidos">Pedidos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">Gestión de productos</h1>
                <p class="text-secondary mb-0">Consulta, registra y administra los productos de HouseTechnology.</p>
            </div>
            <a href="/productos/crear" class="btn btn-primary">
                <span class="me-1">+</span> Registrar producto
            </a>
        </div>

        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <section class="card border-0 shadow-sm">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-semibold mb-0">Productos registrados</h2>
                    <span class="badge text-bg-primary">
                        <?= count($productos ?? []) ?> productos
                    </span>
                </div>

                <?php if (!empty($productos)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Producto</th>
                                    <th scope="col">Precio</th>
                                    <th scope="col">Stock</th>
                                    <th scope="col">Marca</th>
                                    <th scope="col">Categoría</th>
                                    <th scope="col">Proveedor</th>
                                    <th scope="col" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $productoItem): ?>
                                    <tr>
                                        <td><?= (int) $productoItem['id_producto'] ?></td>
                                        <td>
                                            <span class="fw-semibold">
                                                <?= htmlspecialchars($productoItem['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                            <div class="small text-secondary">
                                                <?= htmlspecialchars($productoItem['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </td>
                                        <td class="fw-semibold text-success text-nowrap">
                                            $<?= number_format((float) ($productoItem['precio'] ?? 0), 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= (int) ($productoItem['stock'] ?? 0) > 0 ? 'text-bg-success' : 'text-bg-danger' ?>">
                                                <?= (int) ($productoItem['stock'] ?? 0) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($productoItem['marca'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($productoItem['categoria'] ?? 'Sin categoría', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($productoItem['proveedor'] ?? 'Sin proveedor', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-center text-nowrap">
                                            <a class="btn btn-sm btn-outline-primary mb-1" href="/productos/editar?id=<?= (int) $productoItem['id_producto'] ?>">
                                                Editar
                                            </a>
                                            <form action="/productos/eliminar" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                                <input type="hidden" name="id" value="<?= (int) $productoItem['id_producto'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger mb-1">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-light border text-center mb-0 py-4">
                        <h3 class="h5">Todavía no hay productos</h3>
                        <p class="text-secondary mb-3">Registra el primer producto para comenzar a organizar tu catálogo.</p>
                        <a href="/productos/crear" class="btn btn-primary">Registrar producto</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">HouseTechnology - Tecnología para tu hogar</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
