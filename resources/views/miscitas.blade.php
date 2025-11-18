<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Citas - Clínica Valle Salud</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body { font-family: 'Roboto', sans-serif; margin:0; padding:0; background:#f2f3f4; }

        /* BARRA DE USUARIO */
        .user-bar {
            background: #e3f2fd;
            padding: 10px 20px;
            text-align: right;
            border-bottom: 2px solid #bbdefb;
            font-size: 14px;
        }
        .user-bar form {
            display: inline;
            margin-left: 10px;
        }
        .user-bar button {
            background: none;
            border: none;
            color: #1976d2;
            cursor: pointer;
            text-decoration: underline;
            font-size: 14px;
        }
        .user-bar button:hover {
            color: #0d47a1;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #2980B9, #6DD5FA);
            color:white;
            padding:40px 0 60px 0;
            text-align:center;
            position:relative;
            overflow:hidden;
        }
        .logo-container {
            text-align:center;
            margin-bottom:15px;
            animation: fadeInZoom 1s ease-out;
        }
        .logo {
            height:80px;
            width:auto;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
        }
        .header h1 {
            font-size:36px;
            font-weight:700;
            letter-spacing:1px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-out;
        }
        .header p {
            margin-top:10px;
            font-size:18px;
            color:#e0f7ff;
            animation: fadeIn 1.5s ease-out;
        }

        /* ANIMACIONES */
        @keyframes fadeIn {
            from { opacity:0; transform:translateY(20px); }
            to { opacity:1; transform:translateY(0); }
        }
        @keyframes fadeInZoom {
            from { opacity:0; transform: translateY(20px) scale(0.95); }
            to { opacity:1; transform: translateY(0) scale(1); }
        }

        /* MAIN */
        .main { padding:50px 10%; max-width:1000px; margin:0 auto; }

        .container {
            background:white;
            padding:40px 30px;
            border-radius:15px;
            box-shadow:0 10px 20px rgba(0,0,0,0.1);
            position:relative;
            animation: fadeIn 1s ease-out;
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }
        .container:hover {
            transform: translateY(-5px);
            box-shadow:0 15px 25px rgba(0,0,0,0.2);
        }
        .container::before {
            content:"📋";
            font-size:50px;
            position:absolute;
            top:-25px;
            left:50%;
            transform:translateX(-50%);
        }
        .container h2 { text-align:center; color:#1B4F72; margin-bottom:30px; }

        /* FILTROS */
        .filtros {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .filtro-group {
            flex: 1;
            min-width: 200px;
        }
        .filtro-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #1B4F72;
        }
        .filtro-group select, .filtro-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            transition: 0.3s;
        }
        .filtro-group select:focus, .filtro-group input:focus {
            outline: none;
            border-color: #2980B9;
            box-shadow: 0 0 8px rgba(41,128,185,0.2);
        }

        /* LISTA DE CITAS */
        .citas-lista {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .cita-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            border-left: 5px solid #2980B9;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .cita-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .cita-card.pasada {
            border-left-color: #95a5a6;
            opacity: 0.8;
        }
        .cita-card.proxima {
            border-left-color: #27AE60;
            background: #e8f5e8;
        }
        .cita-card.hoy {
            border-left-color: #E74C3C;
            background: #fdeaea;
        }

        .cita-info {
            flex: 1;
            min-width: 300px;
        }
        .cita-info h3 {
            margin: 0 0 10px 0;
            color: #1B4F72;
            font-size: 18px;
        }
        .cita-detalles {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
        }
        .cita-detalle {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cita-detalle i {
            color: #2980B9;
            font-size: 16px;
        }

        .cita-acciones {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
        }
        .btn-reagendar {
            background: #F39C12;
            color: white;
        }
        .btn-reagendar:hover {
            background: #E67E22;
        }
        .btn-cancelar {
            background: #E74C3C;
            color: white;
        }
        .btn-cancelar:hover {
            background: #C0392B;
        }
        .btn-pagar {
            background: #27AE60;
            color: white;
        }
        .btn-pagar:hover {
            background: #219653;
        }

        .estado-cita {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }
        .estado-pendiente {
            background: #FFF3CD;
            color: #856404;
        }
        .estado-confirmada {
            background: #D1ECF1;
            color: #0C5460;
        }
        .estado-completada {
            background: #D4EDDA;
            color: #155724;
        }
        .estado-cancelada {
            background: #F8D7DA;
            color: #721C24;
        }

        /* SIN CITAS */
        .sin-citas {
            text-align: center;
            padding: 40px 20px;
            color: #7F8C8D;
        }
        .sin-citas i {
            font-size: 50px;
            margin-bottom: 20px;
            display: block;
        }
        .sin-citas h3 {
            margin-bottom: 10px;
            color: #34495E;
        }

        /* BOTONES PRINCIPALES */
        .btn-volver {
            background: #2980B9;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-volver:hover {
            background: #1B4F72;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        /* FOOTER */
        .footer {
            background:#2E86C1;
            color:white;
            padding:40px 0 20px 0;
            margin-top:50px;
        }
        .footer-content {
            width:90%;
            max-width:1200px;
            margin:0 auto;
            display:flex;
            justify-content:space-between;
            flex-wrap:wrap;
            gap:20px;
        }

        .logo-circle {
            width:80px;
            height:80px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid #fff;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
        }

        .footer-section h3, .footer-section h4 { margin-bottom:10px; }
        .footer-bottom { text-align:center; margin-top:20px; font-size:14px; }

        @media(max-width:768px){
            .cita-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .cita-acciones {
                width: 100%;
                justify-content: flex-end;
            }
            .filtros {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<!-- BARRA DE USUARIO -->
@if(session('user_id'))
    <div class="user-bar">
        Bienvenido, <strong>{{ session('user_name') }}</strong> |
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Cerrar Sesión</button>
        </form>
    </div>
@endif

<!-- HEADER -->
<header class="header">
    <div class="header-content" style="display:flex; align-items:center; justify-content:center; gap:20px;">
        <h1 style="font-size:36px; font-weight:700; text-shadow:2px 2px 5px rgba(0,0,0,0.2); animation: fadeIn 1s ease-out;">
            Mis Citas - Clínica Valle Salud
        </h1>
        <div class="logo-container" style="animation: fadeInZoom 1s ease-out;">
            <img src="{{ asset('images/logo.png') }}" alt="Clínica Logo" class="logo-circle">
        </div>
    </div>
    <p style="margin-top:10px; font-size:18px; color:#e0f7ff; text-align:center; animation: fadeIn 1.5s ease-out;">
        Gestiona y revisa todas tus citas médicas programadas
    </p>
</header>

<!-- MAIN -->
<main class="main">
    <div class="container">
        <h2>Mis Citas Programadas</h2>

        <!-- Filtros -->
        <div class="filtros">
            <div class="filtro-group">
                <label for="filtroEstado">Filtrar por estado:</label>
                <select id="filtroEstado">
                    <option value="todas">Todas las citas</option>
                    <option value="ACTIVA">Activas</option>
                    <option value="EDITADA">Editadas</option>
                    <option value="CANCELADA">Canceladas</option>
                </select>
            </div>
            <div class="filtro-group">
                <label for="filtroFecha">Filtrar por fecha (mes):</label>
                <input type="month" id="filtroFecha">
            </div>
            <div class="filtro-group">
                <label for="filtroEspecialidad">Filtrar por especialidad:</label>
                <select id="filtroEspecialidad">
                    <option value="todas">Todas las especialidades</option>
                    {{-- aquí podrías generar dinámicamente opciones si quisieras --}}
                    <option value="Cardiología">Cardiología</option>
                    <option value="Pediatría">Pediatría</option>
                    <option value="Dermatología">Dermatología</option>
                    <option value="Odontología">Odontología</option>
                </select>
            </div>
        </div>

        <!-- Lista de Citas -->
        <div class="citas-lista" id="citasLista">
            @forelse($citas as $cita)
                @php
                    $esCancelada = $cita->estado === 'CANCELADA';
                    $esEditada   = $cita->estado === 'EDITADA';
                    $esActiva    = $cita->estado === 'ACTIVA';

                    $medico       = $cita->especialidadMedico->medico ?? null;
                    $persona      = $medico->persona ?? null;
                    $consultorio  = $medico->consultorio->descripcion ?? 'Sin consultorio';
                    $especialidad = $cita->especialidadMedico->especialidad->descripcion ?? 'Especialidad';

                    // Clase de estado para el badge
                    $estadoClass = match($cita->estado) {
                        'CANCELADA' => 'estado-cancelada',
                        'EDITADA'   => 'estado-confirmada',
                        'ACTIVA'    => 'estado-pendiente',
                        default     => 'estado-pendiente'
                    };

                    // Clase de la tarjeta (simple: canceladas como pasadas)
                    $cardClass = $esCancelada ? 'pasada' : '';
                @endphp

                <div class="cita-card {{ $cardClass }}"
                     data-estado="{{ $cita->estado }}"
                     data-fecha="{{ $cita->fecha_cita }}"
                     data-especialidad="{{ $especialidad }}">
                    <div class="cita-info">
                        <h3>
                            {{ $especialidad }}
                            <span class="estado-cita {{ $estadoClass }}">
                                {{ $cita->estado }}
                            </span>
                        </h3>
                        <div class="cita-detalles">
                            <div class="cita-detalle">
                                <i>👨‍⚕️</i>
                                <span><strong>
                                    {{ $persona->nombre ?? '' }}
                                        {{ $persona->apellido_paterno ?? '' }}
                                        {{ $persona->apellido_materno ?? '' }}
                                </strong></span>
                            </div>
                            <div class="cita-detalle">
                                <i>📅</i> <span>{{ $cita->fecha_cita }}</span>
                            </div>
                            <div class="cita-detalle">
                                <i>🕒</i> <span>{{ $cita->hora_cita }}</span>
                            </div>
                            <div class="cita-detalle">
                                <i>📍</i> <span>{{ $consultorio }}</span>
                            </div>
                        </div>
                        <div class="cita-acciones">
                            @if($esCancelada)
                                <button class="btn btn-cancelar" disabled>Cancelada</button>
                            @else
                                <button class="btn btn-reagendar" onclick="editarCita({{ $cita->id_cita }})">Reagendar</button>
                                <button class="btn btn-cancelar" onclick="cancelarCita({{ $cita->id_cita }})">Cancelar</button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                {{-- Si no hay citas, no se renderizan cards --}}
            @endforelse
        </div>

        <!-- Mensaje cuando no hay citas -->
        <div class="sin-citas" id="sinCitas" style="{{ $citas->isEmpty() ? '' : 'display:none;' }}">
            <i>📅</i>
            <h3>No tienes citas programadas</h3>
            <p>Parece que aún no has agendado ninguna cita médica.</p>
            <a href="{{ route('inicio') }}" class="btn-volver" style="margin-top: 20px;">
                <i>➕</i> Agendar mi primera cita
            </a>
        </div>
    </div>

    <!-- Botón para volver -->
    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('inicio') }}" class="btn-volver">
            <i>⬅️</i> Volver a Agendar Cita
        </a>
    </div>
</main>

<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h3>Clínica Valle Salud</h3>
            <p>Brindando atención médica de calidad desde 2010</p>
        </div>
        <div class="footer-section">
            <h4>Contacto</h4>
            <p>📞 (123) 456-7890</p>
            <p>📧 info@clinicavallesalud.com</p>
            <p>📍 Av. Principal #123, Valle de Bravo</p>
        </div>
        <div class="footer-section">
            <h4>Horarios</h4>
            <p>Lunes-Viernes: 8:00 AM - 7:00 PM</p>
            <p>Sábados: 8:00 AM - 1:00 PM</p>
            <p>Emergencias: 24/7</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2024 Clínica Valle Salud. Todos los derechos reservados.</p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filtroEstado = document.getElementById('filtroEstado');
        const filtroFecha = document.getElementById('filtroFecha');
        const filtroEspecialidad = document.getElementById('filtroEspecialidad');
        const citasLista = document.getElementById('citasLista');
        const sinCitas = document.getElementById('sinCitas');

        // Establecer el mes actual como valor predeterminado en el filtro de fecha
        const today = new Date();
        filtroFecha.value = today.toISOString().slice(0, 7);

        // Función para filtrar citas (simple, en el navegador)
        function filtrarCitas() {
            const estado = filtroEstado.value;
            const fecha = filtroFecha.value; // YYYY-MM
            const especialidad = filtroEspecialidad.value;

            const cards = citasLista.querySelectorAll('.cita-card');
            let visibles = 0;

            cards.forEach(card => {
                const cardEstado = card.getAttribute('data-estado');
                const cardFecha = card.getAttribute('data-fecha'); // YYYY-MM-DD
                const cardEsp   = card.getAttribute('data-especialidad');

                let mostrar = true;

                if (estado !== 'todas' && cardEstado !== estado) {
                    mostrar = false;
                }

                if (fecha && cardFecha && fecha.length === 7) {
                    // comparar año-mes
                    if (cardFecha.slice(0, 7) !== fecha) {
                        mostrar = false;
                    }
                }

                if (especialidad !== 'todas' && cardEsp !== especialidad) {
                    mostrar = false;
                }

                card.style.display = mostrar ? 'flex' : 'none';
                if (mostrar) visibles++;
            });

            // Mostrar u ocultar mensaje de "sin citas"
            if (visibles === 0) {
                sinCitas.style.display = 'block';
            } else {
                sinCitas.style.display = 'none';
            }
        }

        // Event listeners para los filtros
        filtroEstado.addEventListener('change', filtrarCitas);
        filtroFecha.addEventListener('change', filtrarCitas);
        filtroEspecialidad.addEventListener('change', filtrarCitas);

        // Inicializar filtros
        filtrarCitas();
    });

    function cancelarCita(id) {
        if (!confirm('¿Estás seguro de que deseas cancelar esta cita?')) return;

        fetch('{{ route('cita.cancelar') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                id_cita: id,
                motivo: 'Cancelada por el usuario desde la web'
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Cita cancelada correctamente');
                    location.reload();
                } else {
                    alert('Error al cancelar la cita');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error en la petición');
            });
    }

    function editarCita(id) {
        const nuevaFecha = prompt('Nueva fecha (YYYY-MM-DD):');
        if (!nuevaFecha) return;

        const nuevaHora = prompt('Nueva hora (HH:MM:SS):');
        if (!nuevaHora) return;

        fetch('{{ route('cita.editar') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                id_cita: id,
                nueva_fecha: nuevaFecha,
                nueva_hora: nuevaHora,
                motivo: 'Reagendada por el usuario desde la web'
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Cita reagendada correctamente');
                    location.reload();
                } else {
                    alert('Error al reagendar la cita');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error en la petición');
            });
    }
</script>
</body>
</html>
