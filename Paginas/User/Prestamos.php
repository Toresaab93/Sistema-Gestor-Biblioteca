<?php
require_once '../../Assets/PHP/User/PrestamosUser.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Préstamos - BiblioManager</title>
    
    <link rel="stylesheet" href="../../Assets/CSS/userPrestamos.css?v=<?php echo time(); ?>">
    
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
        <div class="text">Mis Préstamos Activos</div>
        
        <div class="dashboard-wrapper">
            
            <?php if(mysqli_num_rows($resultado) > 0): ?>
                
                <div class="loans-grid">
                    <?php while($prestamo = mysqli_fetch_assoc($resultado)): ?>
    <?php 
        $fecha_hoy = date("Y-m-d");
        $fecha_limite = $prestamo['fecha_devolucion'];
        $fecha_inicio = $prestamo['fecha_prestamo'];

        // --- CORRECCIÓN DE FECHA 1970 ---
        // Verificamos si la fecha es nula, vacía o ceros
        $fecha_invalida = (empty($fecha_limite) || $fecha_limite == '0000-00-00');

        if ($fecha_invalida) {
            // Caso: No hay fecha definida
            $es_tarde = false; // No puede estar tarde si no hay fecha
            $texto_estado = 'PENDIENTE';
            $clase_card = ''; // Sin borde de color o color neutro
            $clase_badge = 'status-pending'; // Una clase nueva gris (opcional) o usa la verde
            $mostrar_fecha_limite = "Sin definir";
            $color_fecha = "var(--dash-text-light)";
        } else {
            // Caso: Fecha normal
            $es_tarde = ($fecha_hoy > $fecha_limite);
            $texto_estado = $es_tarde ? 'VENCIDO' : 'AL CORRIENTE';
            $clase_card = $es_tarde ? 'overdue' : 'on-time';
            $clase_badge = $es_tarde ? 'status-late' : 'status-active';
            $mostrar_fecha_limite = date("d/m/Y", strtotime($fecha_limite));
            $color_fecha = $es_tarde ? '#F44336' : 'inherit';
        }
    ?>

    <div class="loan-card <?php echo $clase_card; ?>">
        <div class="loan-header">
            <div class="loan-icon">
                <i class='bx bx-book-bookmark'></i>
            </div>
            <span class="loan-status <?php echo $clase_badge; ?>">
                <?php echo $texto_estado; ?>
            </span>
        </div>

        <div class="loan-info">
            <h3><?php echo $prestamo['titulo']; ?></h3>
            <p><?php echo $prestamo['autor']; ?></p>
        </div>

        <div class="loan-dates">
            <div class="date-box">
                <span class="date-label">Solicitado el:</span>
                <span class="date-value"><?php echo date("d/m/Y", strtotime($fecha_inicio)); ?></span>
            </div>
            <div class="date-box" style="text-align: right;">
                <span class="date-label">Devolver antes de:</span>
                <span class="date-value" style="color: <?php echo $color_fecha; ?>">
                    <?php echo $mostrar_fecha_limite; ?>
                </span>
            </div>
        </div>
    </div>

<?php endwhile; ?>
                </div>

            <?php else: ?>
                <div style="text-align: center; margin-top: 50px; color: var(--dash-text-light);">
                    <i class='bx bx-happy-beaming' style="font-size: 50px; margin-bottom: 15px;"></i>
                    <h2>¡No tienes préstamos activos!</h2>
                    <p>Visita el <a href="Catalogo.php" style="color: var(--primary-color);">Catálogo</a> para pedir un libro.</p>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <script src="../../Assets/JS/darkmode.js"></script>

</body>
</html>