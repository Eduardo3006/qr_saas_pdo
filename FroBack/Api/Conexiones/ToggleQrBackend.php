<?php
    header('Content-Type: application/json');

    require_once __DIR__ . '/../Conexion/Bd.php';

    $data = json_decode(file_get_contents("php://input"), true);

    if(!isset($data['id'], $data['estado'])){
        echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
        exit;
    }

    $stmt = $db->prepare("UPDATE qrs SET estado = ? WHERE id = ?");
    $ok = $stmt->execute([
        (int)$data['estado'],
        (int)$data['id']
    ]);

    echo json_encode([
        'success' => $ok,
        'estado'  => (int)$data['estado']
    ]);
?>