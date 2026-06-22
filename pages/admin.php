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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar - La Chilala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="../index.php" class="brand"><img src="../img/chilala-logo.png" alt="La Chilala Cevichería"></a>
    <div class="nav-links">
        <a href="../index.php"><i class="bi bi-cart-plus"></i> Nueva Venta</a>
        <a href="historial.php"><i class="bi bi-clock-history"></i> Historial</a>
        <a href="admin.php" class="active"><i class="bi bi-gear-wide-connected"></i> Administrar</a>
    </div>
</nav>

<div class="container">
    <h2 class="page-title"><i class="bi bi-gear-wide-connected"></i> Administración del Menú</h2>

    <?php if(isset($_GET['ok'])): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i> <?= $_GET['ok'] === 'guardado' ? 'Guardado correctamente' : 'Eliminado correctamente' ?>
    </div>
    <?php endif; ?>

    <!-- TABS -->
    <div style="display:flex; gap:8px; margin-bottom:24px;">
        <a href="admin.php?tab=platos" class="filter-btn <?= $tab==='platos' ? 'active' : '' ?>"><i class="bi bi-dish"></i> Platos</a>
        <a href="admin.php?tab=cats" class="filter-btn <?= $tab==='cats' ? 'active' : '' ?>"><i class="bi bi-folder"></i> Categorías</a>
    </div>

    <?php if($tab === 'platos'): ?>
    <!-- ===== PLATOS ===== -->
    <div class="admin-grid">

        <!-- FORMULARIO -->
        <div class="card">
            <div class="card-title">
                <?= $edit_plato ? '<i class="bi bi-pencil-fill"></i> Editar Plato' : '<i class="bi bi-plus-circle-fill"></i> Nuevo Plato' ?>
            </div>
            <form method="POST" action="admin.php">
                <input type="hidden" name="action" value="save_plato">
                <input type="hidden" name="id" value="<?= $edit_plato['id'] ?? 0 ?>">

                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria_id" class="form-control" required>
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
                    <small style="color:var(--gray); font-size:0.75rem;">Pon 0 si el precio está incluido en la categoría</small>
                </div>

                <div class="form-group">
                    <label>Precio Extra (S/.) <small style="font-weight:400">(opcional)</small></label>
                    <input type="number" name="precio_extra" class="form-control" step="0.50" min="0"
                        value="<?= $edit_plato['precio_extra'] ?? '0.00' ?>"
                        placeholder="0.00">
                    <small style="color:var(--gray); font-size:0.75rem;">Ej: +3.00 para Ceviche de Entrada</small>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> <?= $edit_plato ? 'Actualizar' : 'Agregar Plato' ?>
                    </button>
                    <?php if($edit_plato): ?>
                    <a href="admin.php?tab=platos" class="btn btn-danger"><i class="bi bi-x-lg"></i> Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- LISTA PLATOS -->
        <div class="card">
            <div class="card-title"><i class="bi bi-dish"></i> Platos Activos (<?= count($platos) ?>)</div>
            <div class="table-container">
                <table class="table">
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
                        <td><span style="font-size:0.75rem; color:var(--gray);"><?= htmlspecialchars($p['cat_nombre']) ?></span></td>
                        <td>
                            <strong style="color:var(--primary);">S/.<?= number_format($p['precio'],2) ?></strong>
                            <?php if($p['precio_extra']>0): ?>
                            <small style="color:var(--secondary); display:block;">+<?= number_format($p['precio_extra'],2) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="admin.php?tab=platos&edit_plato=<?= $p['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                            <a href="admin.php?del_plato=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar este plato?')"><i class="bi bi-trash-fill"></i></a>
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
                <?= $edit_cat ? '<i class="bi bi-pencil-fill"></i> Editar Categoría' : '<i class="bi bi-plus-circle-fill"></i> Nueva Categoría' ?>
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
                    <label>Descripción <small style="font-weight:400">(opcional)</small></label>
                    <input type="text" name="descripcion" class="form-control"
                        value="<?= htmlspecialchars($edit_cat['descripcion'] ?? '') ?>"
                        placeholder="Descripción breve">
                </div>

                <div class="form-group">
                    <label>Orden de Aparición</label>
                    <input type="number" name="orden" class="form-control" min="0"
                        value="<?= $edit_cat['orden'] ?? count($categorias)+1 ?>">
                    <small style="color:var(--gray); font-size:0.75rem;">Número menor aparece primero</small>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> <?= $edit_cat ? 'Actualizar' : 'Agregar' ?>
                    </button>
                    <?php if($edit_cat): ?>
                    <a href="admin.php?tab=cats" class="btn btn-danger"><i class="bi bi-x-lg"></i> Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- LISTA CATS -->
        <div class="card">
            <div class="card-title"><i class="bi bi-folder"></i> Categorías (<?= count($categorias) ?>)</div>
            <table class="table">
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
                    <td><strong><?= $c['orden'] ?></strong></td>
                    <td><?= htmlspecialchars($c['nombre']) ?></td>
                    <td style="font-size:0.8rem; color:var(--gray);"><?= htmlspecialchars($c['descripcion']) ?></td>
                    <td>
                        <a href="admin.php?tab=cats&edit_cat=<?= $c['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                        <a href="admin.php?del_cat=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar esta categoría?')"><i class="bi bi-trash-fill"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

</div>
</body>
</html>
