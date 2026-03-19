<?php 
    require_once '../../API/Conexiones/MisQrBackend.php';
    require_once '../../API/Middleware/PlanMiddleware.php';
    require_once '../../API/Helpers/PlanLimits.php';
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="initial-scale=1.0, maximum-scale=2.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

        <link rel="icon" type="image/png" href="../../img/ico/command.png">

        <title>Mis QR | QR COMMAND</title>

        <link rel="stylesheet" href="../../libreria/css/style.css">
        <link rel="stylesheet" href="../../libreria/css/dashboard.css">
        <link rel="stylesheet" href="../../libreria/css/Tabla.css">

        <script src="../../libreria/js/sidebar.js"></script>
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
                    <a href="CrearQr.php">
                        <span class="icon">
                            Crear QR
                        </span> 
                    </a>
                    <a href="#" class="active">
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
                <h1>Mis QRs</h1>
                <?php
                    $dias_restantes = floor((strtotime($plan_fin) - time()) / 86400);

                    if($dias_restantes <= 3 && PLAN === 'free'):
                ?>
                    <div class="alert-plan">
                        Tu plan FREE vence en <?= $dias_restantes ?> días.
                    </div>
                <?php endif; ?>

                <div class="qr-container">
                    <?php foreach ($qrs as $qr): ?>   
                        <div class="qr-card">
                            <div class="qr-left">
                                <div class="qr-code">
                                    <?= $qr['codigo'] ?>
                                </div>

                                <div class="qr-url">
                                    <?= $qr['destino'] ?>
                                </div>
                            </div>

                            <div class="qr-center">
                                <a href="javascript:void(0)" class="btn-ver" onclick="openQrModal(<?= $qr['id'] ?>)">
                                    <img src="../../Api/Conexiones/VerQrBackend.php?id=<?= $qr['id'] ?>" class="qr-thumb" draggable="false" oncontextmenu="return false;">
                                </a>
                            </div>

                            <div class="qr-right">
                                <label class="switch">
                                    <input type="checkbox" class="qr-toggle" data-id="<?= $qr['id'] ?>" <?= $qr['estado'] == 1 ? 'checked' : '' ?>>
                                    <span class="slider"></span>
                                </label>

                                <span class="estado-text <?= $qr['estado'] == 1 ? 'activo' : 'desactivo' ?>">
                                    <?= $qr['estado'] == 1 ? 'Activo' : 'Desactivado' ?>
                                </span>
                            </div>

                            <div class="qr-right">
                                <form method="POST" action="../../API/Conexiones/EliminarQrBackend.php" class="form-eliminar">
                                    <input type="hidden" name="id" value="<?=$qr['id']?>">
                                    <button type="button" class="btn btn-danger btn-eliminar btn-eliminar-pro">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </main>
        </div>

        <div id="toast-container"></div>

        <div id="qrModal" class="qr-modal">
            <div class="qr-modal-content">
                <button class="qr-close" onclick="closeQrModal()">✕</button>

                <img id="qrModalImage" src="" class="qr-modal-img">

                <div class="qr-modal-actions">
                    <div class="qr-modal-actions">
                        <button onclick="DescargarQrBackend('png')" class="qr-download-btn">
                            Descargar PNG
                        </button>

                        <button onclick="DescargarQrBackend('svg')" class="qr-download-btn svg">
                            Descargar SVG
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="modalEliminar" class="modal-overlay">
            <div class="modal-box">
                <h3>
                    ¿Eliminar este QR?
                </h3>
                <p>
                    Esta acción no se puede deshacer.
                </p>
                <div class="modal-actions">
                    <button id="cancelarEliminar" class="btn-cancelar">
                        Cancelar
                    </button>
                    <button id="confirmarEliminar" class="btn-confirmar">
                        Sí, eliminar
                    </button>
                </div>
            </div>
        </div>

        <script src="../../libreria/js/miqrs.js"></script>
    </body>
</html>