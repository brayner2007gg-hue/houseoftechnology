<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | HouseTechnology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">HouseTechnology</a>
            <a class="btn btn-outline-light btn-sm" href="/">Volver al inicio</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h3 fw-bold mb-2">Iniciar sesión</h1>
                        <p class="text-secondary mb-4">Ingresa con tu nombre de usuario y contraseña.</p>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                        <form action="/usuarios/login" method="POST">
                            <div class="mb-3">
                                <label class="form-label" for="nombre_usuario">Nombre de usuario</label>
                                <input class="form-control" type="text" id="nombre_usuario" name="nombre_usuario" maxlength="50" autocomplete="username" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="contrasena">Contraseña</label>
                                <input class="form-control" type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Iniciar sesión</button>
                        </form>

                        <p class="text-center mt-4 mb-0">
                            ¿No tienes cuenta? <a href="/usuarios/crear">Regístrate aquí</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
