<?php


session_start();
require_once __DIR__ . "/../Conexion.php"; 

if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'admin'){
    header("Location: ../../index.php");
    exit;
}

if(isset($_POST['prestar'])){
    $id_usuario = $_POST['id_usuario'];
    $id_libro = $_POST['id_libro'];
    
    
    if(!empty($id_usuario) && !empty($id_libro)){
        
        mysqli_begin_transaction($link);

        try {
            $sqlUpdate = "UPDATE libros SET disponible = disponible - 1 WHERE id = ? AND disponible > 0";
            
            $stmtUpd = mysqli_prepare($link, $sqlUpdate);
            mysqli_stmt_bind_param($stmtUpd, "i", $id_libro);
            mysqli_stmt_execute($stmtUpd);
            
          
            if(mysqli_affected_rows($link) > 0){
                
           
                $fecha_prestamo = date("Y-m-d H:i:s"); 
                
                $fecha_devolucion = date("Y-m-d", strtotime($fecha_prestamo . "+ 7 days"));
                
                $sqlInsert = "INSERT INTO prestamos (id_usuario, id_libro, fecha_prestamo, fecha_devolucion, estado) VALUES (?, ?, ?, ?, 'activo')";
                $stmtInsert = mysqli_prepare($link, $sqlInsert);

                mysqli_stmt_bind_param($stmtInsert, "iiss", $id_usuario, $id_libro, $fecha_prestamo, $fecha_devolucion);
                
                if(mysqli_stmt_execute($stmtInsert)){
                    mysqli_stmt_close($stmtInsert);
                    mysqli_stmt_close($stmtUpd);
                    mysqli_commit($link);
                    
                    header("Location: PrestamosAdmin.php?msg=exito");
                    exit;
                } else {
                    throw new Exception("Error al registrar el préstamo.");
                }

            } else {
                mysqli_stmt_close($stmtUpd);
                throw new Exception("¡El libro seleccionado ya NO tiene stock disponible!");
            }

        } catch (Exception $e) {
            mysqli_rollback($link); 
            $error_msg = $e->getMessage();
        }
    } else { 
        $error_msg = "Por favor selecciona un usuario y un libro.";
    }
}



$queryUsuarios = "SELECT id, nombre, usuario FROM usuarios ORDER BY nombre ASC";
$resultUsuarios = mysqli_query($link, $queryUsuarios);

$queryLibros = "SELECT id, titulo, autor, disponible FROM libros WHERE disponible > 0 ORDER BY titulo ASC";
$resultLibros = mysqli_query($link, $queryLibros);


$queryHistorial = "SELECT p.id, p.fecha_prestamo, p.fecha_devolucion, p.estado, u.nombre as usuario, l.titulo 
                   FROM prestamos p
                   INNER JOIN usuarios u ON p.id_usuario = u.id
                   INNER JOIN libros l ON p.id_libro = l.id
                   ORDER BY p.id DESC LIMIT 5";
$resultHistorial = mysqli_query($link, $queryHistorial);
?>