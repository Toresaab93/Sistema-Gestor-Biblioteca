<?php 

require_once '../../Assets/PHP/User/ConfigUser.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - BiblioManager</title>
    
    <link rel="stylesheet" href="../../Assets/CSS/Userconfig.css?v=<?php echo time(); ?>">
    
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
        <div class="text">Configuración de Perfil</div>
        
        <div class="dashboard-wrapper">
            
            <?php if(!empty($msg_success)): ?>
                <div class="alert alert-success">
                    <i class='bx bx-check-circle'></i> <?php echo $msg_success; ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($msg_error)): ?>
                <div class="alert alert-error">
                    <i class='bx bx-error-circle'></i> <?php echo $msg_error; ?>
                </div>
            <?php endif; ?>

            <div class="settings-card">
                <div class="settings-header">
                    <h2>Datos Personales</h2>
                    <p>Información básica de tu cuenta.</p>
                </div>

                <div class="form-group">
                    <label>Nombre Completo (Solo lectura)</label>
                    <input type="text" class="form-control" value="<?php echo $userData['nombre']; ?>" readonly style="opacity: 0.7;">
                </div>

                <div class="form-group">
                    <label>Usuario / Matrícula (Solo lectura)</label>
                    <input type="text" class="form-control" value="<?php echo $userData['usuario']; ?>" readonly style="opacity: 0.7;">
                </div>
                
                <br>

                <div class="settings-header">
                    <h2>Seguridad</h2>
                    <p>Actualiza tu contraseña para mantener tu cuenta segura.</p>
                </div>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Contraseña Actual</label>
                        <input type="password" name="pass_actual" class="form-control" placeholder="Escribe tu contraseña actual..." required>
                    </div>

                    <div class="form-group">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="pass_nueva" class="form-control" placeholder="Escribe la nueva contraseña..." required>
                    </div>

                    <div class="form-group">
                        <label>Confirmar Nueva Contraseña</label>
                        <input type="password" name="pass_confirmar" class="form-control" placeholder="Repite la nueva contraseña..." required>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" name="btnUpdate" class="btn-save">
                            <i class='bx bx-save'></i> Guardar Cambios
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </section>

    <script src="../../Assets/JS/darkmode.js"></script>

</body>
</html>