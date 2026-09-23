<?php
// includes/sidebar.php — Barra lateral compartida
// Espera: $active_page ('pos'|'historial'|'admin'), $modo ('mesa'|'llevar'), $base ('../' o '')
if(!isset($base)) $base = '';
if(!isset($active_page)) $active_page = 'pos';
if(!isset($modo)) $modo = 'mesa';
$modo = ($modo === 'llevar') ? 'llevar' : 'mesa';
?>
<aside class="sidebar" id="sidebar">
    <a href="<?= $base ?>index.php" class="sidebar-logo">
        <img src="<?= $base ?>img/chilala-logo.png" alt="La Chilala Cevichería">
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section">Principal</div>
        <a href="<?= $base ?>index.php?modo=mesa" class="nav-item mode-link <?= ($active_page==='pos' && $modo==='mesa') ? 'active' : '' ?>" data-modo="mesa">
            <i class="fa-solid fa-table fa-fw"></i><span>Venta en Mesa</span>
        </a>
        <a href="<?= $base ?>index.php?modo=llevar" class="nav-item mode-link <?= ($active_page==='pos' && $modo==='llevar') ? 'active' : '' ?>" data-modo="llevar">
            <i class="fa-solid fa-basket-shopping fa-fw"></i><span>Venta para Llevar</span>
        </a>

        <div class="nav-section">Reportes</div>
        <a href="<?= $base ?>pages/historial.php" class="nav-item <?= $active_page==='historial' ? 'active' : '' ?>">
            <i class="fa-solid fa-clock-rotate-left fa-fw"></i><span>Historial Ventas</span>
        </a>

        <div class="nav-section">Configuración</div>
        <a href="<?= $base ?>pages/admin.php" class="nav-item <?= $active_page==='admin' ? 'active' : '' ?>">
            <i class="fa-solid fa-sliders fa-fw"></i><span>Administrar Menú</span>
        </a>
    </nav>

    <div class="sidebar-foot">
        <span class="dot"></span> Sistema POS La Chilala
    </div>
</aside>