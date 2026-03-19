<?php
    require_once(__DIR__ . '/../Conexion/Bd.php');

    if(!isset($_SESSION['cliente_id'])){
        header('Location: ../../public/login.php');
        exit;
    }

    $cliente_id = $_SESSION['cliente_id'];

    $qrs = $db->prepare("SELECT id, logo, destino, codigo, estado FROM qrs WHERE cliente_id = ?");
    $qrs->execute([$cliente_id]);
?>