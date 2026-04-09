<?php

session_start();

require_once __DIR__ . "/../Conexion.php";


if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'admin'){
    header("Location: ../../index.php");
    exit;
}


$registrosPorPagina = 10;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if($pagina < 1) $pagina = 1;
$offset = ($pagina - 1) * $registrosPorPagina;


if(isset($_GET['id_prestamo']) && isset($_GET['id_libro'])){
    
    $id_prestamo = $_GET['id_prestamo'];
    $id_libro = $_GET['id_libro'];
    $fecha_actual = date('Y-m-d H:i:s');

   
    mysqli_begin_transaction($link);

    try {
     
        $sql = "UPDATE prestamos SET estado = 'devuelto', fecha_devolucion = ? WHERE id = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "si", $fecha_actual, $id_prestamo);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            throw new Exception("Error al actualizar el préstamo.");
        }

      
        $sqlStock = "UPDATE libros SET disponible = disponible + 1 WHERE id = ?";
        if($stmtStock = mysqli_prepare($link, $sqlStock)){
            mysqli_stmt_bind_param($stmtStock, "i", $id_libro);
            mysqli_stmt_execute($stmtStock);
            mysqli_stmt_close($stmtStock);
        } else {
            throw new Exception("Error al actualizar el stock.");
        }

        mysqli_commit($link);

      
        header("Location: DevolucionAdmin.php?msg=ok");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($link);
        $error_msg = "Error en la devolución: " . $e->getMessage();
    }
}


$sqlCount = "SELECT COUNT(*) as total FROM prestamos WHERE estado = 'activo'";
$resultCount = mysqli_query($link, $sqlCount);
$totalRegistros = mysqli_fetch_assoc($resultCount)['total'];
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);


$sql = "SELECT p.id, p.fecha_prestamo, u.usuario, u.nombre as nombre_completo, l.titulo, l.id as id_libro 
        FROM prestamos p
        INNER JOIN usuarios u ON p.id_usuario = u.id
        INNER JOIN libros l ON p.id_libro = l.id
        WHERE p.estado = 'activo'
        ORDER BY p.fecha_prestamo ASC
        LIMIT $registrosPorPagina OFFSET $offset";

$prestamos = mysqli_query($link, $sql);

if(!$prestamos) {
    die("Error SQL: " . mysqli_error($link));
}




?>