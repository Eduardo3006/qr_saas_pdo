<?php
    require '../../API/Conexiones/MisQrBackend.php';

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if(!$id){
        http_response_code(400);
        exit('ID inválido');
    }

    $stmt = $db->prepare("SELECT codigo FROM qrs WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $qr = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$qr){
        exit('QR no encontrado');
    }

    $filePath = "../../qrs_generados/" . $qr['codigo'] . ".png";

    if(file_exists($filePath)){
        unlink($filePath);
    }

    $stmt = $db->prepare("DELETE FROM qrs WHERE id = :id");
    $stmt->execute(['id' => $id]);

    header("Location: ../../public/QrCliente/MisQrs.php?eliminado=1");
    exit;
?>