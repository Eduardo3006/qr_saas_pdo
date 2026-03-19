<?php
    require '../../API/Conexiones/MisQrBackend.php';

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $formato = $_GET['formato'] ?? 'png';

    if(!$id || !in_array($formato, ['png','svg'])){
        http_response_code(400);
        exit;
    }

    $stmt = $db->prepare("SELECT codigo, destino FROM qrs WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $qr = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$qr) exit;

    if($formato === 'png'){
        $filePath = "../../qrs_generados/" . $qr['codigo'] . ".png";

        if (!file_exists($filePath)) exit;

        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="QR_'.$qr['codigo'].'.png"');
        header('Content-Length: ' . filesize($filePath));

        readfile($filePath);
        exit;
    }
    if($formato === 'svg'){
        $filePath = "../../qrs_generados/" . $qr['codigo'] . ".png";

        if (!file_exists($filePath)) exit;

        header('Content-Type: image/svg+xml');
        header('Content-Disposition: attachment; filename="QR_'.$qr['codigo'].'.svg"');

        $base64 = base64_encode(file_get_contents($filePath));

        echo '<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300">';
        echo '<image href="data:image/png;base64,'.$base64.'" width="300" height="300"/>';
        echo '</svg>';
        exit;
    }
?>