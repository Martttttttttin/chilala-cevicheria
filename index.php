<?php
// index.php - POS Principal (modo mesa / para llevar)
require_once 'includes/config.php';
$db = getDB();

$modo = ($_GET['modo'] ?? '') === 'llevar' ? 'llevar' : 'mesa';

// Categorías activas con platos activos (se omiten las categorías vacías)
$cats = $db->query("SELECT * FROM categorias WHERE activo=1 ORDER BY orden ASC");
$categorias = [];
$productos = [];
while($row = $cats->fetch_assoc()) {
    $platos = $db->query("SELECT * FROM platos WHERE categoria_id=" . intval($row['id']) . " AND activo=1 ORDER BY nombre ASC");
    $lista = [];
    while($p = $platos->fetch_assoc()) {
        $lista[] = $p;
        $productos[$p['id']] = $p;
    }
    if(count($lista) > 0) {
        $row['platos'] = $lista;
        $categorias[] = $row;
    }
}
$db->close();

$active_page = 'pos';
$base = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Chilala - Punto de Venta</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-layout">
    <?php include 'includes/sidebar.php'; ?>

    <main class="app-main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="btn-icon" id="toggle-sidebar" title="Mostrar / ocultar menú">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <span class="topbar-title"><i class="fa-solid fa-mug-hot" style="color:var(--teal); margin-right:8px;"></i>Punto de Venta</span>
                    <span class="topbar-subtitle" id="topbar-subtitle"><?= $modo === 'mesa' ? 'Venta en Mesa' : 'Venta para Llevar' ?></span>
                </div>
            </div>
            <div class="topbar-right">
                <span class="topbar-chip"><i class="fa-solid fa-clock"></i> <span id="turno-hora">--:--:--</span></span>
                <span class="topbar-chip text-chip"><i class="fa-solid fa-calendar-days"></i> <span id="turno-fecha">--</span></span>
            </div>
        </header>

        <div class="app-content">

            <!-- COLUMNA CENTRAL -->
            <section class="central-col">

                <div class="mesa-selector" id="mesa-selector" hidden>
<div class="mesa-selector-label"><i class="fa-solid fa-table-cells-large"></i> Selecciona la mesa</div>
                </div>

                <h2 class="page-title"><i class="fa-solid fa-grip"></i> Menú La Chilala</h2>

                <div class="menu-card">
                    <?php foreach($categorias as $cat): ?>
                    <div class="menu-section" data-cat="<?= $cat['id'] ?>">
                        <div class="section-head">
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
                            <button type="button" class="plato-btn" data-id="<?= $plato['id'] ?>"
                                title="Clic para agregar al pedido">
                                <span class="nombre"><?= htmlspecialchars($plato['nombre']) ?></span>
                                <?php if($plato['precio'] > 0): ?>
                                    <span class="precio">S/. <?= number_format($plato['precio'], 2) ?></span>
                                <?php else: ?>
                                    <span class="precio incluida">Incluida</span>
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
            </section>

            <!-- PANEL PEDIDO ACTUAL -->
            <aside class="order-panel">
                <div class="order-head">
                    <div class="order-title">
                        <i class="fa-solid fa-basket-shopping" id="order-head-icon"></i>
                        <span id="order-title">Pedido Actual</span>
                    </div>
                    <span class="mesa-badge-head hidden-style" id="mesa-badge">Mesa #0</span>
                    <span class="order-count" id="item-count">0</span>
                </div>

                <div class="order-items" id="order-items">
                    <div class="order-empty">
<div class="icon"><i class="fa-solid fa-basket-shopping"></i></div>
                        <p id="order-empty-msg">Selecciona platos del menú para comenzar</p>
                    </div>
                </div>

                <div class="order-summary">
                    <div class="llevar-row hidden-style" id="llevar-row" onclick="toggleLlevar()">
                        <input type="checkbox" id="chk-llevar" checked onchange="toggleLlevar()" onclick="event.stopPropagation()">
                        <label for="chk-llevar"><i class="fa-solid fa-basket-shopping"></i> Para Llevar</label>
                        <span class="llevar-extra">+S/.1.00</span>
                    </div>

                    <div class="total-row">
                        <span class="total-label">TOTAL A PAGAR</span>
                        <span class="total-amount"><span>S/.</span> <span id="total-display">0.00</span></span>
                    </div>

                    <button class="btn-venta" id="btn-accion" onclick="accion()" disabled>
                        <i class="fa-solid fa-floppy-disk"></i> <span id="btn-accion-text">Guardar Pedido</span>
                    </button>
                    <button class="btn-clear" id="btn-limpiar" onclick="limpiarPedido()" hidden>
                        <i class="fa-solid fa-trash-can"></i> Limpiar Pedido
                    </button>
                </div>
            </aside>

        </div>
    </main>
</div>

<!-- MODAL ÉXITO / ERROR -->
<div class="modal-overlay" id="modal-exito">
    <div class="modal">
        <div style="text-align:center; padding: 6px 0;">
            <div id="modal-icon" style="font-size:3rem; margin-bottom:12px; color:var(--success);"><i class="fa-solid fa-circle-check"></i></div>
            <div class="modal-title" id="modal-title">¡Venta Registrada!</div>
            <p class="modal-sub" id="modal-sub">La venta se guardó correctamente en el historial.</p>
            <div class="modal-total-box" id="modal-total-box">
                <div class="label">Total</div>
                <div class="value" id="modal-total">S/. 0.00</div>
            </div>
            <button class="btn btn-primary" id="btn-cerrar-modal" onclick="cerrarModal()" style="width:100%; justify-content:center;">Cerrar</button>
        </div>
    </div>
</div>

<!-- MODAL CONFIRMACIÓN -->
<div class="modal-overlay" id="modal-confirm">
    <div class="modal">
        <div style="text-align:center; padding: 6px 0;">
            <div id="confirm-icon" style="font-size:2.6rem; margin-bottom:12px; color:var(--text-muted);"><i class="fa-solid fa-circle-question"></i></div>
            <div class="modal-title" id="confirm-title">Confirmar</div>
            <p class="modal-sub" id="confirm-msg">¿Estás seguro?</p>
            <div class="confirm-actions">
                <button class="btn btn-light" id="btn-cancelar" onclick="cerrarConfirm()">Cancelar</button>
                <button class="btn btn-primary" id="btn-aceptar" onclick="aceptarConfirm()"></button>
            </div>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
const CATALOGO = <?= json_encode($productos, JSON_UNESCAPED_UNICODE) ?>;

// ============================ ESTADO ============================
let uidSeq = 1;
let estado = {
    modo: <?= json_encode($modo) ?>,
    mesaSel: null,
    mesaVenta: null,
    orden: [],
    llevando: true,
    mesasData: []
};

// ============================ MODOS ============================
function setModo(mode) {
    estado.modo = mode;
    resetOrden();
    document.querySelectorAll('.mode-link').forEach(a =>
        a.classList.toggle('active', a.dataset.modo === mode));

    const sel = document.getElementById('mesa-selector');
    sel.hidden = (mode !== 'mesa');

    const sub = document.getElementById('topbar-subtitle');
    if(sub) sub.textContent = mode === 'mesa' ? 'Venta en Mesa' : 'Venta para Llevar';

    if(mode === 'mesa') cargarMesas();
    renderTodo();
}

// ============================ MESAS ============================
function cargarMesas() {
    fetch('api/estado_mesas.php?t=' + Date.now())
    .then(r => r.json())
    .then(data => {
        estado.mesasData = data.mesas || [];
        renderMesas();
    })
    .catch(() => {});
}

function renderMesas() {
    const sel = document.getElementById('mesa-selector');
    if(estado.modo !== 'mesa') return;
    if(!estado.mesasData || estado.mesasData.length === 0) return;

    let html = '<div class="mesa-selector-label"><i class="fa-solid fa-table-cells-large"></i> Selecciona la mesa</div>';
    estado.mesasData.forEach(m => {
        const ocupado = m.estado === 'ocupado';
        const selected = estado.mesaSel === m.numero;
        const total = m.total != null ? '<i style="font-size:0.55rem;">S/.' + m.total.toFixed(2) + '</i>' : '';
        html += '<button type="button" class="mesa-btn ' +
                (ocupado ? 'ocupado' : '') +
                (selected ? ' selected' : '') +
                '" data-numero="' + m.numero + '" onclick="seleccionarMesa(' + m.numero + ')"' +
                (ocupado ? ' title="Mesa ocupada · clic para cobrar" ' : ' title="Mesa libre" ') + '>' +
                '<span>' + m.numero + '</span>' +
                (ocupado ? '<i class="mesa-state">OCUPADO</i>' + total
                         : '<i class="mesa-state">LIBRE</i>') +
                '</button>';
    });
    sel.innerHTML = html;
    sel.hidden = false;
}

function seleccionarMesa(numero) {
    const mesa = estado.mesasData.find(m => m.numero === numero);
    if(!mesa) return;

    if(estado.orden.length > 0 && !estado.mesaVenta && estado.mesaSel !== numero) {
        confirmDialog(
            'Cambiar de mesa',
            'Se perderá el pedido actual en el panel. ¿Continuar?',
            () => aplicarSeleccionMesa(numero),
            {confirmText: 'Cambiar', danger: true}
        );
        return;
    }
    aplicarSeleccionMesa(numero);
}

function aplicarSeleccionMesa(numero) {
    const mesa = estado.mesasData.find(m => m.numero === numero);
    if(!mesa) return;

    if(mesa.estado === 'ocupado') {
        estado.mesaSel = numero;
        estado.mesaVenta = mesa.venta_id;
        estado.orden = (mesa.items || []).map(i => ({
            uid: uidSeq++,
            id: i.plato_id,
            nombre: i.nombre_plato,
            precio: parseFloat(i.precio_unitario),
            extra: 0
        }));
        showToast('Pedido de Mesa ' + numero + ' cargado', 'success');
    } else {
        estado.mesaSel = numero;
        estado.mesaVenta = null;
        estado.orden = [];
        showToast('Mesa ' + numero + ' seleccionada', 'success');
    }
    renderTodo();
}

// ============================ PEDIDO ============================
function agregarPlato(id) {
    const p = CATALOGO[id];
    if(!p) return;

    if(estado.modo === 'mesa') {
        if(estado.mesaVenta) {
            showToast('Mesa ocupada: cobra primero el pedido actual', 'error');
            return;
        }
        if(!estado.mesaSel) {
            showToast('Selecciona una mesa primero', 'error');
            return;
        }
    }

    const extra = parseFloat(p.precio_extra || 0);
    estado.orden.push({
        uid: uidSeq++,
        id: parseInt(id),
        nombre: p.nombre,
        precio: parseFloat(p.precio) + extra,
        extra: extra
    });
    renderTodo();
    showToast(p.nombre + ' agregado', 'success');
}

function eliminarItem(uid) {
    estado.orden = estado.orden.filter(i => i.uid !== uid);
    renderTodo();
}

function limpiarPedido() {
    if(estado.mesaVenta) return;
    if(estado.orden.length === 0) return;
    confirmDialog('Limpiar Pedido', '¿Limpiar todo el pedido?', () => {
        estado.orden = [];
        renderTodo();
        showToast('Pedido limpiado');
    }, {confirmText: 'Limpiar', danger: true});
}

function resetOrden() {
    estado.orden = [];
    estado.mesaSel = null;
    estado.mesaVenta = null;
    estado.llevando = (estado.modo === 'llevar');
}

// ============================ TOTAL ============================
function calcTotal() {
    const subtotal = estado.orden.reduce((s, i) => s + i.precio, 0);
    const carry = (estado.modo === 'llevar' && estado.llevando) ? 1 : 0;
    return subtotal + carry;
}

function toggleLlevar() {
    const chk = document.getElementById('chk-llevar');
    estado.llevando = chk.checked;
    renderTotales();
}

// ============================ RENDER ============================
function renderTodo() {
    // Refrescar la parrilla de mesas (resalta la mesa seleccionada al instante)
    renderMesas();

    // Cabecera del panel
    const esMesa = estado.modo === 'mesa';
    const headIcon = document.getElementById('order-head-icon');
    headIcon.className = 'fa-solid ' + (esMesa ? 'fa-table' : 'fa-basket-shopping');

    document.getElementById('order-title').textContent =
        esMesa ? (estado.mesaSel ? 'Pedido Mesa #' + estado.mesaSel : 'Pedido Actual')
               : 'Pedido Actual';

    const badge = document.getElementById('mesa-badge');
    if(esMesa) {
        if(estado.mesaSel) {
            badge.className = 'mesa-badge-head ' + (estado.mesaVenta ? 'ocupado' : '');
            badge.textContent = 'Mesa #' + estado.mesaSel + (estado.mesaVenta ? ' · OCUPADA' : '');
        } else {
            badge.className = 'mesa-badge-head hidden-style';
        }
    } else {
        badge.className = 'mesa-badge-head llevar';
        badge.textContent = 'Para Llevar';
    }

    // Checkbox para llevar (solo modo llevar)
    const llevarRow = document.getElementById('llevar-row');
    if(esMesa) { llevarRow.classList.add('hidden-style'); }
    else {
        llevarRow.classList.remove('hidden-style');
        document.getElementById('chk-llevar').checked = estado.llevando;
    }

    renderOrden();
    renderTotales();

    // Botones de acción
    const btn = document.getElementById('btn-accion');
    const btnText = document.getElementById('btn-accion-text');
    const btnLimpiar = document.getElementById('btn-limpiar');

    if(esMesa) {
        const esPago = !!estado.mesaVenta;
        btn.classList.toggle('pagar', esPago);
        btn.innerHTML = esPago
            ? '<i class="fa-solid fa-coins"></i> <span>Pagar Pedido</span>'
            : '<i class="fa-solid fa-floppy-disk"></i> <span>Guardar Pedido</span>';
        btn.disabled = !estado.mesaSel || (!esPago && estado.orden.length === 0);
        btnLimpiar.hidden = esPago || !estado.mesaSel;
        btnLimpiar.disabled = estado.orden.length === 0;
    } else {
        btn.classList.remove('pagar');
        btn.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>Guardar Pedido</span>';
        btn.disabled = estado.orden.length === 0;
        btnLimpiar.hidden = estado.orden.length === 0;
    }
}

function renderOrden() {
    const container = document.getElementById('order-items');
    const count = document.getElementById('item-count');
    const n = estado.orden.length;
    count.textContent = n + (n === 1 ? ' producto' : ' productos');

    if(n === 0) {
        let msg = '';
        if(estado.modo === 'mesa' && !estado.mesaSel && !estado.mesaVenta) {
            msg = 'Selecciona una mesa para comenzar';
        } else if(estado.modo === 'mesa' && estado.mesaVenta) {
            msg = 'Pide cobrar el pedido de la mesa';
        } else {
            msg = 'Selecciona platos del menú para comenzar';
        }
        container.innerHTML = '<div class="order-empty"><div class="icon"><i class="fa-solid fa-basket-shopping"></i></div><p>' + msg + '</p></div>';
        return;
    }

    let html = '';
    estado.orden.forEach(item => {
        html += '<div class="order-item">' +
            '<div class="item-info">' +
                '<div class="item-name">' + item.nombre + '</div>' +
                '<div class="item-price">S/. ' + item.precio.toFixed(2) +
                    (item.extra > 0 ? ' <small>(incl. +S/.' + item.extra.toFixed(2) + ')</small>' : '') +
                '</div>' +
            '</div>' +
            '<button class="btn-remove" onclick="eliminarItem(' + item.uid + ')" title="Eliminar"><i class="fa-solid fa-xmark"></i></button>' +
        '</div>';
    });
    container.innerHTML = html;
}

function renderTotales() {
    document.getElementById('total-display').textContent = calcTotal().toFixed(2);
}

// ============================ ACCIONES ============================
function accion() {
    if(estado.modo === 'mesa' && estado.mesaVenta) {
        pagarPedido();
    } else {
        guardarPedido();
    }
}

function guardarPedido() {
    const n = estado.orden.length;
    if(n === 0) {
        showToast('No hay platos en el pedido', 'error');
        return;
    }

    const payload = {
        modo: estado.modo,
        items: estado.orden.map(i => ({id: i.id})),
        para_llevar: (estado.modo === 'llevar' && estado.llevando) ? 1 : 0
    };
    if(estado.modo === 'mesa') payload.mesa_numero = estado.mesaSel;

    const btn = document.getElementById('btn-accion');
    btn.disabled = true;

    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 8000);

    fetch('api/guardar_venta.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload),
        signal: ctrl.signal
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            if(estado.modo === 'mesa') {
                showModal('Pedido Guardado', 'Pedido registrado en Mesa ' + estado.mesaSel + '. La mesa pasó a ocupado. Cuando el cliente pague, confirma desde la mesa.',
                    data.total);
                showToast('Pedido guardado en Mesa ' + estado.mesaSel, 'success');
            } else {
                showModal('¡Venta Registrada!', 'La venta se guardó correctamente en el historial.', data.total);
            }
            estado.orden = [];
            estado.mesaVenta = null;
            estado.mesaSel = null;
            renderTodo();
            if(estado.modo === 'mesa') cargarMesas();
        } else {
            showModal(data.error || 'Error desconocido al guardar', 'El pedido no se guardó. Revisa e inténtalo de nuevo.', null, true);
            btn.disabled = false;
        }
    })
    .catch(err => {
        showModal('No se pudo guardar el pedido', err && err.name === 'AbortError'
            ? 'El servidor no respondió a tiempo. El pedido sigue en el panel, inténtalo de nuevo.'
            : 'No se pudo conectar con el servidor. El pedido sigue en el panel.', null, true);
        btn.disabled = false;
    })
    .finally(() => clearTimeout(timer));
}

function pagarPedido() {
    const total = calcTotal();
    confirmDialog('Confirmar Pago',
        '¿Confirmar el pago de la <b>Mesa ' + estado.mesaSel + '</b> por <b>S/. ' + total.toFixed(2) + '</b>?',
        () => realizarPago(total),
        {confirmText: 'Pagar'}
    );
}

function realizarPago(total) {
    const btn = document.getElementById('btn-accion');
    btn.disabled = true;

    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 8000);

    fetch('api/liberar_mesa.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({venta_id: estado.mesaVenta}),
        signal: ctrl.signal
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            showModal('¡Venta Cobrada!', 'Mesa ' + data.mesa_numero + ' liberada. La venta se registró en el historial.', total);
            showToast('Mesa ' + data.mesa_numero + ' liberada', 'success');
            estado.orden = [];
            estado.mesaSel = null;
            estado.mesaVenta = null;
            renderTodo();
            cargarMesas();
        } else {
            showModal('No se pudo cobrar', data.error || 'Error desconocido', null, true);
            btn.disabled = false;
        }
    })
    .catch(err => {
        showModal('No se pudo cobrar', err && err.name === 'AbortError'
            ? 'El servidor no respondió a tiempo.'
            : 'No se pudo conectar con el servidor.', null, true);
        btn.disabled = false;
    })
    .finally(() => clearTimeout(timer));
}

// ============================ MODAL / TOAST ============================
function showModal(title, sub, total, isError) {
    const iconBox = document.getElementById('modal-icon');
    const totalBox = document.getElementById('modal-total-box');
    if(isError) {
        iconBox.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i>';
        iconBox.style.color = 'var(--danger)';
        totalBox.hidden = true;
    } else {
        iconBox.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
        iconBox.style.color = 'var(--success)';
        totalBox.hidden = (total == null);
        if(total != null) {
            document.getElementById('modal-total').textContent = 'S/. ' + Number(total).toFixed(2);
        }
    }
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-sub').textContent = sub || '';
    document.getElementById('modal-exito').classList.add('show');
}

let confirmCb = null;

function confirmDialog(title, msg, onConfirm, opts) {
    opts = opts || {};
    confirmCb = onConfirm;
    document.getElementById('confirm-title').textContent = title;
    document.getElementById('confirm-msg').innerHTML = msg;
    const icon = document.getElementById('confirm-icon');
    const acep = document.getElementById('btn-aceptar');
    if(opts.danger) {
        icon.style.color = 'var(--danger)';
        icon.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i>';
        acep.className = 'btn btn-danger';
    } else {
        icon.style.color = 'var(--text-muted)';
        icon.innerHTML = '<i class="fa-solid fa-circle-question"></i>';
        acep.className = 'btn btn-primary';
    }
    acep.textContent = opts.confirmText || 'Confirmar';
    document.getElementById('modal-confirm').classList.add('show');
}

function aceptarConfirm() {
    const cb = confirmCb;
    cerrarConfirm();
    if(typeof cb === 'function') cb();
}

function cerrarConfirm() {
    confirmCb = null;
    document.getElementById('modal-confirm').classList.remove('show');
}

function cerrarModal() {
    document.getElementById('modal-exito').classList.remove('show');
}

function showToast(msg, type) {
    const t = document.getElementById('toast');
    const icons = {success: 'fa-solid fa-circle-check', error: 'fa-solid fa-circle-exclamation'};
    const icon = icons[type] || 'fa-solid fa-circle-info';
    t.innerHTML = '<i class="' + icon + '"></i> ' + msg;
    t.className = 'toast show ' + (type || '');
    setTimeout(() => t.className = 'toast', 2600);
}

// ============================ LISTENERS / INIT ============================
document.querySelectorAll('.plato-btn').forEach(btn => {
    btn.addEventListener('click', () => agregarPlato(parseInt(btn.dataset.id, 10)));
});

document.querySelectorAll('.mode-link').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        setModo(a.dataset.modo);
    });
});

// Polling de estado de mesas (cada 10s)
setInterval(() => {
    if(estado.modo === 'mesa') cargarMesas();
}, 10000);

// ============================ TOPBAR + SIDEBAR (UI) ============================
function initTopbar() {
    const fmtDate = d => d.toLocaleDateString('es-PE', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    const fmtTime = d => d.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    const elF = document.getElementById('turno-fecha');
    const elH = document.getElementById('turno-hora');
    const upd = () => { const n = new Date(); if(elF) elF.textContent = fmtDate(n); if(elH) elH.textContent = fmtTime(n); };
    upd();
    setInterval(upd, 1000);
}

function initSidebar() {
    const btn = document.getElementById('toggle-sidebar');
    if(btn) btn.addEventListener('click', () => {
        document.body.classList.toggle('sidebar-collapsed');
        try { localStorage.setItem('chilala_sidebar', document.body.classList.contains('sidebar-collapsed') ? '1' : '0'); } catch(e) {}
    });
    document.querySelectorAll('.sidebar .nav-item').forEach(a => {
        const t = a.querySelector('span');
        if(t && !a.title) a.title = t.textContent;
    });
    try {
        if(localStorage.getItem('chilala_sidebar') === '1') document.body.classList.add('sidebar-collapsed');
    } catch(e) {}
}

document.addEventListener('DOMContentLoaded', () => {
    initTopbar();
    initSidebar();
});

// Inicializar modo
setModo(estado.modo);
</script>
</body>
</html>