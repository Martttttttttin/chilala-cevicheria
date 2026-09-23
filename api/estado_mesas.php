<?php
// api/estado_mesas.php
// Devuelve JSON con el estado actual de todas las mesas y, si están ocupadas,
// el detalle del pedido pendiente (para poder restaurarlo y cobrarlo).
require_once '../includes/config.php';
header('Content-Type: application/json');

$db = getDB();

$res = $db->query("SELECT id, numero, estado, venta_id FROM mesas ORDER BY numero ASC");
$mesas = [];
while($m = $res->fetch_assoc()) {
    $mesa = [
        'id'       => intval($m['id']),
        'numero'   => intval($m['numero']),
        'estado'   => $m['estado'],
        'venta_id' => $m['venta_id'] ? intval($m['venta_id']) : null,
        'total'    => null,
        'fecha_hora' => null,
        'items'    => []
    ];

    if($m['venta_id']) {
        $v = $db->query("SELECT id, total, fecha_hora FROM ventas WHERE id = " . intval($m['venta_id']))
                ->fetch_assoc();
        if($v) {
            $mesa['total'] = round(floatval($v['total']), 2);
            $mesa['fecha_hora'] = $v['fecha_hora'];

            $det = $db->query("SELECT plato_id, nombre_plato, precio_unitario FROM detalle_venta WHERE venta_id = " . intval($m['venta_id']));
            while($d = $det->fetch_assoc()) {
                $mesa['items'][] = [
                    'plato_id'      => intval($d['plato_id']),
                    'nombre_plato'  => $d['nombre_plato'],
                    'precio_unitario' => round(floatval($d['precio_unitario']), 2)
                ];
            }
        }
    }

    $mesas[] = $mesa;
}

$db->close();

echo json_encode([
    'success' => true,
    'mesas'   => $mesas,
    'timestamp' => date('Y-m-d H:i:s')
]);
?>