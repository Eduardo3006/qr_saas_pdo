<?php
    declare(strict_types=1);

    require_once __DIR__ .'/FroBack/Api/Conexion/Bd.php';
    require_once __DIR__ .'/FroBack/Api/Conexiones/HelpersQrBackend.php';

    $codigo = $_GET['c'] ?? '';

    $stmt = $db->prepare("SELECT * FROM qrs WHERE codigo = :codigo AND activo = 1");
    $stmt->execute(['codigo' => $codigo]);
    $qr = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$qr){
        exit('QR no válido');
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $country = getCountryByIP($ip);

    $insert = $db->prepare("INSERT INTO qr_stats (qr_id, ip, user_agent, country) VALUES (:qr, :ip, :ua, :country)");
    $insert->execute([
        'qr'      => $qr['id'],
        'ip'      => $ip,
        'ua'      => $_SERVER['HTTP_USER_AGENT'] ?? null,
        'country' => $country
    ]);

    header("Location: {$qr['destino']}");
    exit;

    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $parts = explode('/', $path);
    $codigo = end($parts);

    $stat = $db->prepare("INSERT INTO qr_stats (qr_id, ip, user_agent) VALUES (:qr, :ip, :ua)");
    $stat->execute([
        'qr' => $qr['id'],
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);

    if(!$codigo || strlen($codigo) < 4){
        http_response_code(404);
        exit('QR no válido');
    }

    $stmt = $db->prepare("SELECT id, destino, activo FROM qrs WHERE codigo = :codigo LIMIT 1");
    $stmt->execute(['codigo' => $codigo]);
    $qr = $stmt->fetch();

    if(!$qr) {
        header('Location: /qr_saas_pdo/FroBack/public/qr_not_found.php');
        exit;
    }

    if((int)$qr['activo'] !== 1){
        header('Location: /qr_saas_pdo/FroBack/public/qr_disabled.php');
        exit;
    }

    $db->prepare("UPDATE qrs SET visitas = visitas + 1 WHERE id = :id")->execute(['id' => $qr['id']]);
    $db->prepare("INSERT INTO qr_visitas (qr_id, fecha, total) VALUES (:qr_id, CURDATE(), 1) ON DUPLICATE KEY UPDATE total = total + 1")->execute(['qr_id' => $qr['id']]);

    header('Location: ' . $qr['destino'], true, 302);
    exit;
?>