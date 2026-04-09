<?php
session_start();
require_once "../../Assets/PHP/conexion.php";

if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'admin'){
    header("Location: ../../index.php");
    exit;
}


$totalUsuarios = $link->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$totalLibros = $link->query("SELECT COUNT(*) AS total FROM libros")->fetch_assoc()['total'];
$totalPrestamos = $link->query("SELECT COUNT(*) AS total FROM prestamos")->fetch_assoc()['total'];
$librosDisponibles = $link->query("SELECT COUNT(*) AS total FROM libros WHERE disponible = 1")->fetch_assoc()['total'];
$librosPrestados = $link->query("SELECT COUNT(*) AS total FROM libros WHERE disponible = 0")->fetch_assoc()['total'];


$dashboardData = [
    "usuarios" => (int)$totalUsuarios,
    "libros" => (int)$totalLibros,
    "prestamos" => (int)$totalPrestamos,
    "disponibles" => (int)$librosDisponibles,
    "prestados" => (int)$librosPrestados
];
?>