<?php
session_start();

require_once "../../Assets/PHP/Conexion.php";

if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'admin'){
    header("Location: ../../index.php");
    exit;
}

$librosPorPagina = 10;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if($pagina < 1) $pagina = 1;
$offset = ($pagina - 1) * $librosPorPagina;



if(isset($_POST['agregar'])){
    $titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : "";
    $autor = isset($_POST['autor']) ? trim($_POST['autor']) : "";
    $anio = isset($_POST['anio']) ? trim($_POST['anio']) : "";
    $isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : "";
    $cantidad = isset($_POST['cantidad']) ? trim($_POST['cantidad']) : "";

   
    if($titulo != "" && $autor != "" && $cantidad != ""){
        
        $sql = "INSERT INTO libros (titulo, autor, año_publicacion, isbn, cantidad, disponible) VALUES (?, ?, ?, ?, ?, ?)";
        
        if($stmt = mysqli_prepare($link, $sql)){
  
            mysqli_stmt_bind_param($stmt, "ssssii", $titulo, $autor, $anio, $isbn, $cantidad, $cantidad);
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                echo "<script>alert('Libro agregado correctamente'); window.location.href='LibrosAdmin.php';</script>";
                exit;
            } else {
                die("Error SQL al guardar: " . mysqli_stmt_error($stmt));
            }
        } else {
            die("Error preparando consulta: " . mysqli_error($link));
        }
    } else {
        echo "<script>alert('Faltan campos obligatorios');</script>";
    }
}


if(isset($_POST['editar_libro'])){
    $id_editar = $_POST['id_editar'];
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $anio = trim($_POST['anio']);
    $isbn = trim($_POST['isbn']);
    $cantidad = (int)trim($_POST['cantidad']); 

    if(!empty($titulo) && !empty($autor)){
        
        
        $consulta_actual = "SELECT cantidad, disponible FROM libros WHERE id = ?";
        
        if($stmt_info = mysqli_prepare($link, $consulta_actual)){
            mysqli_stmt_bind_param($stmt_info, "i", $id_editar);
            mysqli_stmt_execute($stmt_info);
            mysqli_stmt_bind_result($stmt_info, $cant_antigua, $disp_antigua);
            
            if(mysqli_stmt_fetch($stmt_info)){
         
                mysqli_stmt_close($stmt_info);

         
                $prestados = $cant_antigua - $disp_antigua;

            
                $nuevo_disponible = $cantidad - $prestados;

     
                if($nuevo_disponible < 0){
                    echo "<script>alert('Error: No puedes reducir la cantidad a menos de los libros que ya están prestados ($prestados).'); window.location.href='LibrosAdmin.php';</script>";
                    exit;
                }

                $sql = "UPDATE libros SET titulo=?, autor=?, año_publicacion=?, isbn=?, cantidad=?, disponible=? WHERE id=?";
                
                if($stmt = mysqli_prepare($link, $sql)){
            
                    mysqli_stmt_bind_param($stmt, "ssssiii", $titulo, $autor, $anio, $isbn, $cantidad, $nuevo_disponible, $id_editar);
                    
                    if(mysqli_stmt_execute($stmt)){
                        echo "<script>alert('Libro actualizado correctamente'); window.location.href='LibrosAdmin.php';</script>";
                        exit; 
                    } else {
                        echo "<script>alert('Error al actualizar');</script>";
                    }
                    mysqli_stmt_close($stmt);
                }
            } else {
                mysqli_stmt_close($stmt_info); 
            }
        }
    }
}

if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM libros WHERE id = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
        
            echo "<script>window.location.href='LibrosAdmin.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error al eliminar. Puede que tenga préstamos activos.'); window.location.href='LibrosAdmin.php';</script>";
        }
    }
}

$busqueda = isset($_GET['busqueda']) ? mysqli_real_escape_string($link, $_GET['busqueda']) : '';


$condicion = "WHERE 1=1"; 
if(!empty($busqueda)){
    $condicion .= " AND (titulo LIKE '%$busqueda%' OR autor LIKE '%$busqueda%' OR isbn LIKE '%$busqueda%')";
}


$sqlCount = "SELECT COUNT(*) as total FROM libros $condicion";
$resultCount = mysqli_query($link, $sqlCount);
$totalLibros = mysqli_fetch_assoc($resultCount)['total'];
$totalPaginas = ceil($totalLibros / $librosPorPagina);


$sql = "SELECT * FROM libros 
        $condicion 
        ORDER BY id DESC 
        LIMIT $librosPorPagina OFFSET $offset";

$libros = mysqli_query($link, $sql);

if(!$libros) {
    die("Error en la consulta de libros: " . mysqli_error($link));
}
?>