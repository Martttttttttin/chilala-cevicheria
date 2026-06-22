<?php
// api/guardar_venta.php
require_once '../includes/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if(!$data || !isset($data['items']) || empty($data['items'])) {
    echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
    exit;
}

$db = getDB();
$db->begin_transaction();

try {
    $total = floatval($data['total']);
    $llevar = intval($data['para_llevar']);
    $monto_llevar = $llevar ? 1.00 : 0.00;

    $stmt = $db->prepare("INSERT INTO ventas (total, para_llevar, monto_llevar) VALUES (?, ?, ?)");
    $stmt->bind_param('did', $total, $llevar, $monto_llevar);
    $stmt->execute();
    $venta_id = $db->insert_id;
    $stmt->close();

    $stmt2 = $db->prepare("INSERT INTO detalle_venta (venta_id, plato_id, nombre_plato, precio_unitario, cantidad, subtotal) VALUES (?, ?, ?, ?, 1, ?)");
    foreach($data['items'] as $item) {
        $pid = intval($item['id']);
        $nombre = $item['nombre'];
        $precio = floatval($item['precio']);
        $stmt2->bind_param('iisdd', $venta_id, $pid, $nombre, $precio, $precio);
        $stmt2->execute();
    }
    $stmt2->close();

    $db->commit();
    echo json_encode(['success' => true, 'venta_id' => $venta_id]);

} catch(Exception $e) {
    $db->rollback();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$db->close();
?>
