<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar cliente | HouseTechnology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">HouseTechnology</a>
            <a class="btn btn-outline-light btn-sm" href="/clientes">Volver a clientes</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-xl-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 fw-bold mb-2">Editar cliente</h1>
                        <p class="text-secondary mb-4">Modifica la información del cliente seleccionado.</p>

                        <form action="/clientes/actualizar" method="POST">
                            <input type="hidden" name="id" value="<?= (int) $cliente['id_cliente'] ?>">

                            <div class="mb-3">
                                <label for="id_usuario" class="form-label">ID de usuario <span class="text-secondary">(opcional)</span></label>
                                <input type="number" class="form-control" id="id_usuario" name="id_usuario" min="1" value="<?= htmlspecialchars((string) ($cliente['id_usuario'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                <div class="form-text">Déjalo vacío si no hay un usuario asociado.</div>
                            </div>

                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion" name="direccion" maxlength="255" value="<?= htmlspecialchars($cliente['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-4">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" maxlength="30" value="<?= htmlspecialchars($cliente['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                <a href="/clientes" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
