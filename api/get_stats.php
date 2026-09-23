<?php
// api/get_stats.php
require_once '../includes/config.php';
header('Content-Type: application/json');

$db = getDB();
$periodo = $_GET['periodo'] ?? 'semana';

$labels = [];
$valores = [];

switch($periodo) {
    case 'hoy':
        // Ventas por hora del día de hoy
        $hoy = date('Y-m-d');
        $sql = "SELECT HOUR(fecha_hora) as hora, SUM(total) as total, COUNT(*) as ventas
                FROM ventas WHERE DATE(fecha_hora) = '$hoy' AND estado='pagado'
                GROUP BY HOUR(fecha_hora) ORDER BY hora ASC";
        $res = $db->query($sql);
        $data = [];
        while($r = $res->fetch_assoc()) $data[$r['hora']] = $r;
        for($h = 8; $h <= 22; $h++) {
            $labels[] = sprintf('%02d:00', $h);
            $valores[] = isset($data[$h]) ? floatval($data[$h]['total']) : 0;
        }
        $titulo = 'Ventas de Hoy por Hora';
        break;

    case 'semana':
        // Últimos 7 días
        $dias = ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'];
        $sql = "SELECT DATE(fecha_hora) as dia, SUM(total) as total, COUNT(*) as ventas
                FROM ventas WHERE fecha_hora >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND estado='pagado'
                GROUP BY DATE(fecha_hora) ORDER BY dia ASC";
        $res = $db->query($sql);
        $data = [];
        while($r = $res->fetch_assoc()) $data[$r['dia']] = $r;
        for($i = 6; $i >= 0; $i--) {
            $fecha = date('Y-m-d', strtotime("-$i days"));
            $dow = intval(date('w', strtotime($fecha)));
            $labels[] = $dias[$dow] . ' ' . date('d/m', strtotime($fecha));
            $valores[] = isset($data[$fecha]) ? floatval($data[$fecha]['total']) : 0;
        }
        $titulo = 'Ganancias últimos 7 días';
        break;

    case 'mes':
        // Días del mes actual
        $sql = "SELECT DAY(fecha_hora) as dia, SUM(total) as total, COUNT(*) as ventas
                FROM ventas WHERE MONTH(fecha_hora)=MONTH(CURDATE()) AND YEAR(fecha_hora)=YEAR(CURDATE()) AND estado='pagado'
                GROUP BY DAY(fecha_hora) ORDER BY dia ASC";
        $res = $db->query($sql);
        $data = [];
        while($r = $res->fetch_assoc()) $data[$r['dia']] = $r;
        $diasMes = intval(date('t'));
        for($d = 1; $d <= $diasMes; $d++) {
            $labels[] = $d . '/' . date('m');
            $valores[] = isset($data[$d]) ? floatval($data[$d]['total']) : 0;
        }
        $titulo = 'Ganancias del mes - ' . date('F Y');
        break;

    case 'año':
        // Meses del año actual
        $meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
        $sql = "SELECT MONTH(fecha_hora) as mes, SUM(total) as total, COUNT(*) as ventas
                FROM ventas WHERE YEAR(fecha_hora)=YEAR(CURDATE()) AND estado='pagado'
                GROUP BY MONTH(fecha_hora) ORDER BY mes ASC";
        $res = $db->query($sql);
        $data = [];
        while($r = $res->fetch_assoc()) $data[$r['mes']] = $r;
        for($m = 1; $m <= 12; $m++) {
            $labels[] = $meses[$m-1];
            $valores[] = isset($data[$m]) ? floatval($data[$m]['total']) : 0;
        }
        $titulo = 'Ganancias por mes - ' . date('Y');
        break;

    default:
        $titulo = 'Ganancias últimos 7 días';
        $sql = "SELECT DATE(fecha_hora) as dia, SUM(total) as total, COUNT(*) as ventas
                FROM ventas WHERE fecha_hora >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND estado='pagado'
                GROUP BY DATE(fecha_hora) ORDER BY dia ASC";
        $res = $db->query($sql);
        $data = [];
        while($r = $res->fetch_assoc()) $data[$r['dia']] = $r;
        $dias = ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'];
        for($i = 6; $i >= 0; $i--) {
            $fecha = date('Y-m-d', strtotime("-$i days"));
            $dow = intval(date('w', strtotime($fecha)));
            $labels[] = $dias[$dow] . ' ' . date('d/m', strtotime($fecha));
            $valores[] = isset($data[$fecha]) ? floatval($data[$fecha]['total']) : 0;
        }
        break;
}

// Stats generales
$stats = $db->query("
    SELECT
        (SELECT COALESCE(SUM(total),0) FROM ventas WHERE DATE(fecha_hora)=CURDATE() AND estado='pagado') as hoy,
        (SELECT COALESCE(SUM(total),0) FROM ventas WHERE fecha_hora >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND estado='pagado') as semana,
        (SELECT COALESCE(SUM(total),0) FROM ventas WHERE MONTH(fecha_hora)=MONTH(CURDATE()) AND YEAR(fecha_hora)=YEAR(CURDATE()) AND estado='pagado') as mes,
        (SELECT COUNT(*) FROM ventas WHERE DATE(fecha_hora)=CURDATE() AND estado='pagado') as ventas_hoy,
        (SELECT COUNT(*) FROM ventas WHERE estado='pagado') as total_ventas
")->fetch_assoc();

echo json_encode([
    'labels' => $labels,
    'valores' => $valores,
    'titulo' => $titulo,
    'stats' => $stats
]);

$db->close();
?>
