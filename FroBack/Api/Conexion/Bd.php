<?php
    declare(strict_types=1);

    if(!in_array($_SERVER['HTTP_HOST'], ['localhost','127.0.0.1'])){
        if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off'){
            header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
            exit;
        }
    }

    ini_set('session.use_strict_mode', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
    ini_set('session.cookie_samesite', 'Strict');

    session_name('QR_SECURE_SESSION');

    if(session_status() !== PHP_SESSION_ACTIVE){
        session_start();
    }

    if(!isset($_SESSION['initiated'])){
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }

    header("X-Frame-Options: DENY");
    header("X-Content-Type-Options: nosniff");
    header("Referrer-Policy: no-referrer");
    header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
    header("Strict-Transport-Security: max-age=63072000; includeSubDomains; preload");
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'; style-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'; img-src 'self' data:; font-src 'self' https://cdn.jsdelivr.net;");

    try {
        $db = new PDO(
            "mysql:host=localhost;dbname=qr;charset=utf8mb4",
            "root",
            "",
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false
            ]
        );
    } 
    catch (PDOException $e) {
        http_response_code(500);
        exit('Error de conexión');
    }

    function e(string $v): string {
        return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    }

    function csrf_token(): string {
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }

    function check_csrf(string $token): void {
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(403);
            exit('CSRF inválido');
        }
    }

    function is_admin(): bool {
        return isset($_SESSION['cliente_id'], $_SESSION['cliente_rol'])
            && $_SESSION['cliente_rol'] === 'admin';
    }

    function enforce_session_timeout(int $seconds = 900): void {
        $_SESSION['last_activity'] ??= time();
        if (time() - $_SESSION['last_activity'] > $seconds) {
            session_destroy();
            exit('Sesión expirada');
        }
        $_SESSION['last_activity'] = time();
    }
    
    function log_security(PDO $db, string $event, ?string $email = null): void{
        $stmt = $db->prepare("
            INSERT INTO security_logs (ip, email, event, user_agent)
            VALUES (:ip, :email, :event, :ua)
        ");

        $stmt->execute([
            'ip'    => $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
            'email' => $email,
            'event' => $event,
            'ua'    => $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN'
        ]);
    }
?>