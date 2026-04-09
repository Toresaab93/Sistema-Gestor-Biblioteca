<?php
require '../../Assets/PHP/Admin/Dashboard.php';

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
    <title>Dashboard - BiblioManager</title>
    
    <link rel="stylesheet" href="../../Assets/CSS/adminInicio.css?v=<?php echo time(); ?>">
       <link rel="stylesheet" href="../../Assets/CSS/inicio.css">
    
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
        <div class="text">Panel de Control</div>
        
        <div id="root"></div>
    </section>

    <script>
        const dashboardData = <?php echo json_encode($dashboardData); ?>;
    </script>
    
    <script src="../../Assets/JS/darkmode.js"></script>
    <script src="../../Assets/JS/buscar.js"></script>

    <script type="text/babel">
        const { useEffect } = React;

        function Dashboard({ data }) {

            useEffect(() => {
                Chart.defaults.font.family = "'Poppins', sans-serif";
                Chart.defaults.color = '#A3AED0';

            
                const ctxDoughnut = document.getElementById("chartInventario")?.getContext("2d");
                let chart1;
                if (ctxDoughnut) {
                    chart1 = new Chart(ctxDoughnut, {
                        type: "doughnut",
                        data: {
                            labels: ["Disponibles", "Prestados"],
                            datasets: [{
                                data: [data.disponibles, data.prestados],
                                backgroundColor: ["#4318FF", "#EFF4FB"], 
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '75%', 
                            plugins: {
                                legend: { position: "bottom", labels: { usePointStyle: true, padding: 20 } },
                            }
                        }
                    });
                }

     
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
                                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                                x: { grid: { display: false } }
                            }
                        }
                    });
                }
                
                return () => {
                    if (chart1) chart1.destroy();
                    if (chart2) chart2.destroy();
                }
            }, [data]);

            return (
                <div className="dashboard-wrapper">
                    
                    {}
                    <div className="stats-grid">
                        <div className="stat-card">
                            <div className="icon-box icon-books">
                                <i className='bx bx-book'></i>
                            </div>
                            <div className="stat-info">
                                <span>Libros Totales</span>
                                <h3>{data.libros}</h3>
                            </div>
                        </div>

                        <div className="stat-card">
                            <div className="icon-box icon-users">
                                <i className='bx bx-user'></i>
                            </div>
                            <div className="stat-info">
                                <span>Estudiantes</span>
                                <h3>{data.usuarios}</h3>
                            </div>
                        </div>

                        <div className="stat-card">
                            <div className="icon-box icon-loans">
                                <i className='bx bx-bookmark'></i>
                            </div>
                            <div className="stat-info">
                                <span>Préstamos Activos</span>
                                <h3>{data.prestamos}</h3>
                            </div>
                        </div>
                    </div>

                    {}
                    <div className="charts-grid">
                        <div className="chart-card">
                            <div className="chart-header">
                                <h3>Resumen de Actividad</h3>
                                <span className="chart-badge">Este Mes</span>
                            </div>
                            <div className="chart-body">
                                <canvas id="chartActividad"></canvas>
                            </div>
                        </div>

                        <div className="chart-card">
                            <div className="chart-header">
                                <h3>Inventario</h3>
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