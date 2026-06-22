<?php
// index.php - POS Principal
require_once 'includes/config.php';
$db = getDB();

// Obtener categorías activas con sus platos
$cats = $db->query("SELECT * FROM categorias WHERE activo=1 ORDER BY orden ASC");
$categorias = [];
while($row = $cats->fetch_assoc()) {
    $platos = $db->query("SELECT * FROM platos WHERE categoria_id={$row['id']} AND activo=1 ORDER BY nombre ASC");
    $row['platos'] = [];
    while($p = $platos->fetch_assoc()) {
        $row['platos'][] = $p;
    }
    $categorias[] = $row;
}
$db->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Chilala - Punto de Venta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="brand"><img src="img/chilala-logo.png" alt="La Chilala Cevichería"></a>
    <div class="nav-links">
        <a href="index.php" class="active"><i class="bi bi-cart-plus"></i> Nueva Venta</a>
        <a href="pages/historial.php"><i class="bi bi-clock-history"></i> Historial</a>
        <a href="pages/admin.php"><i class="bi bi-gear-wide-connected"></i> Administrar</a>
    </div>
</nav>

<div class="container" style="padding-top: 20px; padding-bottom: 20px;">
    <div class="pos-layout">

        <!-- PANEL MENÚ -->
        <div class="menu-panel">
            <h2 class="page-title"><i class="bi bi-grid-3x3-gap-fill"></i> Menú La Chilala</h2>

            <?php foreach($categorias as $cat): ?>
            <?php if(empty($cat['platos'])) continue; ?>
            <div class="category-section">
                <div class="category-header">
                    <h3><?= htmlspecialchars($cat['nombre']) ?></h3>
                    <?php if($cat['id']==1): ?>
                        <span class="category-badge green">Incluida en fondo</span>
                    <?php elseif($cat['id']==4): ?>
                        <span class="category-badge dark">S/.18</span>
                    <?php elseif($cat['id']==6): ?>
                        <span class="category-badge orange">COMBOS</span>
                    <?php endif; ?>
                </div>
                <div class="platos-grid">
                    <?php foreach($cat['platos'] as $plato): ?>
                    <button class="plato-btn"
                        onclick="agregarItem(<?= $plato['id'] ?>, '<?= addslashes(htmlspecialchars($plato['nombre'])) ?>', <?= $plato['precio'] ?>, <?= $plato['precio_extra'] ?>, <?= $cat['id'] ?>)"
                        title="Clic para agregar al pedido">
                        <span class="nombre"><?= htmlspecialchars($plato['nombre']) ?></span>
                        <?php if($plato['precio'] > 0): ?>
                            <span class="precio">S/. <?= number_format($plato['precio'], 2) ?></span>
                        <?php else: ?>
                            <span class="precio" style="color:var(--accent-dark)">Incluida</span>
                        <?php endif; ?>
                        <?php if($plato['precio_extra'] > 0): ?>
                            <span class="precio-extra">+S/. <?= number_format($plato['precio_extra'], 2) ?> adicional</span>
                        <?php endif; ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- PANEL ORDEN -->
        <div class="order-panel">
            <div class="order-header">
                <h3><i class="bi bi-receipt-cutoff"></i> Pedido Actual</h3>
                <p id="item-count">0 productos seleccionados</p>
            </div>

            <div class="order-items" id="order-items">
                <div class="order-empty" id="order-empty">
                    <div class="icon"><i class="bi bi-basket"></i></div>
                    <p>Selecciona platos del menú para comenzar</p>
                </div>
            </div>

            <div class="order-footer">
                <!-- PARA LLEVAR -->
                <div class="llevar-row" onclick="toggleLlevar()">
                    <input type="checkbox" id="chk-llevar" onchange="calcTotal()" onclick="event.stopPropagation()">
                    <label for="chk-llevar"><i class="bi bi-bag-check"></i> Para Llevar</label>
                    <span class="llevar-extra">+S/.1.00</span>
                </div>

                <!-- TOTAL -->
                <div class="total-row">
                    <span class="total-label">TOTAL A PAGAR</span>
                    <span class="total-amount"><span>S/.</span> <span id="total-display">0.00</span></span>
                </div>

                <button class="btn-venta" id="btn-confirmar" onclick="confirmarVenta()" disabled>
                    <i class="bi bi-check2-circle"></i> Confirmar Venta
                </button>
                <button class="btn-clear" onclick="limpiarOrden()">
                    <i class="bi bi-trash"></i> Limpiar pedido
                </button>
            </div>
        </div>

    </div>
</div>

<!-- MODAL CONFIRMACIÓN -->
<div class="modal-overlay" id="modal-exito">
    <div class="modal">
        <div style="text-align:center; padding: 10px 0;">
            <div style="font-size:3rem; margin-bottom:14px; color:var(--accent);"><i class="bi bi-check-circle-fill"></i></div>
            <div class="modal-title" style="text-align:center; font-size:1.3rem;">¡Venta Registrada!</div>
            <p style="color:var(--gray); margin-bottom:20px; font-size:0.9rem;">La venta se guardó correctamente en el historial.</p>
            <div style="background:var(--light); border-radius:10px; padding:16px; margin-bottom:20px;">
                <div style="font-size:0.8rem; color:var(--gray); margin-bottom:4px;">Total cobrado</div>
                <div id="modal-total" style="font-size:2rem; font-weight:800; color:var(--primary);">S/. 0.00</div>
            </div>
            <button class="btn btn-primary" onclick="cerrarModal()" style="width:100%">Nueva Venta</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
// Estado de la orden
let orden = [];
let nextId = 1;

function agregarItem(id, nombre, precio, extra, catId) {
    let precioFinal = parseFloat(precio) + parseFloat(extra);
    const item = {
        uid: nextId++,
        id: id,
        nombre: nombre,
        precio: precioFinal,
        precioBase: precio,
        extra: extra,
        catId: catId
    };
    orden.push(item);
    renderOrden();
    showToast(nombre + ' agregado', 'success');
}

function eliminarItem(uid) {
    orden = orden.filter(i => i.uid !== uid);
    renderOrden();
    showToast('Producto eliminado');
}

function renderOrden() {
    const container = document.getElementById('order-items');
    const empty = document.getElementById('order-empty');
    const count = document.getElementById('item-count');
    const btnConfirmar = document.getElementById('btn-confirmar');

    if(orden.length === 0) {
        container.innerHTML = `
            <div class="order-empty" id="order-empty">
                <div class="icon"><i class="bi bi-basket"></i></div>
                <p>Selecciona platos del menú para comenzar</p>
            </div>`;
        btnConfirmar.disabled = true;
        count.textContent = '0 productos seleccionados';
        calcTotal();
        return;
    }

    btnConfirmar.disabled = false;
    count.textContent = orden.length + ' producto' + (orden.length !== 1 ? 's' : '') + ' seleccionado' + (orden.length !== 1 ? 's' : '');

    let html = '';
    orden.forEach(item => {
        html += `
        <div class="order-item" id="item-${item.uid}">
            <div class="item-info">
                <div class="item-name">${item.nombre}</div>
                <div class="item-price">S/. ${item.precio.toFixed(2)}
                    ${item.extra > 0 ? '<small style="color:var(--accent)">(incl. +S/.' + parseFloat(item.extra).toFixed(2) + ')</small>' : ''}
                </div>
            </div>
            <button class="btn-remove" onclick="eliminarItem(${item.uid})" title="Eliminar"><i class="bi bi-x-lg"></i></button>
        </div>`;
    });
    container.innerHTML = html;
    calcTotal();
}

function calcTotal() {
    let subtotal = orden.reduce((sum, i) => sum + i.precio, 0);
    const llevar = document.getElementById('chk-llevar').checked ? 1 : 0;
    const total = subtotal + llevar;
    document.getElementById('total-display').textContent = total.toFixed(2);
}

function toggleLlevar() {
    const chk = document.getElementById('chk-llevar');
    chk.checked = !chk.checked;
    calcTotal();
}

function limpiarOrden() {
    if(orden.length === 0) return;
    if(confirm('¿Limpiar todo el pedido?')) {
        orden = [];
        document.getElementById('chk-llevar').checked = false;
        renderOrden();
        showToast('Pedido limpiado');
    }
}

function confirmarVenta() {
    if(orden.length === 0) return;

    const llevar = document.getElementById('chk-llevar').checked ? 1 : 0;
    const subtotal = orden.reduce((s, i) => s + i.precio, 0);
    const total = subtotal + llevar;

    const items = orden.map(i => ({id: i.id, nombre: i.nombre, precio: i.precio}));

    fetch('api/guardar_venta.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({items, para_llevar: llevar, total})
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            document.getElementById('modal-total').textContent = 'S/. ' + total.toFixed(2);
            document.getElementById('modal-exito').classList.add('show');
        } else {
            showToast('Error al guardar: ' + (data.error || 'desconocido'), 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

function cerrarModal() {
    document.getElementById('modal-exito').classList.remove('show');
    orden = [];
    document.getElementById('chk-llevar').checked = false;
    renderOrden();
}

function showToast(msg, type = '') {
    const t = document.getElementById('toast');
    const icons = {success: 'bi-check-circle-fill', error: 'bi-exclamation-circle-fill'};
    const icon = icons[type] || 'bi-info-circle-fill';
    t.innerHTML = '<i class="bi ' + icon + '"></i> ' + msg;
    t.className = 'toast show ' + type;
    setTimeout(() => t.className = 'toast', 2500);
}
</script>
</body>
</html>
