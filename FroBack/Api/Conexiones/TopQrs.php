<?php
    require_once(__DIR__ . '/../../Api/Conexion/Bd.php');

    if(!isset($_SESSION['cliente_id'])){
        http_response_code(403);
        exit;
    }

    $cliente_id = $_SESSION['cliente_id'];

    $stmt = $db->prepare("SELECT id, codigo, visitas FROM qrs WHERE cliente_id = ? ORDER BY visitas DESC  LIMIT 5");
    $stmt->execute([$cliente_id]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>