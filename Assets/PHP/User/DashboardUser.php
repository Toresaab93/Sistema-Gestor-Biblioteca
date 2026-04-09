<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Conexion.php';


$usuario_sesion = $_SESSION['username']; 


$queryUser = "SELECT id FROM usuarios WHERE usuario = '$usuario_sesion'"; 


$resUser = mysqli_query($link, $queryUser);

if($resUser && mysqli_num_rows($resUser) > 0){
    $filaUser = mysqli_fetch_assoc($resUser);
    $id_usuario = $filaUser['id'];
} else {
    $id_usuario = 0; 
}




$sqlLibros = "SELECT SUM(cantidad) as total FROM libros";
$resLibros = mysqli_query($link, $sqlLibros);
$dataLibros = mysqli_fetch_assoc($resLibros);
$totalLibros = $dataLibros['total'] ? $dataLibros['total'] : 0;


$sqlMisPrestamos = "SELECT COUNT(*) as cantidad FROM prestamos WHERE id_usuario = '$id_usuario' AND estado = 'activo'";
$resMis = mysqli_query($link, $sqlMisPrestamos);
$dataMis = mysqli_fetch_assoc($resMis);
$misPrestamos = $dataMis['cantidad'] ? $dataMis['cantidad'] : 0;


$sqlDisp = "SELECT SUM(disponible) as disponibles FROM libros";
$resDisp = mysqli_query($link, $sqlDisp);
$dataDisp = mysqli_fetch_assoc($resDisp);
$globalDisponibles = $dataDisp['disponibles'] ? $dataDisp['disponibles'] : 0;


$globalPrestados = $totalLibros - $globalDisponibles;


$dashboardData = [
    'libros' => (int)$totalLibros, 
    'usuarios' => 'Activa', 
    'prestamos' => (int)$misPrestamos, 
    'disponibles' => (int)$globalDisponibles,
    'prestados_globales' => (int)$globalPrestados 
];
?>