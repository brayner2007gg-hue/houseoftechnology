<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras | HouseTechnology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">HouseTechnology</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="/">Inicio</a>
            <a class="nav-link" href="/productos">Productos</a>
            <a class="nav-link" href="/proveedores">Proveedores</a>
            <a class="nav-link active" href="/compras">Compras</a>
        </div>
    </div>
</nav>
<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Gestión de compras</h1>
            <p class="text-secondary mb-0">Consulta las compras realizadas a tus proveedores.</p>
        </div>
        <a href="/compras/crear" class="btn btn-primary">Registrar compra</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (!empty($compras)): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th><th>Proveedor</th><th>Fecha</th>
                                <th>Productos</th><th>Total</th><th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($compras as $item): ?>
                            <tr>
                                <td><?= (int) $item['id_compra'] ?></td>
                                <td><?= htmlspecialchars($item['proveedor_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($item['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int) $item['cantidad_lineas'] ?></td>
                                <td class="fw-semibold text-success">$<?= number_format((float) $item['total'], 0, ',', '.') ?></td>
                                <td><a class="btn btn-sm btn-outline-primary" href="/compras/detalle?id=<?= (int) $item['id_compra'] ?>">Ver detalle</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">Todavía no hay compras registradas.</div>
            <?php endif; ?>
        </div>
    </div>
</main>
<footer class="bg-dark text-white text-center py-3"><p class="mb-0">HouseTechnology - Tecnología para tu hogar</p></footer>
</body>
</html>
