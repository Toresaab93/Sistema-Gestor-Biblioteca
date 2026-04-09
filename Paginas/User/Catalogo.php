<?php


require '../../Assets/PHP/Conexion.php';

$sql = "SELECT * FROM libros ORDER BY titulo ASC";
$resultado = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - BiblioManager</title>
    
    <link rel="stylesheet" href="../../Assets/CSS/userCatalogo.css?v=<?php echo time(); ?>">
    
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
        <div class="text">Catálogo de Libros</div>
        
        <div class="dashboard-wrapper">
            
            <div class="search-container">
                <input type="text" id="buscadorLibros" class="search-input" placeholder="Buscar por título o autor...">
            </div>

            <div class="book-grid">
                <?php while($libro = mysqli_fetch_assoc($resultado)): ?>
                    <?php 
                        $hayStock = $libro['disponible'] > 0;
                    ?>
                    <div class="book-card" data-titulo="<?php echo strtolower($libro['titulo']); ?>" data-autor="<?php echo strtolower($libro['autor']); ?>">
                        
                        <div class="book-cover">
                            <i class='bx bx-book'></i>
                        </div>
                        
                        <div class="book-info">
                            <div class="book-title"><?php echo $libro['titulo']; ?></div>
                            <div class="book-author"><?php echo $libro['autor']; ?></div>
                            
                            <div class="book-footer">
                                <?php if($hayStock): ?>
                                    <span class="status-badge status-available">
                                        Disponible: <?php echo $libro['disponible']; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge status-out">Agotado</span>
                                <?php endif; ?>
                                
                                <span class="book-year"><?php echo $libro['año_publicacion']; ?></span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        </div>
    </section>
    
    <script>
        document.getElementById('buscadorLibros').addEventListener('keyup', function() {
            let texto = this.value.toLowerCase();
            let libros = document.querySelectorAll('.book-card');

            libros.forEach(libro => {
                let titulo = libro.getAttribute('data-titulo');
                let autor = libro.getAttribute('data-autor');

                if (titulo.includes(texto) || autor.includes(texto)) {
                    libro.style.display = 'flex';
                } else {
                    libro.style.display = 'none';
                }
            });
        });
    </script>

     <script src="../../Assets/JS/darkmode.js"></script>

</body>
</html>