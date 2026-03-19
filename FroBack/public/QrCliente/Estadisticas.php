<?php 
    require_once '../../API/Conexiones/EstadisticasQrBackend.php';
    require_once '../../API/Middleware/PlanMiddleware.php';
    require_once '../../API/Helpers/PlanLimits.php';
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="initial-scale=1.0, maximum-scale=2.0">
        <title>Visitas por país | QR COMMAND</title>

        <link rel="stylesheet" href="../../libreria/css/style.css">
        <link rel="stylesheet" href="../../libreria/css/dashboard.css">
        <link rel="stylesheet" href="../../libreria/css/estadistica.css">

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
                <a href="Dashboard.php">Dashboard</a>
                <a href="CrearQr.php">Crear QR</a>
                <a href="MisQrs.php">Mis QRs</a>
                <a href="Perfil.php">Mi perfil</a>

                <div class="menu-separator"></div>

                <a href="../../Api/Conexiones/Logout.php" class="logout">Salir</a>
            </nav>
        </aside>

        <main class="content">
            <?php
                $dias_restantes = floor((strtotime($plan_fin) - time()) / 86400);

                if($dias_restantes <= 3 && PLAN === 'free'):
            ?>
                <div class="alert-plan">
                    Tu plan FREE vence en <?= $dias_restantes ?> días.
                </div>
            <?php endif; ?>
            <div class="page-header">
                <h1>🌍 Visitas por país</h1>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total de visitas</h3>
                    <p><?= $totalGeneral ?></p>
                </div>

                <div class="stat-card">
                    <h3>País principal</h3>
                    <p><?= htmlspecialchars($principal) ?></p>
                </div>
            </div>

            <div class="chart-box" style="height:360px">
                <canvas id="countryChart"></canvas>
            </div>

            <div class="table-box">
                <table class="table">
                    <thead>
                        <tr>
                            <th>País</th>
                            <th>Visitas</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($paises as $i => $pais): ?>
                            <tr>
                                <td><?= htmlspecialchars($pais) ?></td>
                                <td><?= $totales[$i] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>

        <script>
            new Chart(document.getElementById('countryChart'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode($paises) ?>,
                    datasets: [{
                        data: <?= json_encode($totales) ?>,
                        backgroundColor: '#4f46e5',
                        borderRadius: 6
                    }]
                },
                options:{
                    responsive:true,
                    plugins:{
                        legend:{ display:false }
                    },
                    scales:{
                        y:{ beginAtZero:true }
                    }
                }
            });
        </script>
    </body>
</html>