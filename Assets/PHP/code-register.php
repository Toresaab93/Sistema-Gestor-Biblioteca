<?php
require_once "Conexion.php";


$username = $email = $password = $name = "";
$username_error = $email_error = $password_error = $name_error = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {


    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

  
    if(empty($name)){
        $name_error = "Por favor, ingrese un nombre";
    }

  
    if(empty($email)){
        $email_error = "Por favor, ingrese un correo";
    } else {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $email);
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $email_error = "Este correo ya está en uso";
                }
            }
            mysqli_stmt_close($stmt);
        }
    }


    if(empty($username)){
        $username_error = "Por favor, ingrese un nombre de usuario";
    } else {
        $sql = "SELECT id FROM usuarios WHERE usuario = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $username);
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_error = "Este usuario ya existe";
                }
            }
            mysqli_stmt_close($stmt);
        }
    }

   
    if(empty($password)){
        $password_error = "Por favor, ingrese una contraseña";
    } elseif(strlen($password) < 8){
        $password_error = "La contraseña debe tener al menos 8 caracteres";
    }


    if(empty($name_error) && empty($email_error) && empty($username_error) && empty($password_error)){
        $sql = "INSERT INTO usuarios (nombre, email, usuario, clave) VALUES (?, ?, ?, ?)";
        if($stmt = mysqli_prepare($link, $sql)){
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $username, $hashed_password);
           if(mysqli_stmt_execute($stmt)){
            $success_msg = "Registro exitoso. Ahora puedes iniciar sesión.";
 
            }else {
                echo "Algo salió mal, inténtalo de nuevo más tarde.";
            }
            mysqli_stmt_close($stmt);
        }
    }


}
?>
