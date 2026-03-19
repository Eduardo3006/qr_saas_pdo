<?php 
    require_once '../../API/Conexiones/DasboardQrBackend.php';
    require_once '../../API/Middleware/PlanMiddleware.php';
    require_once '../../API/Helpers/PlanLimits.php';
?>

<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="initial-scale=1.0, maximum-scale=2.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

        <link rel="icon" type="image/png" href="../../img/ico/command.png">
        
        <title>Dashboard | QR COMMAND</title>

        <link rel="stylesheet" href="../../libreria/css/style.css">
        <link rel="stylesheet" href="../../libreria/css/dashboard.css">

        <script src="../../libreria/js/sidebar.js"></script>
        <script src="../../libreria/js/chart.min.js"></script>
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
                <a href="#" class="active">
                    <span class="icon">
                        Dashboard
                    </span> 
                </a>
                <a href="CrearQr.php">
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
            <div class="page-header">
                <h1>
                    Mi Dashboard
                </h1>
                <?php
                    $dias_restantes = floor((strtotime($plan_fin) - time()) / 86400);

                    if($dias_restantes <= 3 && PLAN === 'free'):
                ?>
                    <div class="alert-plan">
                        Tu plan FREE vence en <?= $dias_restantes ?> días.
                    </div>
                <?php endif; ?>

                <div class="header-actions">
                    <a href="CrearQr.php" class="btn-primary">
                        Crear QR
                    </a>

                    <a href="Estadisticas.php" class="btn-secondary">
                        Estadísticas
                    </a>
                </div>
            </div>

            <div class="filters">
                <a href="?filtro=hoy" class="<?= $filtro=='hoy'?'active':'' ?>">Hoy</a>
                <a href="?filtro=7d" class="<?= $filtro=='7d'?'active':'' ?>">7 días</a>
                <a href="?filtro=30d" class="<?= $filtro=='30d'?'active':'' ?>">30 días</a>
            </div>

            <div class="cards">
                <div class="card highlight">
                    <h3><?= $total_qrs ?></h3>
                    <p>Mis QRs</p>
                </div>

                <div class="card">
                    <h3><?= $total_visitas ?></h3>
                    <p>Visitas</p>
                </div>
            </div>

            <div class="top-box">
                <div class="top-header">
                    <h2>Top 5 QRs más escaneados</h2>
                    <span class="top-sub">Ranking actual</span>
                </div>

                <table class="top-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>QR</th>
                            <th>Visitas</th>
                        </tr>
                    </thead>
                    <tbody id="topQRs"></tbody>
                </table>
            </div>

            <div class="chart-box">
                <canvas id="visitsChart"></canvas>
            </div>
        </main>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                fetch('../../../FroBack/Api/Conexiones/TopQrs.php')
                .then(response => response.json())
                .then(data => {

                    const tbody = document.getElementById('topQRs');
                    tbody.innerHTML = '';

                    if (!data.length) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="3" style="text-align:center; padding:20px; color:#6b7280;">
                                    No hay datos disponibles
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    data.forEach((qr, index) => {

                        let medalClass = "";
                        if (index === 0) medalClass = "gold";
                        if (index === 1) medalClass = "silver";
                        if (index === 2) medalClass = "bronze";

                        tbody.insertAdjacentHTML("beforeend", `
                            <tr>
                                <td>
                                    <span class="rank ${medalClass}">
                                        #${index + 1}
                                    </span>
                                </td>
                                <td>${qr.codigo}</td>
                                <td>
                                    <span class="visits-badge">
                                        ${qr.visitas}
                                    </span>
                                </td>
                            </tr>
                        `);
                    });

                })
                .catch(error => {
                    console.error("Error cargando Top QRs:", error);
                });

                const ctx = document.getElementById('visitsChart');

                if (ctx) {
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: <?= json_encode($labels) ?>,
                            datasets: [{
                                data: <?= json_encode($data) ?>,
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79,70,229,.15)',
                                tension: .4,
                                fill: true,
                                pointRadius: 4,
                                pointBackgroundColor: '#4f46e5'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: "rgba(0,0,0,.05)"
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    </body>
</html>