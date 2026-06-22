<?php
// pages/historial.php
require_once '../includes/config.php';
$db = getDB();

// Paginación
$pagina = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$por_pagina = 15;
$offset = ($pagina - 1) * $por_pagina;

$total_rows = $db->query("SELECT COUNT(*) as c FROM ventas")->fetch_assoc()['c'];
$total_paginas = ceil($total_rows / $por_pagina);

$ventas_res = $db->query("SELECT * FROM ventas ORDER BY fecha_hora DESC LIMIT $offset, $por_pagina");
$ventas = [];
while($v = $ventas_res->fetch_assoc()) {
    $detalles = $db->query("SELECT * FROM detalle_venta WHERE venta_id={$v['id']}");
    $v['items'] = [];
    while($d = $detalles->fetch_assoc()) $v['items'][] = $d;
    $ventas[] = $v;
}
$db->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - La Chilala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<nav class="navbar">
    <a href="../index.php" class="brand"><img src="../img/chilala-logo.png" alt="La Chilala Cevichería"></a>
    <div class="nav-links">
        <a href="../index.php"><i class="bi bi-cart-plus"></i> Nueva Venta</a>
        <a href="historial.php" class="active"><i class="bi bi-clock-history"></i> Historial</a>
        <a href="admin.php"><i class="bi bi-gear-wide-connected"></i> Administrar</a>
    </div>
</nav>

<div class="container">
    <h2 class="page-title"><i class="bi bi-bar-chart-line"></i> Historial de Ventas & Ganancias</h2>

    <!-- STATS -->
    <div class="stats-row" id="stats-row">
        <div class="stat-card">
            <div class="stat-label">Hoy</div>
            <div class="stat-value" id="stat-hoy">S/. 0</div>
            <div class="stat-sub" id="stat-ventas-hoy">0 ventas</div>
        </div>
        <div class="stat-card green">
            <div class="stat-label">Esta semana</div>
            <div class="stat-value" id="stat-semana">S/. 0</div>
            <div class="stat-sub">últimos 7 días</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-label">Este mes</div>
            <div class="stat-value" id="stat-mes">S/. 0</div>
            <div class="stat-sub"><?= date('F Y') ?></div>
        </div>
        <div class="stat-card blue">
            <div class="stat-label">Total ventas</div>
            <div class="stat-value" id="stat-total">0</div>
            <div class="stat-sub">registros</div>
        </div>
    </div>

    <!-- GRÁFICO -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-title">
            <span id="chart-titulo"><i class="bi bi-graph-up-arrow"></i> Gráfico de Ganancias</span>
            <div style="display:flex; gap:8px;">
                <button class="filter-btn active" onclick="cargarGrafico('hoy', this)">Hoy</button>
                <button class="filter-btn" onclick="cargarGrafico('semana', this)">Semana</button>
                <button class="filter-btn" onclick="cargarGrafico('mes', this)">Mes</button>
                <button class="filter-btn" onclick="cargarGrafico('año', this)">Año</button>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="grafico"></canvas>
        </div>
    </div>

    <!-- TABLA HISTORIAL -->
    <div class="card">
        <div class="card-title"><i class="bi bi-receipt"></i> Ventas Registradas (<?= $total_rows ?>)</div>

        <?php if(empty($ventas)): ?>
        <div style="text-align:center; padding:40px; color:var(--gray);">
            <div style="font-size:2.5rem; color:var(--gray-light);"><i class="bi bi-inbox"></i></div>
            <p>Aún no hay ventas registradas.</p>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha y Hora</th>
                    <th>Productos</th>
                    <th>Para Llevar</th>
                    <th>Total</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($ventas as $v): ?>
            <tr>
                <td><strong>#<?= $v['id'] ?></strong></td>
                <td><?= date('d/m/Y H:i', strtotime($v['fecha_hora'])) ?></td>
                <td><?= count($v['items']) ?> producto(s)</td>
                <td>
                    <?php if($v['para_llevar']): ?>
                        <span class="badge badge-info"><i class="bi bi-bag-check"></i> Sí (+S/.1)</span>
                    <?php else: ?>
                        <span style="color:var(--gray); font-size:0.8rem;">En local</span>
                    <?php endif; ?>
                </td>
                <td><strong style="color:var(--primary); font-size:1rem;">S/. <?= number_format($v['total'], 2) ?></strong></td>
                <td>
                    <button class="btn btn-sm" style="background:#f0f0f0; color:var(--dark);"
                        onclick="toggleDetalle(<?= $v['id'] ?>)">
                        <i class="bi bi-eye"></i> Ver
                    </button>
                </td>
            </tr>
            <tr id="detalle-<?= $v['id'] ?>" style="display:none;">
                <td colspan="6" style="padding:0;">
                    <div style="padding:12px 20px; background:#f8f9fa; border-top:1px solid #e9ecef;">
                        <strong style="font-size:0.8rem; color:var(--gray);">DETALLE DE VENTA:</strong>
                        <ul style="margin-top:8px; padding-left:20px;">
                        <?php foreach($v['items'] as $item): ?>
                            <li style="font-size:0.85rem; margin-bottom:4px;">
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

        <!-- PAGINACIÓN -->
        <?php if($total_paginas > 1): ?>
        <div style="display:flex; justify-content:center; gap:8px; margin-top:20px;">
            <?php for($i=1; $i<=$total_paginas; $i++): ?>
            <a href="?p=<?= $i ?>" class="filter-btn <?= $i==$pagina ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chart = null;

function cargarGrafico(periodo, btn) {
    // Actualizar botones
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    if(btn) btn.classList.add('active');

    fetch('../api/get_stats.php?periodo=' + periodo)
    .then(r => r.json())
    .then(data => {
        // Stats
        const s = data.stats;
        document.getElementById('stat-hoy').textContent = 'S/. ' + parseFloat(s.hoy).toFixed(2);
        document.getElementById('stat-ventas-hoy').textContent = s.ventas_hoy + ' ventas';
        document.getElementById('stat-semana').textContent = 'S/. ' + parseFloat(s.semana).toFixed(2);
        document.getElementById('stat-mes').textContent = 'S/. ' + parseFloat(s.mes).toFixed(2);
        document.getElementById('stat-total').textContent = s.total_ventas;
        document.getElementById('chart-titulo').innerHTML = '<i class="bi bi-graph-up-arrow"></i> ' + data.titulo;

        // Gráfico
        const ctx = document.getElementById('grafico').getContext('2d');
        if(chart) chart.destroy();
        chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Ganancias (S/.)',
                    data: data.valores,
                    backgroundColor: 'rgba(212, 131, 111, 0.15)',
                    borderColor: '#d4836f',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => 'S/. ' + ctx.parsed.y.toFixed(2)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: v => 'S/. ' + v.toFixed(0) },
                        grid: { color: '#f0f0f0' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    });
}

function toggleDetalle(id) {
    const row = document.getElementById('detalle-' + id);
    row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
}

// Cargar al inicio
cargarGrafico('hoy', document.querySelector('.filter-btn.active'));
</script>
</body>
</html>
