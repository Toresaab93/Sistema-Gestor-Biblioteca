<?php
require_once "../../Assets/PHP/Admin/PrestamosBase.php"; 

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
    <title>Nuevo Préstamo | Biblio Manager</title>
    
 
     <link rel="stylesheet" href="../../Assets/CSS/inicio.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../Assets/CSS/prestamosAdmin.css?v=<?php echo time(); ?>">
    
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
        <div class="text">Realizar Préstamo</div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'exito'): ?>
            <script>alert('¡Préstamo realizado con éxito!');</script>
        <?php endif; ?>

        <?php if(isset($error_msg)): ?>
            <script>alert('Error: <?php echo $error_msg; ?>');</script>
        <?php endif; ?>

        <div class="form-prestamo">
            <form method="POST">
                <div class="form-group">
                    <label>Seleccionar Usuario / Alumno:</label>
                    <select name="id_usuario" class="form-control" required>
                        <option value="">-- Elige un usuario --</option>
                        <?php while($rowUser = mysqli_fetch_assoc($resultUsuarios)): ?>
                            <option value="<?php echo $rowUser['id']; ?>">
                                <?php echo $rowUser['nombre']; ?> (<?php echo $rowUser['usuario']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Seleccionar Libro (Disponible):</label>
                    <select name="id_libro" class="form-control" required>
                        <option value="">-- Elige un libro --</option>
                        <?php while($rowLibro = mysqli_fetch_assoc($resultLibros)): ?>
                            <option value="<?php echo $rowLibro['id']; ?>">
                                <?php echo $rowLibro['titulo']; ?> — Stock: <?php echo $rowLibro['disponible']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" name="prestar" class="btn-prestar">
                    <i class='bx bx-save'></i> Registrar Préstamo
                </button>
            </form>
        </div>

        <div class="text text-historial">Últimos préstamos registrados</div>
        <div class="table-container">
            <table>
                <thead>
                    <tr><th>ID</th><th>Usuario</th><th>Libro</th><th>Fecha</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    <?php while($historial = mysqli_fetch_assoc($resultHistorial)): ?>
                        <tr>
                            <td>#<?php echo $historial['id']; ?></td>
                            <td><?php echo $historial['usuario']; ?></td>
                            <td><?php echo $historial['titulo']; ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($historial['fecha_prestamo'])); ?></td>
                            
                            <td>
                                <?php if($historial['estado'] == 'activo'): ?>
                                    <span style="color: #28a745; font-weight: bold;">Activo</span>
                                <?php else: ?>
                                    <span style="color: #6c757d; font-weight: bold;">Devuelto</span>
                                <?php endif; ?>
                            </td>
                            
                        </tr>
                        <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </section>

    <script src="../../Assets/JS/darkmode.js"></script>

</body>
</html>