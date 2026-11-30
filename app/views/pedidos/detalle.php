<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Detalle de pedido | HouseTechnology</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><nav class="navbar navbar-dark bg-dark"><div class="container"><a class="navbar-brand fw-bold" href="/">HouseTechnology</a><a href="/pedidos" class="btn btn-outline-light btn-sm">Volver a pedidos</a></div></nav>
<main class="container py-5"><h1 class="h2 fw-bold mb-1">Pedido #<?= (int) $pedido['id_pedido'] ?></h1><p class="text-secondary mb-4">Detalle de productos solicitados</p>
<div class="card border-0 shadow-sm mb-4"><div class="card-body"><div class="row g-3">
<div class="col-md-4"><span class="text-secondary small d-block">Cliente</span><strong><?= htmlspecialchars($pedido['cliente'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></div>
<div class="col-md-4"><span class="text-secondary small d-block">Teléfono</span><strong><?= htmlspecialchars($pedido['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></div>
<div class="col-md-4"><span class="text-secondary small d-block">Fecha</span><strong><?= htmlspecialchars($pedido['fecha'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></div>
<div class="col-md-4"><span class="text-secondary small d-block">Estado</span><strong><?= htmlspecialchars($pedido['estado'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></div>
</div></div></div>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive"><table class="table table-striped align-middle"><thead class="table-dark"><tr><th>Producto</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th></tr></thead><tbody>
<?php foreach ($detalles as $item): ?><tr><td><?= htmlspecialchars($item['producto_nombre'], ENT_QUOTES, 'UTF-8') ?></td><td><?= (int) $item['cantidad'] ?></td><td>$<?= number_format((float) $item['precio_unitario'], 0, ',', '.') ?></td><td>$<?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td></tr><?php endforeach; ?>
</tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-success">$<?= number_format((float) $pedido['total'], 0, ',', '.') ?></th></tr></tfoot></table></div></div></div></main></body></html>