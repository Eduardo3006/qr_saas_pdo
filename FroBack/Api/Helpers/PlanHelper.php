<?php
    require_once __DIR__ . '/../Conexion/Bd.php';

    function puedeCrearQr($db, $cliente_id){
        $stmt = $db->prepare("SELECT plan FROM clientes WHERE id = ?");
        $stmt->execute([$cliente_id]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $db->prepare("SELECT COUNT(*) FROM qrs WHERE cliente_id = ? AND activo = 1");
        $stmt->execute([$cliente_id]);
        $total = $stmt->fetchColumn();

        if($cliente['plan'] === 'free' && $total >= 5){
            return false;
        }

        return true;
    }
?>