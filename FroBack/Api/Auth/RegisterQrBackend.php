<?php
    require_once(__DIR__ . '/../Conexion/Bd.php');

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        header("Location: ../../public/register.php");
        exit();
    }

    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $plan = $_POST['plan'] ?? 'free';

    $stmt = $db->prepare("SELECT id FROM clientes WHERE email = ?");
    $stmt->execute([$email]);

    if($stmt->fetch()){
        header("Location: ../../public/register.php?error=email");
        exit();
    }

    if($password !== $confirm){
        header("Location: ../../public/register.php?error=pass");
        exit();
    }

    if(strlen($password) < 6){
        header("Location: ../../public/register.php?error=pass");
        exit();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $plan = $_GET['plan'] ?? 'free';

$inicio = date('Y-m-d H:i:s');

if($plan === 'free'){
    $fin = date('Y-m-d H:i:s', strtotime('+5 days'));
}else{
    $fin = date('Y-m-d H:i:s', strtotime('+30 days'));
}

$stmt = $db->prepare("
    INSERT INTO clientes 
    (nombre,email,password,plan,plan_inicio,plan_fin)
    VALUES (?,?,?,?,?,?)
");

$stmt->execute([
    $nombre,
    $email,
    $hash,
    $plan,
    $inicio,
    $fin
]);


    header("Location: ../../public/login.php?registered=1");
    exit();
?>