<?php
require '../../Assets/PHP/Admin/LibrosBase.php';

if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'admin'){
    header("Location: ../../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Assets/CSS/inicio.css">
    <link rel="stylesheet" href="../../Assets/CSS/librosAdmin.css">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
    <title>Gestión de Libros</title>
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
        <div class="text">Gestión de Libros</div>
        <button class="btn-agregar" onclick="abrirModal()">➕ Agregar Libro</button>
   
        <div id="modalAgregar" class="modal">
            <div class="modal-content">
                <span class="cerrar" onclick="cerrarModal()">&times;</span>
                <h2>Agregar nuevo libro</h2>
                <form method="POST">
                    <input type="text" name="titulo" placeholder="Título" required>
                    <input type="text" name="autor" placeholder="Autor" required>
                    <input type="number" name="anio" placeholder="Año de publicación" required>
                    <input type="text" name="isbn" placeholder="ISBN" required>
                    <input type="number" name="cantidad" placeholder="Cantidad" min="1" required>
                    <button type="submit" name="agregar" class="btn-guardar">Guardar</button>
                </form>
            </div>
        </div>

        <form method="GET" style="margin-bottom: 20px;">
            <input type="text" 
                   name="busqueda" 
                   class="input-buscar" 
                   placeholder="Buscar por título, autor o ISBN..." 
                   value="<?php echo isset($_GET['busqueda']) ? $_GET['busqueda'] : ''; ?>">
                   
            <button type="submit" style="display: none;"></button>

            <?php if(!empty($busqueda)): ?>
                <a href="LibrosAdmin.php" style="color: #dc3545; text-decoration: none; margin-left: 10px; font-weight: 500;">
                    <i class='bx bx-x'></i> Borrar filtro
                </a>
            <?php endif; ?>
        </form>
<div class="table-container">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Año</th>
                    <th>ISBN</th>
                    <th>Cantidad</th>
                    <th>Disponible</th>
                    <th>Acciones</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($libros)): ?>
                <tr>
                    <form method="POST">
                        <td><?php echo $row['id']; ?></td>
                        <td><input type="text" name="titulo" value="<?php echo $row['titulo']; ?>"></td>
                        <td><input type="text" name="autor" value="<?php echo $row['autor']; ?>"></td>
                        <td><input type="number" name="anio" value="<?php echo $row['año_publicacion']; ?>"></td>
                        <td><input type="text" name="isbn" value="<?php echo $row['isbn']; ?>"></td>
                        <td><input type="number" name="cantidad" value="<?php echo $row['cantidad']; ?>"></td>
                        <td><?php echo $row['disponible']; ?></td>
                        <td>
                            <input type="hidden" name="id_editar" value="<?php echo $row['id']; ?>">
                            
                            <button type="submit" name="editar_libro">Guardar</button>
                            
                            <a class="boton-eliminar" href="LibrosAdmin.php?eliminar=<?php echo $row['id']; ?>" onclick="return confirm('¿Eliminar este libro?')">Eliminar</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="paginacion">
            <?php if($pagina > 1): ?>
                <a href="?pagina=<?php echo $pagina-1; ?>&busqueda=<?php echo $busqueda; ?>">&laquo; Anterior</a>
            <?php endif; ?>

            <?php for($i=1; $i<=$totalPaginas; $i++): ?>
                <a href="?pagina=<?php echo $i; ?>&busqueda=<?php echo $busqueda; ?>" 
                   class="<?php echo ($i == $pagina) ? 'activo' : ''; ?>">
                   <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if($pagina < $totalPaginas): ?>
                <a href="?pagina=<?php echo $pagina+1; ?>&busqueda=<?php echo $busqueda; ?>">Siguiente &raquo;</a>
            <?php endif; ?>
        </div>
    </section>

    <script src="../../Assets/JS/darkmode.js"></script>
    <script src="../../Assets/JS/buscar.js?v=2"></script>
</body>
</html>