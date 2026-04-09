<?php

require '../../Assets/PHP/User/HistorialUser.php';  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - BiblioManager</title>
    
    <link rel="stylesheet" href="../../Assets/CSS/userHistorial.css?v=<?php echo time(); ?>">
    
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
</head>
<body>
    <nav class="sidebar close">
        <header>
            <div class="image-text">
                <span class="image"><img src="logo.png" alt="logo"></span>
                <div class="text header-text">
                    <span class="name">Biblio</span>
                    <span class="Profession">Student</span> </div> 
            </div>
            <i class='bx bx-chevron-right toggle'></i> 
        </header>

        <div class="menu-bar">
            <div class="menu">
                <li class="search-box">
                    <i class='bx bx-search-alt icon'></i> 
                    <input type="text" placeholder="Buscar libro...">
                </li>
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="inicio.php">
                            <i class='bx bx-home-alt icon'></i>
                            <span class="text nav-text">Mi Panel</span>
                        </a>
                    </li>
                    <li class="nav-link">
                    <a href="Catalogo.php"> <i class='bx  bx-book-library icon'></i> 
                            <span class="text nav-text">Catálogo</span>
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="Prestamos.php"> <i class='bx  bx-book-open icon'></i> 
                            <span class="text nav-text">Mis Préstamos</span>
                        </a>
                    </li>
                       <li class="nav-link">
                        <a href="Historial.php">
                            <i class='bx bx-history icon'></i>
                            <span class="text nav-text">Mi Historial</span>
                        </a>
                     </li>
                     <li class="nav-link">
                        <a href="Config.php">
                            <i class='bx bx-cog icon'></i>
                            <span class="text nav-text">Configuración</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="bottom-content">
                <li class=""><a href="../../Assets/PHP/logout.php"><i class='bx bx-arrow-out-left-square-half icon'></i><span class="text nav-text">Salir</span></a></li>
                <li class="mode">
                    <div class="moon-sun"><i class="bx bx-moon icon moon"></i><i class="bx bx-sun icon sun"></i></div>
                    <span class="mode-text text">Dark mode</span>
                    <div class="toggle-switch"><span class="switch"></span></div>
                </li>
            </div>
        </div>
    </nav>

    <section class="home">
        <div class="text">Mi Historial de Lectura</div>
        
        <div class="dashboard-wrapper">
            
            <?php if(mysqli_num_rows($resultado) > 0): ?>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Libro / Autor</th>
                                <th>Fecha Solicitud</th>
                                <th>Fecha Entrega</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
                                <tr>
                                    <td>
                                        <i class='bx bx-book-alt table-icon'></i>
                                        <strong><?php echo $fila['titulo']; ?></strong>
                                        <div style="font-size: 12px; color: var(--dash-text-light); padding-left: 28px;">
                                            <?php echo $fila['autor']; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo date("d/m/Y", strtotime($fila['fecha_prestamo'])); ?>
                                    </td>
                                    <td>
                                        <?php echo date("d/m/Y", strtotime($fila['fecha_devolucion'])); ?>
                                    </td>
                                    <td>
                                        <span class="status-finished">
                                            <i class='bx bx-check-double'></i> Devuelto
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <div style="text-align: center; margin-top: 50px; color: var(--dash-text-light);">
                    <i class='bx bx-time-five' style="font-size: 50px; margin-bottom: 15px;"></i>
                    <h2>Aún no tienes historial.</h2>
                    <p>Cuando devuelvas un libro, aparecerá aquí.</p>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <script src="../../Assets/JS/darkmode.js"></script>

</body>
</html>