<?php require '../API/Conexiones/LoginQrBackend.php';?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, maximum-scale=2.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

    <link rel="icon" type="image/png" href="../img/ico/command.png">

    <title>QR COMMAND || <?php echo date('Y');?></title>

    <link rel="stylesheet" type="text/css" href="../libreria/css/main.css">
    <link rel="stylesheet" type="text/css" href="../libreria/css/style.css">
  </head>

  <body>
    <div class="container-login">
      <div class="wrap-login">
        <div class="login-pic" data-tilt>
          <img src="../img/ImagenesPrincipal/img-01.png" alt="Login image">
        </div>

        <form method="post"  class="login-form validate-form">
          <span class="login-form-title">
            Inicio de sesión
          </span>
          <span class="login-subtitle">
            Control total sobre cada QR
          </span>

          <input type="hidden" name="csrf" value="<?= $csrf ?>">
          <input type="hidden" name="login_attempt_token" value="<?= $_SESSION['login_attempt_token'] ?>">

          <div class="wrap-LoginInput validate-input" data-validate="Valid email is required: ex@abc.xyz">
            <input class="LoginInput" type="text" name="user" placeholder="Correo Electrónico" required>
            <span class="focus-LoginInput"></span>
            <span class="symbol-LoginInput">
              <i class="fa fa-envelope" aria-hidden="true"></i>
            </span>
          </div>

          <div class="wrap-LoginInput validate-input" data-validate="Password is required">
            <input class="LoginInput" type="password" name="pass" placeholder="Contraseña" required >
            <span class="focus-LoginInput"></span>
            <span class="symbol-LoginInput">
              <i class="fa fa-lock" aria-hidden="true"></i>
            </span>
          </div>

          <div class="container-login-form-btn">
            <button type="submit" name="Blogin" class="login-form-btn" <?php echo $bloqueado ? 'disabled' : '' ?>>
              Iniciar sesión
            </button>
          </div>

          <?php if ($bloqueado): ?>
            <div class="alert alert-danger">
              Acceso bloqueado
              <br>
              Intenta nuevamente en <span id="contador"></span>
            </div>
          <?php endif; ?>

          <?php if (!empty($error)): ?>
            <div class="alert alert-warning">
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <?php if ($bloqueado): ?>
      <script>
        let tiempo = <?= (int)$tiempoRestante ?>;

        function actualizar() {
          if(tiempo <= 0){
            location.reload();

            return;
          }
          const m = Math.floor(tiempo / 60);
          const s = tiempo % 60;
          document.getElementById('contador').textContent = m + ':' + (s < 10 ? '0' : '') + s;
          tiempo--;
        }
        actualizar();
        setInterval(actualizar, 1000);
      </script>
    <?php endif; ?>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const alerts = document.querySelectorAll(".alert-warning");
        
        alerts.forEach(alert => {
          setTimeout(() => {
            alert.classList.add("hide");

            setTimeout(() => {
              alert.remove();
            }, 400);
          }, 4000); 
        });
      });
    </script>
  </body>
</html>