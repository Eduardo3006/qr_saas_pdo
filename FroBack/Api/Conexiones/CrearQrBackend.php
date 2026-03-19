<?php
    require_once(__DIR__ . '/../Conexion/Bd.php');
    require_once(__DIR__ . '/../Helpers/PlanHelper.php');

    if(!isset($_SESSION['cliente_id'])){
        header('Location: ../../public/login.php');
        exit;
    }

    $mensaje = '';
    $codigo = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $cliente_id = $_SESSION['cliente_id'];

    if(!puedeCrearQr($db, $cliente_id)){
        header("Location: CrearQr.php?error=limite_plan");
        exit();
    }

    $destino   = trim($_POST['destino'] ?? '');
    $color     = $_POST['color'] ?? '#000000';
    $bg_color  = $_POST['bg_color'] ?? '#ffffff';
    $style     = $_POST['style'] ?? 'square';
    $logo_size = (int)($_POST['logo_size'] ?? 22);

    if($logo_size < 10 || $logo_size > 30){
        $logo_size = 22;
    }

    $allowedStyles = [
        'square','dots','rounded',
        'extra-rounded','classy','classy-rounded'
    ];

    if(!in_array($style, $allowedStyles)){
        $style = 'square';
    }

    if(!filter_var($destino, FILTER_VALIDATE_URL)){
        $mensaje = "URL inválida";
    } 
    else{

        $codigo = bin2hex(random_bytes(4));

        $qrDir = __DIR__ . '/../../qrs_generados/';

        if(!is_dir($qrDir)){
            mkdir($qrDir, 0755, true);
        }

        $qrPath = 'qrs_generados/' . $codigo . '.png';
        $qrFullPath = $qrDir . $codigo . '.png';

        if(isset($_FILES['qr_image']) && $_FILES['qr_image']['error'] === 0){
            move_uploaded_file($_FILES['qr_image']['tmp_name'], $qrFullPath);
        } 
        else{
            die("No se recibió la imagen del QR");
        }

        $stmt = $db->prepare("INSERT INTO qrs
            (codigo, destino, cliente_id, color, logo_size, style, bg_color, qr_path)
            VALUES(:codigo, :destino, :cliente, :color, :logo_size, :style, :bg_color, :qr_path)");

        $stmt->execute([
            'codigo'    => $codigo,
            'destino'   => $destino,
            'cliente'   => $cliente_id,
            'color'     => $color,
            'logo_size' => $logo_size,
            'style'     => $style,
            'bg_color'  => $bg_color,
            'qr_path'   => $qrPath
        ]);

        $mensaje = "QR creado correctamente";
    }
}
 
?>