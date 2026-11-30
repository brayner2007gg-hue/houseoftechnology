<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes | HouseTechnology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">HouseTechnology</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Inicio</a>
                <a class="nav-link" href="/productos">Productos</a>
                <a class="nav-link active" href="/clientes">Clientes</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">Gestión de clientes</h1>
                <p class="text-secondary mb-0">Consulta y administra los clientes registrados.</p>
            </div>
            <a href="/clientes/crear" class="btn btn-primary">Registrar cliente</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <?php if (!empty($clientes)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>ID usuario</th>
                                    <th>Dirección</th>
                                    <th>Teléfono</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clientes as $clienteItem): ?>
                                    <tr>
                                        <td><?= (int) $clienteItem['id_cliente'] ?></td>
                                        <td><?= htmlspecialchars((string) ($clienteItem['id_usuario'] ?? 'Sin usuario'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($clienteItem['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($clienteItem['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-primary" href="/clientes/editar?id=<?= (int) $clienteItem['id_cliente'] ?>">Editar</a>
                                            <form action="/clientes/eliminar" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');">
                                                <input type="hidden" name="id" value="<?= (int) $clienteItem['id_cliente'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info mb-0">Todavía no hay clientes registrados.</div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">HouseTechnology - Tecnología para tu hogar</p>
    </footer>
</body>
</html>
