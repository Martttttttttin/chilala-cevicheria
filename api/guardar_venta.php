<?php
// api/guardar_venta.php
// Registra ventas: modo 'llevar' (venta directa pagada) o 'mesa' (pedido pendiente).
// Los precios, extras y total se calculan SIEMPRE en el servidor contra la BD.
require_once '../includes/config.php';
header('Content-Type: application/json');

function fail($msg) {
    echo json_encode(['success' => false, 'error' => $msg]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if(!$data || !isset($data['modo']) || !isset($data['items']) || empty($data['items'])) {
    fail('Datos inválidos');
}

$modo = ($data['modo'] === 'mesa') ? 'mesa' : 'llevar';
$itemsRaw = $data['items'];
$para_llevar = ($modo === 'llevar' && !empty($data['para_llevar'])) ? 1 : 0;
$monto_llevar = $para_llevar ? 1.00 : 0.00;
$mesa_numero = isset($data['mesa_numero']) ? intval($data['mesa_numero']) : 0;

$db = getDB();
$db->begin_transaction();

try {
    // --- Validación de mesa (modo mesa) ---
    $mesa_id = null;
    if($modo === 'mesa') {
        if($mesa_numero <= 0) {
            throw new Exception('Selecciona una mesa');
        }
        $stmtMesa = $db->prepare("SELECT id, estado FROM mesas WHERE numero = ? FOR UPDATE");
        if($stmtMesa === false) throw new Exception('Error en consulta de mesa');
        $stmtMesa->bind_param('i', $mesa_numero);
        $stmtMesa->execute();
        $mesa = $stmtMesa->get_result()->fetch_assoc();
        $stmtMesa->close();

        if(!$mesa) {
            throw new Exception('La mesa ' . $mesa_numero . ' no existe');
        }
        if($mesa['estado'] !== 'libre') {
            throw new Exception('La mesa ' . $mesa_numero . ' está ocupada');
        }
        $mesa_id = intval($mesa['id']);
    }

    // --- Recalcular en servidor: precios reales de los platos ---
    $cnt = 0;
    $total_items = 0.0;
    $stmtPlato = $db->prepare("SELECT id, nombre, precio, precio_extra, activo FROM platos WHERE id = ?");
    if($stmtPlato === false) throw new Exception('Error en consulta de platos');

    $stmtDetalle = $db->prepare("INSERT INTO detalle_venta (venta_id, plato_id, nombre_plato, precio_unitario, cantidad, subtotal) VALUES (?, ?, ?, ?, 1, ?)");
    if($stmtDetalle === false) throw new Exception('Error en preparación de detalle');

    foreach($itemsRaw as $item) {
        $pid = isset($item['id']) ? intval($item['id']) : 0;
        $stmtPlato->bind_param('i', $pid);
        $stmtPlato->execute();
        $plato = $stmtPlato->get_result()->fetch_assoc();

        if(!$plato || intval($plato['activo']) !== 1) {
            throw new Exception('Plato inválido en el pedido');
        }

        $precio_unit = floatval($plato['precio']) + floatval($plato['precio_extra']);
        $lineas[] = [
            'plato_id' => $pid,
            'nombre'   => $plato['nombre'],
            'precio'   => $precio_unit
        ];
        $cnt++;
    }
    $stmtPlato->close();
    if($cnt === 0) throw new Exception('Pedido vacío');

    // --- Insertar venta ---
    if($modo === 'mesa') {
        $sqlVenta = "INSERT INTO ventas (total, para_llevar, monto_llevar, tipo_venta, mesa_numero, estado) VALUES (0.00, 0, 0.00, 'mesa', ?, 'pendiente')";
        $stmtVenta = $db->prepare($sqlVenta);
        if($stmtVenta === false) throw new Exception('Error en preparación de venta');
        $stmtVenta->bind_param('i', $mesa_numero);
    } else {
        $sqlVenta = "INSERT INTO ventas (total, para_llevar, monto_llevar, tipo_venta, mesa_numero, estado) VALUES (0.00, ?, ?, 'llevar', NULL, 'pagado')";
        $stmtVenta = $db->prepare($sqlVenta);
        if($stmtVenta === false) throw new Exception('Error en preparación de venta');
        $stmtVenta->bind_param('id', $para_llevar, $monto_llevar);
    }
    if(!$stmtVenta->execute()) throw new Exception('Error al guardar la venta');
    $venta_id = $db->insert_id;
    $stmtVenta->close();

    // --- Insertar detalle (con precios reales) ---
    foreach($lineas as $linea) {
        $total_items += $linea['precio'];
        $stmtDetalle->bind_param('iisdd',
            $venta_id,
            $linea['plato_id'],
            $linea['nombre'],
            $linea['precio'],
            $linea['precio']
        );
        $stmtDetalle->execute();
    }
    $stmtDetalle->close();

    // --- Total real = productos + llevar ---
    $total = $total_items + $monto_llevar;
    $upd = $db->prepare("UPDATE ventas SET total = ? WHERE id = ?");
    $upd->bind_param('di', $total, $venta_id);
    $upd->execute();
    $upd->close();

    // --- Marcar mesa ocupada (modo mesa) ---
    if($modo === 'mesa') {
        $occ = $db->prepare("UPDATE mesas SET estado = 'ocupado', venta_id = ? WHERE id = ?");
        $occ->bind_param('ii', $venta_id, $mesa_id);
        $occ->execute();
        $occ->close();
    }

    $db->commit();
    echo json_encode([
        'success'    => true,
        'venta_id'   => $venta_id,
        'total'      => round($total, 2),
        'modo'       => $modo,
        'mesa_numero'=> $modo === 'mesa' ? $mesa_numero : null,
        'estado'     => $modo === 'mesa' ? 'pendiente' : 'pagado'
    ]);

} catch(Exception $e) {
    if($db->connect_errno === 0) $db->rollback();
    fail($e->getMessage());
}

$db->close();
?>