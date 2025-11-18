<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Detección de Fugas de Gas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --success-color: #2ecc71;
            --light-color: #ecf0f1;
            --dark-color: #34495e;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .sidebar {
            background-color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            min-height: calc(100vh - 56px);
        }

        .sidebar .nav-link {
            color: var(--dark-color);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--secondary-color);
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .status-card {
            text-align: center;
            padding: 20px;
        }

        .status-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .status-card.safe {
            border-left: 5px solid var(--success-color);
        }

        .status-card.warning {
            border-left: 5px solid var(--warning-color);
        }

        .status-card.danger {
            border-left: 5px solid var(--danger-color);
        }

        .gas-level-indicator {
            height: 20px;
            background: linear-gradient(to right, var(--success-color), var(--warning-color), var(--danger-color));
            border-radius: 10px;
            margin: 15px 0;
            position: relative;
        }

        .gas-level-marker {
            position: absolute;
            top: -5px;
            width: 30px;
            height: 30px;
            background-color: white;
            border: 3px solid var(--primary-color);
            border-radius: 50%;
            transform: translateX(-50%);
        }

        .alert-history {
            max-height: 300px;
            overflow-y: auto;
        }

        .alert-item {
            padding: 10px 15px;
            border-left: 4px solid;
            margin-bottom: 10px;
            background-color: #f8f9fa;
            border-radius: 0 5px 5px 0;
        }

        .alert-item.warning {
            border-left-color: var(--warning-color);
        }

        .alert-item.danger {
            border-left-color: var(--danger-color);
        }

        .alert-item.info {
            border-left-color: var(--secondary-color);
        }

        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }

        .dashboard-header {
            background: linear-gradient(135deg, var(--secondary-color), #1abc9c);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fas fa-fire-extinguisher me-2"></i>
            Sistema para fugas de Gas
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i> Usuario
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Configuración</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="d-flex flex-column flex-shrink-0 p-3">
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fas fa-chart-line"></i>
                            Estadísticas
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fas fa-bell"></i>
                            Alertas
                            <span class="notification-badge">3</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fas fa-cog"></i>
                            Configuración
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fas fa-phone"></i>
                            Contacto
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-4 py-4">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-5 fw-bold">Sistema de Detección de Fugas de Gas</h1>
                        <p class="lead">Monitoreo de niveles de gas en su hogar</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="bg-white text-dark p-3 rounded d-inline-block">
                            <h5 class="mb-0" id="current-time">Cargando...</h5>
                            <small id="current-date"></small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card status-card safe">
                        <div class="card-body">
                            <i class="fas fa-check-circle text-success"></i>
                            <h5 class="card-title">Estado del Sistema</h5>
                            <h3 class="card-text">Operativo</h3>
                            <p class="card-text">Todo funciona correctamente</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card status-card safe">
                        <div class="card-body">
                            <i class="fas fa-wind text-info"></i>
                            <h5 class="card-title">Nivel de Gas</h5>
                            <h3 class="card-text" id="gas-level">25 PPM</h3>
                            <p class="card-text">Dentro de niveles seguros</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card status-card safe">
                        <div class="card-body">
                            <i class="fas fa-temperature-high text-warning"></i>
                            <h5 class="card-title">Temperatura</h5>
                            <h3 class="card-text" id="temperature">22°C</h3>
                            <p class="card-text">Temperatura ambiente normal</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card status-card safe">
                        <div class="card-body">
                            <i class="fas fa-sms text-primary"></i>
                            <h5 class="card-title">SMS Enviados</h5>
                            <h3 class="card-text">0</h3>
                            <p class="card-text">Hoy</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gas Level Indicator -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="fas fa-chart-bar me-2"></i>Nivel de Gas en Tiempo Real</h5>
                        </div>
                        <div class="card-body">
                            <div class="gas-level-indicator">
                                <div class="gas-level-marker" id="gas-marker" style="left: 25%;"></div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>0 PPM</span>
                                <span>500 PPM</span>
                                <span>1000 PPM</span>
                            </div>
                            <div class="mt-3">
                                <canvas id="gasChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Alert History -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="card-title mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Historial de Alertas</h5>
                        </div>
                        <div class="card-body alert-history">
                            <div class="alert-item warning">
                                <div class="d-flex justify-content-between">
                                    <strong>Advertencia: Nivel de gas elevado</strong>
                                    <small>Hace 2 horas</small>
                                </div>
                                <p class="mb-0">Nivel de gas detectado: 350 PPM</p>
                            </div>
                            <div class="alert-item info">
                                <div class="d-flex justify-content-between">
                                    <strong>Sistema reiniciado</strong>
                                    <small>Hoy, 08:30 AM</small>
                                </div>
                                <p class="mb-0">El sistema se reinició correctamente</p>
                            </div>
                            <div class="alert-item danger">
                                <div class="d-flex justify-content-between">
                                    <strong>ALERTA: Posible fuga de gas</strong>
                                    <small>Ayer, 10:15 PM</small>
                                </div>
                                <p class="mb-0">Nivel crítico detectado: 650 PPM. SMS enviado</p>
                            </div>
                            <div class="alert-item info">
                                <div class="d-flex justify-content-between">
                                    <strong>Prueba del sistema</strong>
                                    <small>Ayer, 06:00 PM</small>
                                </div>
                                <p class="mb-0">Prueba automática completada con éxito</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <button class="btn btn-primary w-100 py-3">
                                        <i class="fas fa-sync-alt fa-2x mb-2"></i><br>
                                        Reiniciar Sistema
                                    </button>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <button class="btn btn-warning w-100 py-3">
                                        <i class="fas fa-bell fa-2x mb-2"></i><br>
                                        Probar Alarma
                                    </button>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <button class="btn btn-info w-100 py-3">
                                        <i class="fas fa-sms fa-2x mb-2"></i><br>
                                        Probar SMS
                                    </button>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <button class="btn btn-danger w-100 py-3">
                                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                                        Emergencia
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Information -->
                    <div class="card mt-4">
                        <div class="card-header bg-dark text-white">
                            <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Información del Sistema</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6">
                                    <p><strong>Sensor:</strong> Q-2 Gas Sensor</p>
                                    <p><strong>Estado:</strong> <span class="text-success">Conectado</span></p>
                                    <p><strong>Última calibración:</strong> 15/06/2023</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Módulo SMS:</strong> Activo</p>
                                    <p><strong>Teléfono:</strong> +34 123 456 789</p>
                                    <p><strong>Último SMS:</strong> Nunca</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Actualizar hora y fecha
    function updateDateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('es-ES');
        const dateString = now.toLocaleDateString('es-ES', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        document.getElementById('current-time').textContent = timeString;
        document.getElementById('current-date').textContent = dateString;
    }

    setInterval(updateDateTime, 1000);
    updateDateTime();

    // Simular datos del sensor de gas
    function simulateGasData() {
        // Generar un valor aleatorio entre 0 y 1000 PPM
        const gasLevel = Math.floor(Math.random() * 1000);
        document.getElementById('gas-level').textContent = gasLevel + ' PPM';

        // Mover el marcador en el indicador
        const markerPosition = (gasLevel / 1000) * 100;
        document.getElementById('gas-marker').style.left = markerPosition + '%';

        // Actualizar el estado de la tarjeta según el nivel de gas
        const statusCard = document.querySelector('.status-card:nth-child(2)');
        statusCard.classList.remove('safe', 'warning', 'danger');

        if (gasLevel < 300) {
            statusCard.classList.add('safe');
            statusCard.querySelector('p').textContent = 'Dentro de niveles seguros';
        } else if (gasLevel < 600) {
            statusCard.classList.add('warning');
            statusCard.querySelector('p').textContent = 'Nivel elevado de gas';
        } else {
            statusCard.classList.add('danger');
            statusCard.querySelector('p').textContent = '¡Nivel peligroso! Posible fuga';
        }

        // Simular temperatura
        const temperature = 20 + Math.floor(Math.random() * 10);
        document.getElementById('temperature').textContent = temperature + '°C';
    }

    // Simular datos cada 5 segundos
    setInterval(simulateGasData, 5000);
    simulateGasData(); // Ejecutar una vez al cargar

    // Gráfico de nivel de gas
    const ctx = document.getElementById('gasChart').getContext('2d');
    const gasChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['10:00', '10:05', '10:10', '10:15', '10:20', '10:25', '10:30'],
            datasets: [{
                label: 'Nivel de Gas (PPM)',
                data: [20, 45, 30, 60, 80, 120, 90],
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 200,
                    title: {
                        display: true,
                        text: 'PPM'
                    }
                }
            }
        }
    });

    // Actualizar gráfico periódicamente
    setInterval(() => {
        const newData = Math.floor(Math.random() * 200);
        gasChart.data.labels.push(new Date().toLocaleTimeString('es-ES', {hour: '2-digit', minute:'2-digit'}));
        gasChart.data.datasets[0].data.push(newData);

        if (gasChart.data.labels.length > 10) {
            gasChart.data.labels.shift();
            gasChart.data.datasets[0].data.shift();
        }

        gasChart.update();
    }, 10000);
</script>
</body>
</html>
