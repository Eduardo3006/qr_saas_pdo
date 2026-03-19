<?php
    declare(strict_types=1);
    require_once(__DIR__ . '/../Conexion/Bd.php');

    define('MAX_ATTEMPTS', 5);
    define('BLOCK_TIME', 900);

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");

    if(isset($_SESSION['cliente_id'], $_SESSION['cliente_rol'])){
        header('Location: ' . ($_SESSION['cliente_rol'] === 'admin' ? './QrAdmin/Dashboard.php' : './QrCliente/Dashboard.php'));
        exit;
    }

    $csrf  = csrf_token();
    $ip    = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $email = strtolower(trim($_POST['user'] ?? ''));
    $bloqueado = false;
    $tiempoRestante = 0;
    $error = '';

    function verificarBloqueo(PDO $db, string $ip, string $email): array{
        $stmt = $db->prepare("SELECT attempts, blocked_until, last_attempt FROM login_attempts WHERE email = :email AND ip = :ip LIMIT 1");
        $stmt->execute(['email'=>$email,'ip'=>$ip]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$row) return [false, 0, null];

        if($row['blocked_until'] && strtotime($row['blocked_until']) > time()){
            return [true, strtotime($row['blocked_until']) - time(), $row['last_attempt']];
        }

        return [false, 0, $row['last_attempt']];
    }

    if($email !== ''){
        [$bloqueado, $tiempoRestante] = verificarBloqueo($db, $ip, $email);

        if($bloqueado){
            log_security($db, 'Intento durante bloqueo', $email);
            $error = "Demasiados intentos. Intenta nuevamente en " . ceil($tiempoRestante / 60) . " minutos.";
        }
    }

    if(!isset($_SESSION['login_attempt_token'])){
        $_SESSION['login_attempt_token'] = bin2hex(random_bytes(16));
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST' && !$bloqueado){
        if(!hash_equals($_SESSION['login_attempt_token'], $_POST['login_attempt_token'] ?? '')){
            $error = "Formulario inválido o duplicado.";
        } 
        else{
            unset($_SESSION['login_attempt_token']);

            try{
                check_csrf($_POST['csrf'] ?? '');
                usleep(random_int(50000, 150000));

                $pass = $_POST['pass'] ?? '';

                $stmt = $db->prepare("SELECT id, nombre, password, rol, activo FROM clientes WHERE email = :email LIMIT 1");
                $stmt->execute(['email'=>$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if($user && $user['activo'] == 1 && password_verify($pass, $user['password'])){
                    $db->prepare("DELETE FROM login_attempts WHERE email = :email AND ip = :ip")->execute(['email'=>$email,'ip'=>$ip]);

                    session_regenerate_id(true);

                    $_SESSION['cliente_id']     = $user['id'];
                    $_SESSION['cliente_nombre'] = $user['nombre'];
                    $_SESSION['cliente_rol']    = $user['rol'];
                    $_SESSION['last_activity']  = time();

                    log_security($db, 'Login exitoso', $email);

                    header('Location: ' . ($user['rol']==='admin'  ? '../public/QrAdmin/Dashboard.php' : '../public/QrCliente/Dashboard.php'));
                    exit;
                }

                throw new Exception('Login fallido');
            } 
            catch(Throwable $e){
                [$bloqueado] = verificarBloqueo($db, $ip, $email);

                $stmt = $db->prepare("INSERT INTO login_attempts (email, ip, attempts, last_attempt) VALUES (:email, :ip, 1, NOW()) ON DUPLICATE KEY UPDATE attempts = attempts + 1, last_attempt = NOW()");
                $stmt->execute(['email'=>$email,'ip'=>$ip]);

                $stmt = $db->prepare("SELECT attempts FROM login_attempts WHERE email = :email AND ip = :ip");
                $stmt->execute(['email'=>$email,'ip'=>$ip]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if($row && $row['attempts'] >= MAX_ATTEMPTS){
                    $blocked_until = date('Y-m-d H:i:s', time() + BLOCK_TIME);

                    $db->prepare("UPDATE login_attempts SET blocked_until = :blocked_until WHERE email = :email AND ip = :ip")->execute(['blocked_until'=>$blocked_until,'email'=>$email,'ip'=>$ip]);

                    $bloqueado = true;
                    $tiempoRestante = BLOCK_TIME;
                }

                log_security($db, 'Login fallido', $email);

                $error = $bloqueado ? "Demasiados intentos. Intenta nuevamente en " . ceil($tiempoRestante / 60) . " minutos."  : "Credenciales incorrectas";
            }
            $_SESSION['login_attempt_token'] = bin2hex(random_bytes(16));
        }
    }
?>