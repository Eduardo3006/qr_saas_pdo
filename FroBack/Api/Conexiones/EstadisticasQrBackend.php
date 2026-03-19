<?php
    require_once(__DIR__ . '/../Conexion/Bd.php');

    if(!isset($_SESSION['cliente_id'], $_SESSION['cliente_rol']) || $_SESSION['cliente_rol'] !== 'cliente'){
        header('Location: ../../index.php');
        exit;
    }

    $cliente_id = $_SESSION['cliente_id'];

    $stmt = $db->prepare("SELECT s.pais, COUNT(*) total FROM qr_stats s INNER JOIN qrs q ON q.id = s.qr_id
        WHERE q.cliente_id = ? GROUP BY s.pais ORDER BY total DESC");
    $stmt->execute([$cliente_id]);

    $paises = [];
    $totales = [];

    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        $paises[] = $row['pais'] ?: 'Desconocido';
        $totales[] = (int)$row['total'];
    }

    $totalGeneral = array_sum($totales);
    $principal = $paises[0] ?? 'Sin datos';
?>
