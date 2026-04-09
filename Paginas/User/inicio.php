<?php
require '../../Assets/PHP/User/DashboardUser.php'; 


if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== 'user'){
    header("Location: ../../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Panel - BiblioManager</title>
    
    <link rel="stylesheet" href="../../Assets/CSS/userInicio.css?v=<?php echo time(); ?>">
    
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
    
    <script src="https://unpkg.com/react@18/umd/react.development.js" crossorigin></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js" crossorigin></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <div class="text">Bienvenido</div>
        <div id="root"></div>
    </section>

    <script>
        const dashboardData = <?php echo json_encode($dashboardData); ?>;
    </script>
    
    <script src="../../Assets/JS/darkmode.js"></script>
    <script src="../../Assets/JS/buscar.js"></script>

    <script type="text/babel">
        const { useEffect, useState } = React;

        function Dashboard({ data }) {
            // CORRECCIÓN 3: Agregamos la detección de Dark Mode para los gráficos
            const [isDarkMode, setIsDarkMode] = useState(document.body.classList.contains('dark'));

            useEffect(() => {
                const observer = new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        if (mutation.attributeName === 'class') {
                            setIsDarkMode(document.body.classList.contains('dark'));
                        }
                    });
                });
                observer.observe(document.body, { attributes: true });
                return () => observer.disconnect();
            }, []);

            useEffect(() => {
                // Colores dinámicos
                const textColor = isDarkMode ? '#E4E6EB' : '#A3AED0';
                const gridColor = isDarkMode ? '#3A3B3C' : '#E0E0E0';
                const bgPrestados = isDarkMode ? '#3A3B3C' : '#EFF4FB';

                Chart.defaults.font.family = "'Poppins', sans-serif";
                Chart.defaults.color = textColor;

                // --- Gráfico 1 ---
                const ctxDoughnut = document.getElementById("chartInventario")?.getContext("2d");
                let chart1;
                if (ctxDoughnut) {
                    chart1 = new Chart(ctxDoughnut, {
                        type: "doughnut",
                        data: {
                            labels: ["Disponibles", "Prestados"],
                            datasets: [{
                                data: [data.disponibles, data.prestados],
                                backgroundColor: ["#4318FF", bgPrestados], 
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '75%', 
                            plugins: {
                                legend: { position: "bottom", labels: { usePointStyle: true, padding: 20, color: textColor } },
                            }
                        }
                    });
                }

                // --- Gráfico 2 ---
                const ctxBar = document.getElementById("chartActividad")?.getContext("2d");
                let chart2;
                if (ctxBar) {
                    chart2 = new Chart(ctxBar, {
                        type: "bar",
                        data: {
                            labels: ["Préstamos Activos", "En Biblioteca"],
                            datasets: [{
                                label: "Libros",
                                data: [data.prestamos, (data.libros - data.prestamos)],
                                backgroundColor: ["#FF9F43", "#6AD2FF"],
                                borderRadius: 8,
                                barThickness: 50
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { 
                                    beginAtZero: true, 
                                    grid: { color: gridColor, borderDash: [5, 5] },
                                    ticks: { color: textColor }
                                },
                                x: { grid: { display: false }, ticks: { color: textColor } }
                            }
                        }
                    });
                }
                
                return () => {
                    if (chart1) chart1.destroy();
                    if (chart2) chart2.destroy();
                }
            }, [data, isDarkMode]);

            return (
                <div className="dashboard-wrapper">
                    
                    <div className="stats-grid">
                        <div className="stat-card">
                            <div className="icon-box icon-books">
                                <i className='bx bx-book'></i>
                            </div>
                            <div className="stat-info">
                                <span>Total Libros</span>
                                <h3>{data.libros}</h3>
                            </div>
                        </div>

                        {/* Cambié el ícono y texto para el usuario */}
                        <div className="stat-card">
                            <div className="icon-box icon-users">
                                <i className='bx bx-user-circle'></i>
                            </div>
                            <div className="stat-info">
                                <span>Mi Cuenta</span>
                                <h3>Activa</h3>
                            </div>
                        </div>

                        <div className="stat-card">
                            <div className="icon-box icon-loans">
                                <i className='bx bx-bookmark'></i>
                            </div>
                            <div className="stat-info">
                                <span>Mis Préstamos</span>
                                <h3>{data.prestamos}</h3> 
                                {/* NOTA: Aquí idealmente deberías mostrar SÓLO los préstamos de ESTE usuario */}
                            </div>
                        </div>
                    </div>

                    <div className="charts-grid">
                        <div className="chart-card">
                            <div className="chart-header">
                                <h3>Resumen General</h3>
                                <span className="chart-badge">Biblioteca</span>
                            </div>
                            <div className="chart-body">
                                <canvas id="chartActividad"></canvas>
                            </div>
                        </div>

                        <div className="chart-card">
                            <div className="chart-header">
                                <h3>Disponibilidad</h3>
                            </div>
                            <div className="chart-body">
                                <canvas id="chartInventario"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            );
        }

        ReactDOM.createRoot(document.getElementById('root')).render(<Dashboard data={dashboardData} />);
    </script>
</body>
</html>