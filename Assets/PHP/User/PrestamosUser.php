<?php
session_start();

if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'user'){
    header("Location: ../../index.php");
    exit;
}

require '../../Assets/PHP/Conexion.php';

$username = $_SESSION["username"];

$queryUsuario = "SELECT id FROM usuarios WHERE usuario = '$username'";
$resUsuario = mysqli_query($link, $queryUsuario);

if($resUsuario && mysqli_num_rows($resUsuario) > 0){
    $filaUsuario = mysqli_fetch_assoc($resUsuario);
    $id_usuario = $filaUsuario['id'];
} else {
  
    echo "Error: Usuario no encontrado.";
    exit;
}


$sql = "SELECT p.fecha_prestamo, p.fecha_devolucion, l.titulo, l.autor 
        FROM prestamos p 
        INNER JOIN libros l ON p.id_libro = l.id 
        WHERE p.id_usuario = '$id_usuario' 
        AND p.estado = 'activo'  
        ORDER BY p.fecha_devolucion ASC";

$resultado = mysqli_query($link, $sql);


?>