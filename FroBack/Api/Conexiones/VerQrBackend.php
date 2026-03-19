<?php
    require '../../API/Conexiones/MisQrBackend.php'; 
    
    if(!isset($_GET['id'])){
        http_response_code(404);
        exit;
    }

    $id = (int) $_GET['id'];

    try{
        $stmt = $db->prepare("SELECT codigo FROM qrs WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $qr = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$qr){
            http_response_code(404);
            exit;
        }

        $path = "../../qrs_generados/" . $qr['codigo'] . ".png";

        if(!file_exists($path)){
            http_response_code(404);
            exit;
        }

        header("Content-Type: image/png");
        header("Content-Length: " . filesize($path));
        readfile($path);
        exit;

    } 
    catch(PDOException $e){
        http_response_code(500);
        exit;
    }
?>