<?php
session_start();

if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'user'){
    header("Location: ../../index.php");
    exit;
}

require '../../Assets/PHP/Conexion.php';

$username = $_SESSION["username"];
$msg_success = "";
$msg_error = "";


$queryData = "SELECT id, nombre, usuario, clave FROM usuarios WHERE usuario = '$username'";
$resData = mysqli_query($link, $queryData);

if(!$resData) {
    die("Error en la consulta: " . mysqli_error($link)); 
}

$userData = mysqli_fetch_assoc($resData);
$id_usuario = $userData['id'];


if(isset($_POST['btnUpdate'])){
    $pass_actual = $_POST['pass_actual'];
    $pass_nueva = $_POST['pass_nueva'];
    $pass_confirmar = $_POST['pass_confirmar'];

    if(!empty($pass_actual) && !empty($pass_nueva) && !empty($pass_confirmar)){
        
      
        if($pass_actual === $userData['clave']) {
            
            
            if($pass_nueva === $pass_confirmar){
                

                $updateSql = "UPDATE usuarios SET clave = '$pass_nueva' WHERE id = '$id_usuario'";
                
                if(mysqli_query($link, $updateSql)){
                    $msg_success = "¡Contraseña actualizada correctamente!";
                    $userData['clave'] = $pass_nueva; 
                } else {
                    $msg_error = "Error al actualizar: " . mysqli_error($link);
                }

            } else {
                $msg_error = "Las nuevas contraseñas no coinciden.";
            }

        } else {
            $msg_error = "La contraseña actual es incorrecta.";
        }

    } else {
        $msg_error = "Por favor completa todos los campos.";
    }
}
?>