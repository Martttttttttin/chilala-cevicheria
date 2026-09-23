<?php
// api/liberar_mesa.php
// Confirma el pago de un pedido de mesa: marca la venta como 'pagado'
// (pasa al historial) y libera la mesa.
require_once '../includes/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if(!$data || !isset($data['venta_id'])) {
    echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
    exit;
}

$venta_id = intval($data['venta_id']);

$db = getDB();
$db->begin_transaction();

try {
    $stmtVenta = $db->prepare("SELECT id, estado, mesa_numero FROM ventas WHERE id = ? FOR UPDATE");
    $stmtVenta->bind_param('i', $venta_id);
    $stmtVenta->execute();
    $venta = $stmtVenta->get_result()->fetch_assoc();
    $stmtVenta->close();

    if(!$venta) {
        throw new Exception('La venta no existe');
    }
    if($venta['estado'] === 'pagado') {
        throw new Exception('El pedido ya está pagado');
    }

    $mesa_numero = intval($venta['mesa_numero']);

    $updVenta = $db->prepare("UPDATE ventas SET estado = 'pagado' WHERE id = ?");
    $updVenta->bind_param('i', $venta_id);
    if(!$updVenta->execute()) throw new Exception('Error al confirmar la venta');
    $updVenta->close();

    $updMesa = $db->prepare("UPDATE mesas SET estado = 'libre', venta_id = NULL WHERE numero = ? AND venta_id = ?");
    $updMesa->bind_param('ii', $mesa_numero, $venta_id);
    $updMesa->execute();
    $updMesa->close();

    $db->commit();
    echo json_encode([
        'success'     => true,
        'venta_id'    => $venta_id,
        'mesa_numero' => $mesa_numero,
        'estado'      => 'pagado'
    ]);

} catch(Exception $e) {
    $db->rollback();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$db->close();
?>