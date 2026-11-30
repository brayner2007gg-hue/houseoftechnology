<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar compra | HouseTechnology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark"><div class="container">
    <a class="navbar-brand fw-bold" href="/">HouseTechnology</a>
    <a href="/compras" class="btn btn-outline-light btn-sm">Volver a compras</a>
</div></nav>
<main class="container py-5">
<div class="row justify-content-center"><div class="col-xl-10">
<div class="card border-0 shadow-sm"><div class="card-body p-4">
<h1 class="h3 fw-bold mb-2">Registrar compra</h1>
<p class="text-secondary mb-4">Selecciona el proveedor y agrega uno o varios productos.</p>
<?php if (!empty($error)): ?>
<div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if (empty($proveedores) || empty($productos)): ?>
<div class="alert alert-warning">Necesitas tener al menos un proveedor y un producto registrados para crear una compra.</div>
<?php else: ?>
<form action="/compras/crear" method="POST" id="formCompra">
<div class="row g-3 mb-4">
<div class="col-md-6"><label for="id_proveedor" class="form-label">Proveedor</label>
<select class="form-select" id="id_proveedor" name="id_proveedor" required>
<option value="">Selecciona un proveedor</option>
<?php foreach ($proveedores as $proveedor): ?>
<option value="<?= (int) $proveedor['id_proveedor'] ?>"><?= htmlspecialchars($proveedor['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
<?php endforeach; ?>
</select></div>
<div class="col-md-6"><label for="fecha" class="form-label">Fecha de compra</label>
<input type="date" class="form-control" id="fecha" name="fecha" value="<?= date('Y-m-d') ?>" required></div>
</div>
<div class="d-flex justify-content-between align-items-center mb-3">
<h2 class="h5 fw-bold mb-0">Productos</h2>
<button type="button" class="btn btn-outline-primary btn-sm" id="agregarProducto">Agregar producto</button>
</div>
<div class="table-responsive"><table class="table align-middle">
<thead class="table-light"><tr><th style="min-width:220px">Producto</th><th style="min-width:110px">Cantidad</th><th style="min-width:160px">Precio de compra</th><th>Subtotal</th><th></th></tr></thead>
<tbody id="listaProductos"></tbody></table></div>
<div class="d-flex justify-content-end align-items-center gap-3 border-top pt-3 mb-4">
<span class="fw-semibold">Total de la compra:</span><span class="h4 text-success fw-bold mb-0" id="totalCompra">$0</span>
</div>
<div class="d-flex gap-2"><button type="submit" class="btn btn-primary">Guardar compra</button><a href="/compras" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
<?php endif; ?>
</div></div></div></div>
</main>
<script>
const productosDisponibles = <?= json_encode(array_map(function ($p) {
    return ['id' => (int) $p['id_producto'], 'nombre' => $p['nombre']];
}, $productos), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
const lista = document.getElementById('listaProductos');
const totalElemento = document.getElementById('totalCompra');
let indice = 0;
function formatoPesos(valor) {
    return new Intl.NumberFormat('es-CO', {style:'currency', currency:'COP', maximumFractionDigits:0}).format(valor);
}
function actualizarTotal() {
    let total = 0;
    lista.querySelectorAll('tr').forEach(fila => {
        const cantidad = Number(fila.querySelector('[name$="[cantidad]"]').value) || 0;
        const precio = Number(fila.querySelector('[name$="[precio_compra]"]').value) || 0;
        const subtotal = cantidad * precio;
        fila.querySelector('.subtotal').textContent = formatoPesos(subtotal);
        total += subtotal;
    });
    totalElemento.textContent = formatoPesos(total);
}
function agregarFila() {
    const fila = document.createElement('tr');
    const opciones = productosDisponibles.map(p => {
        const option = document.createElement('option');
        option.value = p.id;
        option.textContent = p.nombre;
        return option.outerHTML;
    }).join('');
    fila.innerHTML = `<td><select class="form-select" name="productos[${indice}][id_producto]" required><option value="">Selecciona producto</option>${opciones}</select></td>
    <td><input type="number" class="form-control" name="productos[${indice}][cantidad]" min="1" step="1" value="1" required></td>
    <td><input type="number" class="form-control" name="productos[${indice}][precio_compra]" min="0" step="0.01" placeholder="Precio unitario" required></td>
    <td class="subtotal fw-semibold">$0</td><td><button type="button" class="btn btn-outline-danger btn-sm quitar">Quitar</button></td>`;
    lista.appendChild(fila);
    fila.querySelectorAll('input, select').forEach(campo => campo.addEventListener('input', actualizarTotal));
    fila.querySelector('.quitar').addEventListener('click', () => {fila.remove(); actualizarTotal();});
    indice++;
    actualizarTotal();
}
document.getElementById('agregarProducto')?.addEventListener('click', agregarFila);
agregarFila();
</script>
</body>
</html>
