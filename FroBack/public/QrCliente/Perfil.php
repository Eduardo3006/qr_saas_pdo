<?php 
    require '../../API/Conexiones/PerilQrBackend.php';
    require_once '../../API/Middleware/PlanMiddleware.php';
    require_once '../../API/Helpers/PlanLimits.php';
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Perfil | QR COMMAND</title>

        <link rel="stylesheet" href="../../libreria/css/style.css">
        <link rel="stylesheet" href="../../libreria/css/dashboard.css">
        <link rel="stylesheet" href="../../libreria/css/perfil.css">

        <script src="../../libreria/js/sidebar.js"></script>
    </head>

    <body>
        <button class="menu-toggle" id="menuToggle">☰</button>
        <div class="overlay" id="overlay"></div>

        <aside class="sidebar">
            <div class="logo">
                <div class="logo-text">
                    <strong>QR COMMAND</strong>
                    <small>CLIENTE</small>
                    <div class="plan-badge">
                        <small> Plan actual:</small> 
                        <strong><?= strtoupper(PLAN) ?></strong>
                    </div>
                </div>
            </div>

            <nav class="menu">
                <a href="Dashboard.php">Dashboard</a>
                <a href="CrearQr.php">Crear QR</a>
                <a href="MisQrs.php">Mis QRs</a>
                <a href="#" class="active">Mi perfil</a>

                <div class="menu-separator"></div>

                <a href="../../Api/Conexiones/Logout.php" class="logout">
                    Salir
                </a>
            </nav>
        </aside>

        <main class="content">
            <?php if(isset($_GET['success'])): ?>
                <div class="toast-success" id="toast">
                    Perfil actualizado correctamente
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success_pass'])): ?>
                <div class="toast-success" id="toast">
                    Contraseña actualizada correctamente
                </div>
            <?php endif; ?>

            <?php
                $dias_restantes = floor((strtotime($plan_fin) - time()) / 86400);

                if($dias_restantes <= 3 && PLAN === 'free'):
            ?>
                <div class="alert-plan">
                    Tu plan FREE vence en <?= $dias_restantes ?> días.
                </div>
            <?php endif; ?>

            <div class="perfil-wrapper">
                <div class="card perfil-card">
                    <div class="perfil-avatar">
                        <img src="<?= htmlspecialchars($cliente['logo'] ?? '../../img/default.png') ?>" alt="Logo">
                    </div>

                    <form method="POST" enctype="multipart/form-data" class="perfil-form">
                        <div class="field full">
                            <label>Nombre</label>
                            <input type="text" name="nombre" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
                        </div>

                        <div class="field">
                            <label>Nombre del sistema</label>
                            <input type="text" name="nombre_sistema" value="<?= htmlspecialchars($cliente['nombre_sistema']) ?>">
                        </div>

                        <div class="field full">
                            <label>Subir Logo</label>
                            <input type="file" name="logo">
                        </div>

                        <button type="submit" name="update_profile" class="btn-primary" id="saveBtn">
                            <span class="btn-text">Guardar Cambios</span>
                            <span class="btn-loader"></span>
                        </button>
                    </form>
                </div>

                <div class="card password-card">
                    <h3>Cambiar Contraseña</h3>

                    <form method="POST" class="password-form">
                        <div class="field full password-field">
                            <label>Contraseña actual</label>
                            <input type="password" name="current_password" required>
                            <span class="toggle-password">👁</span>
                        </div>

                        <div class="field password-field">
                            <label>Nueva contraseña</label>
                            <input type="password" name="new_password" required>
                            <span class="toggle-password">👁</span>
                        </div>

                        <div class="field password-field">
                            <label>Confirmar nueva contraseña</label>
                            <input type="password" name="confirm_password" required>
                            <span class="toggle-password">👁</span>
                        </div>

                        <button type="submit" name="change_password" class="btn-primary">
                            Actualizar Contraseña
                        </button>
                    </form>
                </div>
            </div>
        </main>

        <script>
            window.addEventListener("load", function(){
                const toast = document.getElementById("toast");
                if(toast){
                    toast.classList.add("show");

                    setTimeout(()=>{
                        toast.classList.remove("show");
                    }, 3000);
                }
            });

            const perfilForm = document.querySelector(".perfil-form");

            if(perfilForm){
                perfilForm.addEventListener("submit", function(){
                    const btn = document.getElementById("saveBtn");
                    const card = document.querySelector(".perfil-card");

                    btn.classList.add("btn-loading");
                    card.classList.add("saving");

                });
            }

            document.querySelectorAll(".toggle-password").forEach(toggle => {
                toggle.addEventListener("click", function(){
                    const input = this.previousElementSibling;
                    if(input.type === "password"){
                        input.type = "text";
                        this.textContent = "👁";
                    } else {
                        input.type = "password";
                        this.textContent = "🔒";
                    }

                });

            });
        </script>
    </body>
</html>