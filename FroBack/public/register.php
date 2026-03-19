<?php
    $plan = $_GET['plan'] ?? 'free';
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="initial-scale=1.0, maximum-scale=2.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

        <link rel="icon" type="image/png" href="../img/ico/command.png">

        <title>
            Crear Cuenta | QR COMMAND
        </title>

        <link rel="stylesheet" type="text/css" href="../libreria/css/main.css">
        <link rel="stylesheet" type="text/css" href="../libreria/css/style.css">
    </head>

    <body>
        <div class="container-login">
            <div class="wrap-login">
                <div class="login-pic">
                <img src="../img/ImagenesPrincipal/img-01.png" alt="QR Command">
                </div>

                <form class="login-form" action="../API/Auth/RegisterQrBackend.php" method="POST">
                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                    <span class="login-form-title">
                        Crear Cuenta
                    </span>

                    <span class="login-subtitle">
                        Empieza con tu plan <?= htmlspecialchars($plan) ?>
                    </span>

                    <input type="hidden" name="plan" value="<?= htmlspecialchars($plan) ?>">

                    <div class="wrap-LoginInput">
                        <input class="LoginInput" type="text" name="nombre" placeholder="Nombre completo" required>
                        <span class="focus-LoginInput"></span>
                    </div>

                    <div class="wrap-LoginInput">
                        <input class="LoginInput" type="email" name="email" placeholder="Correo electrónico" required>
                        <span class="focus-LoginInput"></span>
                    </div>

                    <div class="wrap-LoginInput">
                        <input class="LoginInput" type="password" name="password" placeholder="Contraseña" required>
                        <span class="focus-LoginInput"></span>
                    </div>

                    <div class="wrap-LoginInput">
                        <input class="LoginInput" type="password" name="confirm_password" placeholder="Confirmar contraseña" required>
                        <span class="focus-LoginInput"></span>
                    </div>

                    <div class="container-login-form-btn">
                        <button class="login-form-btn" type="submit">
                            Crear Cuenta
                        </button>
                    </div>

                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php
                                if($_GET['error']=="email") echo "El email ya está registrado.";
                                if($_GET['error']=="pass") echo "Las contraseñas no coinciden.";
                            ?>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </body>
</html>