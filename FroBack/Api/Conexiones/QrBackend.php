<?php
    require_once(__DIR__ . '/../Conexion/Bd.php');

    if(!isset($_GET['codigo']) || empty($_GET['codigo'])){
        require_once(__DIR__ . '/../../public/qr_disabled.php');
        exit;
    }

    $codigo = trim($_GET['codigo']);

    $stmt = $db->prepare("SELECT destino, estado FROM qrs WHERE codigo = ?");
    $stmt->execute([$codigo]);
    $qr = $stmt->fetch(PDO::FETCH_ASSOC);


    if(!$qr){
        header(__DIR__ . '/../../public/qr_not_found.php');
        exit;
    }
    if((int)$qr['estado'] === 0){
        require_once(__DIR__ . '/../../public/qr_disabled.php');
        exit;
    }

    header("Location: " . $qr['destino']);
    exit;
?>