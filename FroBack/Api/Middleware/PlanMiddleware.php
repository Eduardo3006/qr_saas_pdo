<?php
require_once __DIR__ . '/../Conexion/Bd.php';

if (!isset($_SESSION['cliente_id'])) {
    header("Location: ../../public/login.php");
    exit;
}

$id = $_SESSION['cliente_id'];

$stmt = $db->prepare("
    SELECT plan, plan_fin 
    FROM clientes 
    WHERE id = ?
");
$stmt->execute([$id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$cliente){
    session_destroy();
    exit;
}

$plan = $cliente['plan'];
$plan_fin = $cliente['plan_fin'];

// 🔥 Verificar expiración
if($plan_fin && strtotime($plan_fin) < time()){
    header("Location: ../../public/upgrade.php?expired=1");
    exit;
}

define('PLAN', $plan);
