<?php
// pages/admin.php
require_once '../includes/config.php';
$db = getDB();

// --- ACCIONES CRUD ---

// Eliminar plato
if(isset($_GET['del_plato'])) {
    $id = intval($_GET['del_plato']);
    $db->query("UPDATE platos SET activo=0 WHERE id=$id");
    header('Location: admin.php?tab=platos&ok=eliminado');
    exit;
}

// Eliminar categoría
if(isset($_GET['del_cat'])) {
    $id = intval($_GET['del_cat']);
    $db->query("UPDATE categorias SET activo=0 WHERE id=$id");
    header('Location: admin.php?tab=cats&ok=eliminado');
    exit;
}

// Guardar/Editar plato
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])) {

    if($_POST['action']==='save_plato') {
        $id = intval($_POST['id'] ?? 0);
        $cat_id = intval($_POST['categoria_id']);
        $nombre = $db->real_escape_string(trim($_POST['nombre']));
        $precio = floatval($_POST['precio']);
        $extra = floatval($_POST['precio_extra'] ?? 0);

        if($id > 0) {
            $db->query("UPDATE platos SET categoria_id=$cat_id, nombre='$nombre', precio=$precio, precio_extra=$extra WHERE id=$id");
        } else {
            $db->query("INSERT INTO platos (categoria_id, nombre, precio, precio_extra) VALUES ($cat_id, '$nombre', $precio, $extra)");
        }
        header('Location: admin.php?tab=platos&ok=guardado');
        exit;
    }

    if($_POST['action']==='save_cat') {
        $id = intval($_POST['id'] ?? 0);
        $nombre = $db->real_escape_string(trim($_POST['nombre']));
        $desc = $db->real_escape_string(trim($_POST['descripcion'] ?? ''));
        $orden = intval($_POST['orden'] ?? 0);

        if($id > 0) {
            $db->query("UPDATE categorias SET nombre='$nombre', descripcion='$desc', orden=$orden WHERE id=$id");
        } else {
            $db->query("INSERT INTO categorias (nombre, descripcion, orden) VALUES ('$nombre', '$desc', $orden)");
        }
        header('Location: admin.php?tab=cats&ok=guardado');
        exit;
    }
}

// Cargar datos para editar
$edit_plato = null;
$edit_cat = null;
if(isset($_GET['edit_plato'])) {
    $r = $db->query("SELECT * FROM platos WHERE id=".intval($_GET['edit_plato']));
    $edit_plato = $r->fetch_assoc();
}
if(isset($_GET['edit_cat'])) {
    $r = $db->query("SELECT * FROM categorias WHERE id=".intval($_GET['edit_cat']));
    $edit_cat = $r->fetch_assoc();
}

// Datos
$categorias = [];
$res = $db->query("SELECT * FROM categorias WHERE activo=1 ORDER BY orden");
while($r = $res->fetch_assoc()) $categorias[] = $r;

$platos = [];
$res2 = $db->query("SELECT p.*, c.nombre as cat_nombre FROM platos p
    JOIN categorias c ON p.categoria_id=c.id
    WHERE p.activo=1 ORDER BY c.orden, p.nombre");
while($r = $res2->fetch_assoc()) $platos[] = $r;

$tab = $_GET['tab'] ?? 'platos';
$db->close();

$active_page = 'admin';
$base = '../';
$modo = ($_GET['modo'] ?? '') === 'llevar' ? 'llevar' : 'mesa';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar - La Chilala</title>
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
                    <span class="topbar-title"><i class="fa-solid fa-sliders" style="color:var(--teal); margin-right:8px;"></i>Administración del Menú</span>
                    <span class="topbar-subtitle">Platos y Categorías</span>
                </div>
            </div>
            <div class="topbar-right">
                <span class="topbar-chip"><i class="fa-solid fa-clock"></i> <span id="turno-hora">--:--:--</span></span>
                <span class="topbar-chip text-chip"><i class="fa-solid fa-calendar-days"></i> <span id="turno-fecha">--</span></span>
            </div>
        </header>

        <div class="app-content">
            <div class="page-wrap">

                <?php if(isset($_GET['ok'])): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> <?= $_GET['ok'] === 'guardado' ? 'Guardado correctamente' : 'Eliminado correctamente' ?>
                </div>
                <?php endif; ?>

                <!-- TABS -->
                <ul class="nav nav-pills gap-2 mb-4">
                    <li class="nav-item">
                        <a class="nav-link <?= $tab==='platos' ? 'active' : '' ?>" href="admin.php?tab=platos">
<i class="fa-solid fa-utensils"></i> Platos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $tab==='cats' ? 'active' : '' ?>" href="admin.php?tab=cats">
<i class="fa-solid fa-folder-open"></i> Categorías
                        </a>
                    </li>
                </ul>

                <?php if($tab === 'platos'): ?>
                <!-- ===== PLATOS ===== -->
                <div class="admin-grid">

                    <!-- FORMULARIO -->
                    <div class="card">
                        <div class="card-title">
                            <?= $edit_plato ? '<span><i class="fa-solid fa-pen"></i> Editar Plato</span>' : '<span><i class="fa-solid fa-circle-plus"></i> Nuevo Plato</span>' ?>
                        </div>
                        <form method="POST" action="admin.php">
                            <input type="hidden" name="action" value="save_plato">
                            <input type="hidden" name="id" value="<?= $edit_plato['id'] ?? 0 ?>">

                            <div class="form-group">
                                <label>Categoría</label>
                                <select name="categoria_id" class="form-select" required>
                                    <option value="">— Seleccionar —</option>
                                    <?php foreach($categorias as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= ($edit_plato['categoria_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['nombre']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Nombre del Plato</label>
                                <input type="text" name="nombre" class="form-control"
                                    value="<?= htmlspecialchars($edit_plato['nombre'] ?? '') ?>"
                                    placeholder="Ej: Ceviche Mixto" required>
                            </div>

                            <div class="form-group">
                                <label>Precio (S/.)</label>
                                <input type="number" name="precio" class="form-control" step="0.50" min="0"
                                    value="<?= $edit_plato['precio'] ?? '0.00' ?>"
                                    placeholder="0.00" required>
                                <div class="form-hint">Pon 0 si el precio está incluido en la categoría</div>
                            </div>

                            <div class="form-group">
                                <label>Precio Extra (S/.) <small style="font-weight:400; text-transform:none;">(opcional)</small></label>
                                <input type="number" name="precio_extra" class="form-control" step="0.50" min="0"
                                    value="<?= $edit_plato['precio_extra'] ?? '0.00' ?>"
                                    placeholder="0.00">
                                <div class="form-hint">Ej: +3.00 para Ceviche de Entrada</div>
                            </div>

                            <div class="d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-check"></i> <?= $edit_plato ? 'Actualizar' : 'Agregar Plato' ?>
                                </button>
                                <?php if($edit_plato): ?>
                                <a href="admin.php?tab=platos" class="btn btn-outline-danger"><i class="fa-solid fa-xmark"></i> Cancelar</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>

                    <!-- LISTA PLATOS -->
                    <div class="card">
                        <div class="card-title"><i class="fa-solid fa-utensils"></i> Platos Activos (<?= count($platos) ?>)</div>
                        <div class="table-container">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Categoría</th>
                                        <th>Precio</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach($platos as $p): ?>
                                <tr>
                                    <td style="font-size:0.8rem;"><?= htmlspecialchars($p['nombre']) ?></td>
                                    <td><span style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($p['cat_nombre']) ?></span></td>
                                    <td>
                                        <strong style="color:var(--teal);">S/.<?= number_format($p['precio'],2) ?></strong>
                                        <?php if($p['precio_extra']>0): ?>
                                        <small style="color:var(--blue-mid); display:block;">+<?= number_format($p['precio_extra'],2) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="admin.php?tab=platos&edit_plato=<?= $p['id'] ?>" class="btn btn-light btn-sm"><i class="fa-solid fa-pen"></i></a>
                                        <a href="admin.php?del_plato=<?= $p['id'] ?>" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('¿Eliminar este plato?')"><i class="fa-solid fa-trash-can"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php else: ?>
                <!-- ===== CATEGORÍAS ===== -->
                <div class="admin-grid">

                    <!-- FORMULARIO CAT -->
                    <div class="card">
                        <div class="card-title">
                            <?= $edit_cat ? '<span><i class="fa-solid fa-pen"></i> Editar Categoría</span>' : '<span><i class="fa-solid fa-circle-plus"></i> Nueva Categoría</span>' ?>
                        </div>
                        <form method="POST" action="admin.php">
                            <input type="hidden" name="action" value="save_cat">
                            <input type="hidden" name="id" value="<?= $edit_cat['id'] ?? 0 ?>">

                            <div class="form-group">
                                <label>Nombre de Categoría</label>
                                <input type="text" name="nombre" class="form-control"
                                    value="<?= htmlspecialchars($edit_cat['nombre'] ?? '') ?>"
                                    placeholder="Ej: Entrada, Fondo S/.13..." required>
                            </div>

                            <div class="form-group">
                                <label>Descripción <small style="font-weight:400; text-transform:none;">(opcional)</small></label>
                                <input type="text" name="descripcion" class="form-control"
                                    value="<?= htmlspecialchars($edit_cat['descripcion'] ?? '') ?>"
                                    placeholder="Descripción breve">
                            </div>

                            <div class="form-group">
                                <label>Orden de Aparición</label>
                                <input type="number" name="orden" class="form-control" min="0"
                                    value="<?= $edit_cat['orden'] ?? count($categorias)+1 ?>">
                                <div class="form-hint">Número menor aparece primero</div>
                            </div>

                            <div class="d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-check"></i> <?= $edit_cat ? 'Actualizar' : 'Agregar' ?>
                                </button>
                                <?php if($edit_cat): ?>
                                <a href="admin.php?tab=cats" class="btn btn-outline-danger"><i class="fa-solid fa-xmark"></i> Cancelar</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>

                    <!-- LISTA CATS -->
                    <div class="card">
                        <div class="card-title"><i class="fa-solid fa-folder-open"></i> Categorías (<?= count($categorias) ?>)</div>
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Orden</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach($categorias as $c): ?>
                            <tr>
                                <td><span class="badge badge-primary"><?= $c['orden'] ?></span></td>
                                <td><?= htmlspecialchars($c['nombre']) ?></td>
                                <td style="font-size:0.8rem; color:var(--text-muted);"><?= htmlspecialchars($c['descripcion']) ?></td>
                                <td>
                                    <a href="admin.php?tab=cats&edit_cat=<?= $c['id'] ?>" class="btn btn-light btn-sm"><i class="fa-solid fa-pen"></i></a>
                                    <a href="admin.php?del_cat=<?= $c['id'] ?>" class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('¿Eliminar esta categoría?')"><i class="fa-solid fa-trash-can"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </main>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script>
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
</script>
</body>
</html>