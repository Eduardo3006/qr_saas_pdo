<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="initial-scale=1.0, maximum-scale=2.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

        <link rel="icon" type="image/png" href="FroBack/img/ico/command.png">
        
        <title>QR COMMAND || <?php echo date('Y');?></title>

        <link rel="stylesheet" href="FroBack/libreria/css/panel.css">
    </head>

    <body>
        <header class="navbar">
            <div class="logo">
                <img src="FroBack/img/ImagenesPrincipal/img-01.png" alt="QR Command">
            </div>

            <div class="nav-buttons">
                <a href="FroBack/public/login.php" class="btn-outline">
                    Ingresar
                </a>

                <a href="FroBack/public/register.php" class="btn">
                    Crear Cuenta
                </a>
            </div>
        </header>

        <section class="hero">
            <h1>
                Convierte tus QR en una herramienta poderosa
            </h1>

            <p>
                Crea, gestiona y analiza tus códigos QR con tu propia marca.
                Plataforma profesional para restaurantes, negocios y eventos.
            </p>

            <a href="FroBack/public/register.php" class="btn">
                Empezar Gratis
            </a>
        </section>

        <section class="section">
            <h2>Planes</h2>

            <div class="planes">
                <div class="plan">
                    <h3>Free</h3>
                    <div class="precio">
                        $0 MXN
                    </div>

                    <ul>
                        <li>✔ 5 QRs activos</li>
                        <li>✔ Estadísticas básicas</li>
                        <li>✔ Panel de control</li>
                    </ul>

                    <a href="FroBack/public/register.php?plan=free" class="btn">
                        Comenzar
                    </a>
                </div>

                <div class="plan destacado">
                    <h3>Pro</h3>
                    <div class="precio">
                        $349 MXN / mes
                    </div>

                    <ul>
                        <li>✔ QRs ilimitados</li>
                        <li>✔ Estadísticas avanzadas</li>
                        <li>✔ Personalización completa</li>
                        <li>✔ Soporte prioritario</li>
                    </ul>
                    
                    <a href="FroBack/public/register.php?plan=pro" class="btn">
                        Elegir Pro
                    </a>
                </div>

                <div class="plan">
                    <h3>Enterprise</h3>

                    <div class="precio">
                        $899 MXN / mes
                    </div>
                    <ul>
                        <li>✔ Todo lo de Pro</li>
                        <li>✔ Marca blanca</li>
                        <li>✔ Multi usuario</li>
                        <li>✔ Soporte dedicado</li>
                    </ul>
                    <a href="FroBack/public/register.php?plan=enterprise" class="btn">
                        Contactar
                    </a>
                </div>
            </div>
        </section>

        <footer class="footer">
            © <?= date("Y") ?> QR COMMAND. Todos los derechos reservados.
        </footer>
    </body>
</html>