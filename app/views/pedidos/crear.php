<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar pedido | HouseTechnology</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark"><div class="container"><a class="navbar-brand fw-bold" href="/">HouseTechnology</a><a href="/pedidos" class="btn btn-outline-light btn-sm">Volver a pedidos</a></div></nav>
<main class="container py-5"><div class="row justify-content-center"><div class="col-xl-10">
<div class="card border-0 shadow-sm"><div class="card-body p-4">
<h1 class="h3 fw-bold mb-2">Registrar pedido</h1><p class="text-secondary mb-4">Selecciona un cliente y agrega los productos que solicita.</p>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if (empty($clientes) || empty($productos)): ?>
<div class="alert alert-warning">Necesitas al menos un cliente y un producto con existencias para registrar un pedido.</div>
<?php else: ?>
<form action="/pedidos/crear" method="POST" id="formPedido">
<div class="row g-3 mb-4">
<div class="col-md-6"><label for="id_cliente" class="form-label">Cliente</label>
<select class="form-select" id="id_cliente" name="id_cliente" required><option value="">Selecciona un cliente</option>
<?php foreach ($clientes as $cliente): ?><option value="<?= (int) $cliente['id_cliente'] ?>">Cliente #<?= (int) $cliente['id_cliente'] ?> - <?= htmlspecialchars($cliente['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-6"><label for="fecha" class="form-label">Fecha del pedido</label><input type="date" class="form-control" id="fecha" name="fecha" value="<?= date('Y-m-d') ?>" required></div>
</div>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Productos</h2><button type="button" class="btn btn-outline-primary btn-sm" id="agregarProducto">Agregar producto</button></div>
<div class="table-responsive"><table class="table align-middle"><thead class="table-light"><tr><th style="min-width:220px">Producto</th><th style="min-width:110px">Cantidad</th><th>Precio unitario</th><th>Subtotal</th><th></th></tr></thead><tbody id="listaProductos"></tbody></table></div>
<div class="d-flex justify-content-end align-items-center gap-3 border-top pt-3 mb-4"><span class="fw-semibold">Total del pedido:</span><span class="h4 text-success fw-bold mb-0" id="totalPedido">$0</span></div>
<div class="d-flex gap-2"><button type="submit" class="btn btn-primary">Guardar pedido</button><a href="/pedidos" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
<?php endif; ?>
</div></div></div></div></main>
<script>
const productosDisponibles = <?= json_encode(array_map(function ($p) {
 return ['id'=>(int)$p['id_producto'], 'nombre'=>$p['nombre'], 'precio'=>(float)$p['precio'], 'stock'=>(int)$p['stock']];
}, $productos), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
const lista = document.getElementById('listaProductos');
const totalElemento = document.getElementById('totalPedido');
let indice = 0;
function formatoPesos(valor) { return new Intl.NumberFormat('es-CO', {style:'currency', currency:'COP', maximumFractionDigits:0}).format(valor); }
function actualizarTotal() {
 let total = 0;
 lista.querySelectorAll('tr').forEach(fila => {
  const select = fila.querySelector('select');
  const cantidadInput = fila.querySelector('input');
  const producto = productosDisponibles.find(p => p.id === Number(select.value));
  const cantidad = Number(cantidadInput.value) || 0;
  const subtotal = producto ? producto.precio * cantidad : 0;
  fila.querySelector('.precio').textContent = producto ? formatoPesos(producto.precio) : '—';
  fila.querySelector('.disponible').textContent = producto ? 'Stock: ' + producto.stock : '';
  fila.querySelector('.subtotal').textContent = formatoPesos(subtotal);
  cantidadInput.max = producto ? producto.stock : '';
  total += subtotal;
 });
 totalElemento.textContent = formatoPesos(total);
}
function agregarFila() {
 const fila = document.createElement('tr');
 const opciones = productosDisponibles.map(p => {
  const option = document.createElement('option'); option.value=p.id; option.textContent=p.nombre + ' (stock: ' + p.stock + ')'; return option.outerHTML;
 }).join('');
 fila.innerHTML = `<td><select class="form-select" name="productos[${indice}][id_producto]" required><option value="">Selecciona producto</option>${opciones}</select><small class="text-secondary disponible"></small></td>
 <td><input type="number" class="form-control" name="productos[${indice}][cantidad]" min="1" step="1" value="1" required></td>
 <td class="precio">—</td><td class="subtotal fw-semibold">$0</td><td><button type="button" class="btn btn-outline-danger btn-sm quitar">Quitar</button></td>`;
 lista.appendChild(fila);
 fila.querySelectorAll('input, select').forEach(c => c.addEventListener('input', actualizarTotal));
 fila.querySelector('.quitar').addEventListener('click', () => {fila.remove(); actualizarTotal();});
 indice++; actualizarTotal();
}
document.getElementById('agregarProducto')?.addEventListener('click', agregarFila);
document.getElementById('formPedido')?.addEventListener('submit', e => {
 if (!lista.querySelector('tr')) { e.preventDefault(); alert('Agrega al menos un producto.'); return; }
 let valido = true;
 lista.querySelectorAll('tr').forEach(fila => {
  const stock = Number(fila.querySelector('.disponible').textContent.replace('Stock: ', ''));
  if (Number(fila.querySelector('input').value) > stock) valido = false;
 });
 if (!valido) { e.preventDefault(); alert('La cantidad supera el stock disponible.'); }
});
agregarFila();
</script>
</body></html>