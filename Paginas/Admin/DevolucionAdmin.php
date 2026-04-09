<?php
require_once "../../Assets/PHP/Admin/DevolucionBase.php";

if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'admin'){
    header("Location: ../../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devoluciones | Biblio Manager</title>
    
    <link rel="stylesheet" href="../../Assets/CSS/inicio.css">
    <link rel="stylesheet" href="../../Assets/CSS/devolucionesAdmin.css">
    
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
</head>
<body>

    <nav class="sidebar close">
        <header>
            <div class="image-text">
                <span class="image">
                    <img src="logo.png" alt="logo">
                </span>

                <div class="text header-text">
                    <span class="name">Biblio</span>
                    <span class="Profession">Manager</span>
                </div> 
            </div>
            <i class='bx bx-chevron-right toggle'></i> 
        </header>

        <div class="menu-bar">
            <div class="menu">
                <li class="search-box">
                    <i class='bx bx-search-alt icon'></i> 
                    <input type="text" placeholder="Search...">
                </li>
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="admin.php">
                            <i class='bx bx-home-alt icon'></i>
                            <span class="text nav-text">Dashboard</span> 
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="LibrosAdmin.php">
                            <i class='bx bx-book icon'></i> 
                            <span class="text nav-text">Libros</span> 
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="DevolucionAdmin.php">
                            <i class='bx  bx-refresh-ccw-alt icon'></i> 
                            <span class="text nav-text">Devoluciones</span> 
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="PrestamosAdmin.php">
                            <i class='bx  bx-book-open icon'></i> 
                            <span class="text nav-text">Prestamos</span> 
                        </a>
                    </li>
                </ul>
            </div>

            <div class="bottom-content">
                <li class="">
                    <a href="../../Assets/PHP/logout.php">
                        <i class='bx bx-arrow-out-left-square-half icon'></i> 
                        <span class="text nav-text">Logout</span> 
                    </a>
                </li>
                <li class="mode">
                    <div class="moon-sun">
                        <i class="bx bx-moon icon moon"></i>
                        <i class="bx bx-sun icon sun"></i>
                    </div>
                    <span class="mode-text text">Dark mode</span>
                    <div class="toggle-switch">
                        <span class="switch"></span>
                    </div>
                </li>
            </div>
        </div>
    </nav>

    <section class="home">
        <div class="text">Devolución de Libros</div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert-success">Libro recibido correctamente. Stock actualizado.</div>
        <?php endif; ?>

        <?php if(isset($error_msg)): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <input type="text" id="buscarPrestamo" placeholder="Buscar préstamo..." class="input-buscar">

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Libro Prestado</th>
                        <th>Fecha Préstamo</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($prestamos) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($prestamos)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo $row['usuario']; ?></strong>
                                <br><small><?php echo $row['nombre_completo']; ?></small>
                            </td>
                            <td><?php echo $row['titulo']; ?></td>
                            <td><?php echo date("d/m/Y", strtotime($row['fecha_prestamo'])); ?></td>
                            <td>
                                <a href="DevolucionAdmin.php?id_prestamo=<?php echo $row['id']; ?>&id_libro=<?php echo $row['id_libro']; ?>" 
                                   class="btn-guardar"
                                   onclick="return confirm('¿Confirmas recibir el libro: <?php echo $row['titulo']; ?>?');">
                                   <i class='bx bx-check-circle'></i> Recibir Libro
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 20px;">No hay libros pendientes de devolución.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="paginacion">
            <?php if($pagina > 1): ?>
                <a href="?pagina=<?php echo $pagina-1; ?>">&laquo; Anterior</a>
            <?php endif; ?>

            <?php for($i=1; $i<=$totalPaginas; $i++): ?>
                <a href="?pagina=<?php echo $i; ?>" class="<?php echo ($i == $pagina) ? 'activo' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if($pagina < $totalPaginas): ?>
                <a href="?pagina=<?php echo $pagina+1; ?>">Siguiente &raquo;</a>
            <?php endif; ?>
        </div>

    </section>

    <script src="../../Assets/JS/darkmode.js"></script>

</body>
</html>