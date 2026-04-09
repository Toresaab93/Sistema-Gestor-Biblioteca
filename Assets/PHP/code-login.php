<?php
session_start();
require_once 'Conexion.php';

if(isset($_POST['username']) && isset($_POST['password'])){
    
    $usuario = mysqli_real_escape_string($link, $_POST['username']);
    $password_ingresada = $_POST['password']; 

    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' OR email = '$usuario'";
    $resultado = mysqli_query($link, $sql);

    if(mysqli_num_rows($resultado) > 0){
        $row = mysqli_fetch_assoc($resultado);
        
      
        if(password_verify($password_ingresada, $row['clave'])){ 
            
          
            $_SESSION['username'] = $row['usuario'];
            $_SESSION['rol'] = $row['rol'];
            $_SESSION['id_usuario'] = $row['id'];

            if($row['rol'] == 'admin'){
                header("Location: ../../Paginas/Admin/admin.php");
            } else {
                header("Location: ../../Paginas/User/inicio.php"); 
            }
            exit;

        } else {
            $_SESSION['login_error'] = "Contraseña incorrecta"; 
            header("Location: ../../index.php"); 
            exit;
        }

    } else {
        $_SESSION['login_error'] = "El usuario no existe";
        header("Location: ../../index.php");
        exit;
    }

} else {
    header("Location: ../../index.php");
    exit;
}
?>