<?php
    require_once(__DIR__ . '/../Conexion/Bd.php');

    if(!isset($_SESSION['cliente_id'])){
        header("Location: login.php");
        exit();
    }

    $id = $_SESSION['cliente_id'];

    $stmt = $db->prepare("SELECT * FROM clientes WHERE id = :id");
    $stmt->execute(["id" => $id]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if(isset($_POST['update_profile'])){

        $nombre = trim($_POST['nombre']);
        $nombre_sistema = trim($_POST['nombre_sistema']);
        $logoPath = $cliente['logo'];

        if(!empty($_FILES['logo']['name'])){

            $permitidos = ['image/png','image/jpeg','image/jpg'];
            
            if(in_array($_FILES['logo']['type'], $permitidos)){

                $fileName = time() . "_" . basename($_FILES['logo']['name']);
                $uploadDir = "../../public/uploads/";
                $logoPath = $uploadDir . $fileName;

                move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath);
            }
        }

        $update = $db->prepare("UPDATE clientes SET nombre = :nombre, nombre_sistema = :nombre_sistema, logo = :logo
            WHERE id = :id");

        $update->execute([
            "nombre" => $nombre,
            "nombre_sistema" => $nombre_sistema,
            "logo" => $logoPath,
            "id" => $id
        ]);

        header("Location: ../../public/QrCliente/Perfil.php?success=1");
        exit();
    }

    if(isset($_POST['change_password'])){
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        $stmt = $db->prepare("SELECT password FROM clientes WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!password_verify($current, $user['password'])){
            header("Location: ../../public/QrCliente/Perfil.php?error=actual_incorrecta");
            exit();
        }

        if($new !== $confirm){
            header("Location: ../../public/QrCliente/Perfil.php?error=no_coinciden");
            exit();
        }

        if(strlen($new) < 6){
            header("Location: ../../public/QrCliente/Perfil.php?error=corta");
            exit();
        }

        $newHash = password_hash($new, PASSWORD_DEFAULT);

        $update = $db->prepare("UPDATE clientes SET password = :password WHERE id = :id");
        $update->execute([
            "password" => $newHash,
            "id" => $id
        ]);

        header("Location: ../../public/QrCliente/Perfil.php?success_pass=1");
        exit();
    }
?>
