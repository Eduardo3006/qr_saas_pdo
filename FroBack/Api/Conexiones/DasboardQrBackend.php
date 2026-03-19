<?php
    require_once(__DIR__ . '/../Conexion/Bd.php');

    if(!isset($_SESSION['cliente_id'], $_SESSION['cliente_rol']) || $_SESSION['cliente_rol'] !== 'cliente'){
        header('Location: ../../public/login.php');
        exit;
    }

    $cliente_id = (int) $_SESSION['cliente_id'];
    $filtro = $_GET['filtro'] ?? '7d';

    $where = match ($filtro){
        'hoy' => "DATE(s.created_at) = CURDATE()",
        '30d' => "s.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)",
        default => "s.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
    };

    $qrs = $db->prepare("SELECT COUNT(*) FROM qrs WHERE cliente_id = ?");
    $qrs->execute([$cliente_id]);
    $total_qrs = (int) $qrs->fetchColumn();

    $visitas = $db->prepare("SELECT COUNT(*) FROM qr_stats s INNER JOIN qrs q ON q.id = s.qr_id WHERE q.cliente_id = ?  AND $where");
    $visitas->execute([$cliente_id]);
    $total_visitas = (int) $visitas->fetchColumn(); 

    $chart = $db->prepare("SELECT DATE(s.created_at) AS fecha, COUNT(*) AS total FROM qr_stats s INNER JOIN qrs q ON q.id = s.qr_id WHERE q.cliente_id = ? AND $where GROUP BY fecha ORDER BY fecha");
    $chart->execute([$cliente_id]);

    $labels = [];
    $data = [];

    while($row = $chart->fetch(PDO::FETCH_ASSOC)){
        $labels[] = date('d M', strtotime($row['fecha']));
        $data[]   = (int) $row['total'];
    }
?>