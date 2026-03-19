<?php 
    require_once '../../API/Conexiones/CrearQrBackend.php';
    require_once '../../API/Middleware/PlanMiddleware.php';
    require_once '../../API/Helpers/PlanLimits.php';

    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; connect-src 'self' data: blob:;");

    $csrf = csrf_token(); 
    
    $stmt = $db->prepare("SELECT COUNT(*) FROM qrs WHERE cliente_id = ?");
    $stmt->execute([$_SESSION['cliente_id']]);
    $totalQRs = $stmt->fetchColumn();

    $limite = limiteQrPorPlan(PLAN);

    if($totalQRs >= $limite && !isset($_GET['error'])) {
        header("Location: CrearQr.php?error=limite_plan");
        exit;
    }
  
    $stmt = $db->prepare("SELECT qr_path FROM qrs WHERE cliente_id = :cliente ORDER BY id DESC LIMIT 1");
    $stmt->execute(['cliente' => $_SESSION['cliente_id']]);
    $ultimoQR = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="initial-scale=1.0, maximum-scale=2.0">
        <link rel="icon" type="image/png" href="../../img/ico/command.png">

        <title>
            Crear | QR COMMAND
        </title>

        <link rel="stylesheet" href="../../libreria/css/style.css">
        <link rel="stylesheet" href="../../libreria/css/dashboard.css">
        <link rel="stylesheet" href="../../libreria/css/Crear.css">

        <script src="../../libreria/js/sidebar.js"></script>
        <script src="../../libreria/js/qr-code-styling.js"></script>
    </head>

    <body>
        <div class="layout">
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
                    <a href="Dashboard.php">
                        <span class="icon">
                            Dashboard
                        </span> 
                    </a>
                    <a href="#" class="active">
                        <span class="icon">
                            Crear QR
                        </span> 
                    </a>
                    <a href="MisQrs.php">
                        <span class="icon">
                            Mis QRs
                        </span> 
                    </a>
                    <a href="Perfil.php">
                        <span class="icon">
                            Mi perfil
                        </span> 
                    </a>

                    <div class="menu-separator"></div>

                    <a href="../../Api/Conexiones/Logout.php" class="logout">
                        <span class="icon">Salir</span> 
                    </a>
                </nav>
            </aside>

            <main class="content">
                <?php if(isset($_GET['error']) && $_GET['error']=='limite_plan'): ?>
                    <div class="toast-success show" style="background:#e74c3c">
                        Has alcanzado el límite de QRs de tu plan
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


                <?php if ($mensaje): ?>
                    <div class="alert success">
                        <?= e($mensaje) ?>
                    </div>
                <?php endif; ?>

                <div class="qr-layout">
                    <div class="card highlight" id="configCard" data-hasqr="<?= $codigo ? 'true' : 'false' ?>">
                        <h2>
                            Configuración del QR
                        </h2>

                        <form method="post" id="qrForm" class="qr-form" enctype="multipart/form-data">
                            <input type="hidden" name="csrf" value="<?= $csrf ?>">

                            <div class="field">
                                <label>URL destino</label>
                                <input type="url" name="destino" id="destino" required>
                            </div>

                            <div class="field">
                                <label>Logo central</label>
                                <input type="file" name="logo" id="logo" accept="image/png,image/jpeg">
                            </div>

                            <div class="field">
                                <label>Color del QR</label>
                                <input type="color" name="color" id="color" value="#000000">
                            </div>

                            <div class="field">
                                <label>Estilo de módulos</label>

                                <select id="tipo" name="style">
                                    <option value="square">Cuadrado</option>
                                    <option value="dots">Puntos</option>
                                    <option value="rounded">Redondeado</option>
                                    <option value="extra-rounded">Extra redondeado</option>
                                    <option value="classy">Clásico moderno</option>
                                </select>
                            </div>

                            <div class="field full">
                                <label>Tamaño del logo</label>
                                <input type="range" name="logo_size" id="logo_size" min="50" max="100" value="50">
                                <small>Tamaño: <b id="logoSize">50%</b></small>
                            </div>

                            <div class="qr-preview-box">
                                <div id="qrPreview" class="qr-img qrPreview"></div>
                            </div>

                            <button type="button" id="guardarQR" class="btn-primary">Guardar QR</button>
                        </form>
                    </div>

                    <?php if(!empty($ultimoQR)): ?>
                        <div class="qr-result-card">
                            <h2>QR generado correctamente</h2>

                            <div class="qr-image-wrapper">
                                <img src="../../<?= htmlspecialchars($ultimoQR['qr_path']) ?>" alt="QR Generado">
                            </div>

                            <div class="qr-actions">
                                <a href="MisQrs.php" class="btn-download">
                                    Ver
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>

        <script src="../../libreria/js/crear-qr.js"></script>
    </body>
</html>