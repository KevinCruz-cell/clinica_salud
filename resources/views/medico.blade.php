<!<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas Asignadas - Médico | Clínica Valle Salud</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Roboto', sans-serif; margin:0; padding:0; background:#f2f3f4; }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #2980B9, #6DD5FA);
            color:white;
            padding:40px 0 60px 0;
            text-align:center;
            position:relative;
        }
        .logo-circle {
            width:80px;
            height:80px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid #fff;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
        }
        .header-content {
            display:flex;
            justify-content:center;
            align-items:center;
            gap:20px;
        }
        .header h1 {
            font-size:36px;
            font-weight:700;
            text-shadow:2px 2px 5px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-out;
        }

        /* ANIMACIÓN */
        @keyframes fadeIn {
            from { opacity:0; transform:translateY(20px); }
            to { opacity:1; transform:translateY(0); }
        }

        /* MAIN */
        .main { padding:50px 10%; max-width:1000px; margin:0 auto; }

        .form-container {
            background:white;
            padding:40px 30px;
            border-radius:15px;
            box-shadow:0 10px 20px rgba(0,0,0,0.1);
            animation: fadeIn 1s ease-out;
        }

        .form-container h2 {
            text-align:center;
            color:#1B4F72;
            margin-bottom:30px;
        }

        /* TABLA */
        table {
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        th, td {
            padding:15px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }
        th {
            background:#2980B9;
            color:white;
            font-weight:600;
        }
        tr:hover { background:#f5faff; }
        td { color:#2C3E50; }

        .no-citas {
            text-align:center;
            color:#555;
            font-size:18px;
            padding:30px;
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
        .footer-section h3, .footer-section h4 { margin-bottom:10px; }
        .footer-bottom { text-align:center; margin-top:20px; font-size:14px; }

        @media(max-width:768px){
            table { font-size:14px; }
            th, td { padding:10px; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-content">
        <h1>Citas Asignadas - Médico</h1>
        <img src="{{ asset('images/logo.png') }}" alt="Clínica Logo" class="logo-circle">
    </div>
    <p style="font-size:18px; color:#e0f7ff; margin-top:10px;">Bienvenido Dr. {{ session('user_name') }}</p>
</header>

<!-- MAIN -->
<main class="main">
    <div class="form-container">
        <h2>Listado de Citas</h2>

        <!-- TABLA DE CITAS -->
        <table>
            <thead>
            <tr>
                <th>Paciente</th>
                <th>Especialidad</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Consultorio</th>
            </tr>
            </thead>
            <tbody>
            @if($citas->count() > 0)
                @foreach($citas as $cita)
                    <tr>
                        <td>
                            {{ $cita->paciente->persona->nombre ?? 'N/A' }}
                            {{ $cita->paciente->persona->apellido_paterno ?? '' }}
                            {{ $cita->paciente->persona->apellido_materno ?? '' }}
                        </td>
                        <td>{{ $cita->especialidadMedico->especialidad->descripcion ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($cita->fecha)->format('d-m-Y') }}</td>
                        <td>
                            @if($cita->horario && $cita->horario->hora && $cita->horario->hora->hora_inicio)
                                {{ \Carbon\Carbon::parse($cita->horario->hora->hora_inicio)->format('h:i A') }}
                            @else
                                Por asignar
                            @endif
                        </td>
                        <td>
                            @if(isset($cita->especialidadMedico->medico->consultorio->descripcion))
                                {{ $cita->especialidadMedico->medico->consultorio->descripcion }}
                            @else
                                Por asignar
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="no-citas">No tienes citas asignadas por el momento.</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</main>

<!-- FOOTER -->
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
        <p>&copy; 2025 Clínica Valle Salud. Todos los derechos reservados.</p>
    </div>
</footer>

</body>
</html>
