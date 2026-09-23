<?php
// pages/historial.php
require_once '../includes/config.php';
$db = getDB();

// Paginación (solo ventas pagadas: el historial real)
$pagina = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$por_pagina = 15;
$offset = ($pagina - 1) * $por_pagina;

$total_rows = $db->query("SELECT COUNT(*) as c FROM ventas WHERE estado='pagado'")->fetch_assoc()['c'];
$total_paginas = ceil($total_rows / $por_pagina);

$ventas_res = $db->query("SELECT * FROM ventas WHERE estado='pagado' ORDER BY fecha_hora DESC LIMIT $offset, $por_pagina");
$ventas = [];
while($v = $ventas_res->fetch_assoc()) {
    $detalles = $db->query("SELECT * FROM detalle_venta WHERE venta_id=" . intval($v['id']));
    $v['items'] = [];
    while($d = $detalles->fetch_assoc()) $v['items'][] = $d;
    $ventas[] = $v;
}

// --- Variaciones KPI (visual) ---
$var = $db->query("SELECT
        COALESCE((SELECT SUM(total) FROM ventas WHERE DATE(fecha_hora)=CURDATE() AND estado='pagado'),0) as hoy,
        COALESCE((SELECT SUM(total) FROM ventas WHERE DATE(fecha_hora)=DATE_SUB(CURDATE(), INTERVAL 1 DAY) AND estado='pagado'),0) as ayer,
        COALESCE((SELECT SUM(total) FROM ventas WHERE fecha_hora >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND estado='pagado'),0) as semana,
        COALESCE((SELECT SUM(total) FROM ventas WHERE fecha_hora >= DATE_SUB(CURDATE(), INTERVAL 13 DAY) AND fecha_hora < DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND estado='pagado'),0) as semana_prev
    ")->fetch_assoc();
$prevY = date('Y'); $prevM = intval(date('m')) - 1;
if($prevM === 0) { $prevM = 12; $prevY--; }
$var2 = $db->query("SELECT
        COALESCE((SELECT SUM(total) FROM ventas WHERE MONTH(fecha_hora)=MONTH(CURDATE()) AND YEAR(fecha_hora)=YEAR(CURDATE()) AND estado='pagado'),0) as mes,
        COALESCE((SELECT SUM(total) FROM ventas WHERE MONTH(fecha_hora)=$prevM AND YEAR(fecha_hora)=$prevY AND estado='pagado'),0) as mes_prev
    ")->fetch_assoc();

function delta($actual, $anterior) {
    $pct = ($anterior > 0) ? round(($actual - $anterior) / $anterior * 100, 1) : ($actual > 0 ? 100 : 0);
    $up = $pct >= 0;
    return '<span class="kpi-delta ' . ($up ? 'up' : 'down') . '">' .
           '<i class="' . ($up ? 'fa-solid fa-arrow-trend-up' : 'fa-solid fa-arrow-trend-down') . '"></i> ' .
           abs($pct) . '%</span>';
}

// --- Canales de venta (para gráfico de barras) ---
$canales = ['mesa' => 0, 'llevar' => 0];
$res = $db->query("SELECT tipo_venta, COALESCE(SUM(total),0) as total FROM ventas WHERE estado='pagado' GROUP BY tipo_venta");
while($r = $res->fetch_assoc()) $canales[$r['tipo_venta']] = round(floatval($r['total']), 2);

// --- Distribución por categorías (para dona) ---
$categorias_dist = [];
$res = $db->query("SELECT c.nombre, COALESCE(SUM(d.subtotal),0) as total
        FROM detalle_venta d
        JOIN ventas v ON d.venta_id=v.id
        JOIN platos p ON d.plato_id=p.id
        JOIN categorias c ON p.categoria_id=c.id
        WHERE v.estado='pagado'
        GROUP BY c.id, c.nombre
        ORDER BY total DESC
        LIMIT 5");
while($r = $res->fetch_assoc()) {
    $categorias_dist[] = ['nombre' => $r['nombre'], 'total' => round(floatval($r['total']), 2)];
}

$db->close();

$active_page = 'historial';
$base = '../';
$modo = ($_GET['modo'] ?? '') === 'llevar' ? 'llevar' : 'mesa';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - La Chilala</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="app-main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="btn-icon" id="toggle-sidebar" title="Mostrar / ocultar menú">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <span class="topbar-title"><i class="fa-solid fa-chart-line" style="color:var(--teal); margin-right:8px;"></i>Historial de Ventas</span>
                    <span class="topbar-subtitle">Reportes y Ganancias</span>
                </div>
            </div>
            <div class="topbar-right">
                <span class="topbar-chip"><i class="fa-solid fa-clock"></i> <span id="turno-hora">--:--:--</span></span>
                <span class="topbar-chip text-chip"><i class="fa-solid fa-calendar-days"></i> <span id="turno-fecha">--</span></span>
            </div>
        </header>

        <div class="app-content">
            <div class="page-wrap">

                <!-- KPI CARDS -->
                <div class="kpi-row">
                    <div class="kpi-card">
                        <div class="kpi-icon"><i class="fa-solid fa-coins"></i></div>
                        <div class="kpi-body">
                            <div class="kpi-label">Ventas Hoy</div>
                            <div class="kpi-value" id="stat-hoy">S/. 0.00</div>
                            <div class="kpi-sub">
                                <span id="stat-ventas-hoy">0 ventas</span>
                                <?= delta($var['hoy'], $var['ayer']) ?>
                            </div>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon navy"><i class="fa-solid fa-calendar-week"></i></div>
                        <div class="kpi-body">
                            <div class="kpi-label">Esta Semana</div>
                            <div class="kpi-value" id="stat-semana">S/. 0.00</div>
                            <div class="kpi-sub">
                                <span>últimos 7 días</span>
                                <?= delta($var['semana'], $var['semana_prev']) ?>
                            </div>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon blue"><i class="fa-solid fa-arrow-trend-up"></i></div>
                        <div class="kpi-body">
                            <div class="kpi-label">Este Mes</div>
                            <div class="kpi-value" id="stat-mes">S/. 0.00</div>
                            <div class="kpi-sub">
                                <span><?= date('F Y') ?></span>
                                <?= delta($var2['mes'], $var2['mes_prev']) ?>
                            </div>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon green"><i class="fa-solid fa-receipt"></i></div>
                        <div class="kpi-body">
                            <div class="kpi-label">Total Ventas</div>
                            <div class="kpi-value" id="stat-total">0</div>
                            <div class="kpi-sub"><span>registros pagados</span></div>
                        </div>
                    </div>
                </div>

                <!-- GRÁFICOS -->
                <div class="row g-3 mb-3">
                    <div class="col-lg-8">
                        <div class="card h-100">
                            <div class="card-title d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span id="chart-titulo"><i class="fa-solid fa-arrow-trend-up"></i> Gráfico de Ganancias</span>
                                <div>
                                    <button class="filter-btn active" onclick="cargarGrafico('hoy', this)">Hoy</button>
                                    <button class="filter-btn" onclick="cargarGrafico('semana', this)">Semana</button>
                                    <button class="filter-btn" onclick="cargarGrafico('mes', this)">Mes</button>
                                    <button class="filter-btn" onclick="cargarGrafico('año', this)">Año</button>
                                </div>
                            </div>
                            <div class="chart-box">
                                <canvas id="grafico"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card h-100">
                            <div class="card-title"><i class="fa-solid fa-chart-pie"></i> Distribución por Categoría</div>
                            <div class="chart-box">
                                <canvas id="grafico-dona"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-title"><i class="fa-solid fa-chart-column"></i> Canales de Venta</div>
                            <div class="chart-box chart-box-sm" id="box-canal">
                                <canvas id="grafico-canal"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-title"><i class="fa-solid fa-trophy"></i> Top Categorías</div>
                            <div id="top-cats" style="min-height:280px;"></div>
                        </div>
                    </div>
                </div>

                <!-- TABLA HISTORIAL -->
                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-receipt"></i> Ventas Registradas (<?= $total_rows ?>)</div>

                    <?php if(empty($ventas)): ?>
                    <div class="empty-state">
<div><i class="fa-solid fa-inbox"></i></div>
                        <p>Aún no hay ventas registradas.</p>
                    </div>
                    <?php else: ?>
                    <div class="table-container">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Fecha y Hora</th>
                                <th>Tipo</th>
                                <th>Productos</th>
                                <th>Para Llevar</th>
                                <th>Total</th>
                                <th>Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($ventas as $v): ?>
                        <tr>
                            <td><strong style="color:var(--text-primary);">#<?= $v['id'] ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($v['fecha_hora'])) ?></td>
                            <td>
                                <?php if($v['tipo_venta'] === 'mesa'): ?>
                                    <span class="badge badge-mesa"><i class="fa-solid fa-table"></i> Mesa #<?= htmlspecialchars($v['mesa_numero']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-info"><i class="fa-solid fa-basket-shopping"></i> Para llevar</span>
                                <?php endif; ?>
                            </td>
                            <td><?= count($v['items']) ?> producto(s)</td>
                            <td>
                                <?php if($v['para_llevar']): ?>
                                    <span class="badge badge-success"><i class="fa-solid fa-basket-shopping"></i> Sí (+S/.1)</span>
                                <?php else: ?>
                                    <span class="badge badge-muted">En local</span>
                                <?php endif; ?>
                            </td>
                            <td><strong style="color:var(--teal); font-size:0.95rem;">S/. <?= number_format($v['total'], 2) ?></strong></td>
                            <td>
                                <button class="btn btn-light btn-sm"
                                    onclick="toggleDetalle(<?= $v['id'] ?>)">
                                    <i class="fa-solid fa-eye"></i> Ver
                                </button>
                            </td>
                        </tr>
                        <tr id="detalle-<?= $v['id'] ?>" class="d-none">
                            <td colspan="7" style="padding:0;">
                                <div class="detalle-wrap">
                                    <strong class="label">DETALLE DE VENTA:</strong>
                                    <ul>
                                    <?php foreach($v['items'] as $item): ?>
                                        <li>
                                            <?= htmlspecialchars($item['nombre_plato']) ?>
                                            — <strong>S/. <?= number_format($item['precio_unitario'], 2) ?></strong>
                                        </li>
                                    <?php endforeach; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>

                    <!-- PAGINACIÓN -->
                    <?php if($total_paginas > 1): ?>
                    <nav>
                        <ul class="pagination">
                            <?php for($i=1; $i<=$total_paginas; $i++): ?>
                            <li class="page-item <?= $i==$pagina ? 'active' : '' ?>">
                                <a class="page-link" href="?p=<?= $i ?>"><?= $i ?></a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../js/chart.min.js"></script>
<script>
let chart = null;
let chartDona = null;
let chartCanal = null;

const CATS_DATA = <?= json_encode($categorias_dist, JSON_UNESCAPED_UNICODE) ?>;
const CANALES_DATA = <?= json_encode($canales) ?>;

// ============================ GRÁFICO PRINCIPAL (línea) ============================
function cargarGrafico(periodo, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    if(btn) btn.classList.add('active');

    fetch('../api/get_stats.php?periodo=' + encodeURIComponent(periodo))
    .then(r => r.json())
    .then(data => {
        const s = data.stats;
        document.getElementById('stat-hoy').textContent = 'S/. ' + parseFloat(s.hoy).toFixed(2);
        document.getElementById('stat-ventas-hoy').textContent = s.ventas_hoy + ' ventas';
        document.getElementById('stat-semana').textContent = 'S/. ' + parseFloat(s.semana).toFixed(2);
        document.getElementById('stat-mes').textContent = 'S/. ' + parseFloat(s.mes).toFixed(2);
        document.getElementById('stat-total').textContent = s.total_ventas;
        document.getElementById('chart-titulo').innerHTML = '<i class="fa-solid fa-arrow-trend-up"></i> ' + data.titulo;

        const ctx = document.getElementById('grafico').getContext('2d');
        if(chart) chart.destroy();
        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Ganancias (S/.)',
                    data: data.valores,
                    backgroundColor: 'rgba(43,191,179,0.12)',
                    borderColor: '#2BBFB3',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#2BBFB3',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1B2A3B',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => 'S/. ' + ctx.parsed.y.toFixed(2)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#EDF2F7' },
                        ticks: { callback: v => 'S/. ' + v.toFixed(0), color: '#8A9BB0' }
                    },
                    x: { grid: { display: false }, ticks: { color: '#8A9BB0' } }
                }
            }
        });
    });
}

// ============================ DONA (categorías) ============================
function renderDona() {
    const ctx = document.getElementById('grafico-dona').getContext('2d');
    const hasData = CATS_DATA.length > 0;
    const labels = hasData ? CATS_DATA.map(c => c.nombre) : ['Sin ventas'];
    const values = hasData ? CATS_DATA.map(c => c.total) : [1];
    const colors = hasData
        ? ['#2BBFB3', '#1B3A5C', '#1A6B80', '#82C4E0', '#B8DFF0']
        : ['#E8ECF0'];

    chartDona = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: colors,
                borderColor: '#fff',
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#4A5568', font: { size: 11 }, padding: 14, usePointStyle: true, pointStyle: 'circle' }
                },
                tooltip: {
                    backgroundColor: '#1B2A3B',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            if(!hasData) return 'Sin registros aún';
                            const pct = total > 0 ? Math.round(ctx.parsed / total * 100) : 0;
                            return ' ' + ctx.label + ': S/. ' + Number(ctx.parsed).toFixed(2) + ' (' + pct + '%)';
                        }
                    }
                }
            }
        }
    });
}

// ============================ BARRAS (canales) ============================
function renderCanal() {
    const ctx = document.getElementById('grafico-canal').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 300);
    grad.addColorStop(0, '#2BBFB3');
    grad.addColorStop(1, '#2E6DA4');

    chartCanal = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mesa', 'Para Llevar'],
            datasets: [{
                label: 'Ganancias (S/.)',
                data: [CANALES_DATA.mesa, CANALES_DATA.llevar],
                backgroundColor: grad,
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 90
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1B2A3B',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: { label: ctx => 'S/. ' + ctx.parsed.y.toFixed(2) }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#EDF2F7' },
                    ticks: { callback: v => 'S/. ' + v.toFixed(0), color: '#8A9BB0' }
                },
                x: { grid: { display: false }, ticks: { color: '#4A5568' } }
            }
        }
    });
}

// ============================ TOP CATEGORÍAS (lista) ============================
function renderTopCats() {
    const box = document.getElementById('top-cats');
    if(CATS_DATA.length === 0) {
        box.innerHTML = '<div class="empty-state"><div><i class="fa-solid fa-inbox"></i></div><p>Sin registros para mostrar.</p></div>';
        return;
    }
    const max = CATS_DATA[0].total || 1;
    let html = '';
    const icons = ['fa-solid fa-trophy', 'fa-solid fa-award', 'fa-solid fa-medal', 'fa-solid fa-star', 'fa-solid fa-heart'];
    const barColors = ['#2BBFB3', '#1B3A5C', '#2E6DA4', '#82C4E0', '#B8DFF0'];
    CATS_DATA.forEach((c, i) => {
        const pct = Math.round(c.total / max * 100);
        html += '<div class="d-flex align-items-center gap-3 mb-3">' +
            '<div class="kpi-icon" style="width:36px;height:36px;font-size:0.95rem;background:' + barColors[i] + ';color:#fff;"><i class="' + (icons[i] || 'fa-solid fa-circle') + '"></i></div>' +
            '<div class="flex-grow-1">' +
                '<div class="d-flex justify-content-between mb-1">' +
                    '<span style="font-size:0.82rem;font-weight:600;color:var(--text-primary);">' + c.nombre + '</span>' +
                    '<strong style="font-size:0.8rem;color:var(--teal-dark);">S/. ' + c.total.toFixed(2) + '</strong>' +
                '</div>' +
                '<div class="progress" style="height:7px;border-radius:6px;background:var(--page-bg);">' +
                    '<div class="progress-bar" style="width:' + pct + '%;background:' + barColors[i] + ';border-radius:6px;"></div>' +
                '</div>' +
            '</div>' +
        '</div>';
    });
    box.innerHTML = html;
}

// ============================ DETALLE ============================
function toggleDetalle(id) {
    const row = document.getElementById('detalle-' + id);
    if(row) row.classList.toggle('d-none');
}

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
    renderDona();
    renderCanal();
    renderTopCats();
    cargarGrafico('hoy', document.querySelector('.filter-btn.active'));
});
</script>
</body>
</html>