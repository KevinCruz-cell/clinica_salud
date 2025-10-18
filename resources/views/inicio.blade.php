<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita - Clínica Valle Salud</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; margin:0; padding:0; background:#f2f3f4; }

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
        .main { padding:50px 10%; max-width:900px; margin:0 auto; }
        .form-container {
            background:white;
            padding:40px 30px;
            border-radius:15px;
            box-shadow:0 10px 20px rgba(0,0,0,0.1);
            position:relative;
            animation: fadeIn 1s ease-out;
            transition: all 0.3s ease;
        }
        .form-container:hover {
            transform: translateY(-5px);
            box-shadow:0 15px 25px rgba(0,0,0,0.2);
        }
        .form-container::before {
            content:"🩺";
            font-size:50px;
            position:absolute;
            top:-25px;
            left:50%;
            transform:translateX(-50%);
        }
        .form-container h2 { text-align:center; color:#1B4F72; margin-bottom:30px; }

        .form-group { margin-bottom:20px; animation: fadeIn 1.2s ease-out; }
        .form-group label { display:block; margin-bottom:5px; font-weight:500; }
        .form-group input, .form-group select {
            width:100%;
            padding:12px 15px;
            border-radius:8px;
            border:1px solid #ccc;
            font-size:16px;
            transition:0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            outline:none;
            border-color:#2980B9;
            box-shadow:0 0 8px rgba(41,128,185,0.2);
        }

        .btn-submit {
            background:#2980B9;
            color:white;
            padding:15px 20px;
            border:none;
            border-radius:10px;
            font-size:18px;
            cursor:pointer;
            width:100%;
            transition:0.3s;
            font-weight:500;
        }
        .btn-submit:hover {
            background:#1B4F72;
            transform: translateY(-3px) scale(1.02);
            box-shadow:0 8px 20px rgba(0,0,0,0.2);
        }

        /* SECCION EXTRA */
        .info-section {
            display:flex;
            gap:20px;
            flex-wrap:wrap;
            margin-bottom:40px;
            justify-content:center;
        }
        .info-card {
            background:#2980B9;
            color:white;
            padding:20px;
            border-radius:10px;
            flex:1;
            min-width:200px;
            text-align:center;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            transition:0.3s;
            animation: fadeIn 1s ease-out;
        }
        .info-card:nth-child(1) { animation-delay: 0.2s; }
        .info-card:nth-child(2) { animation-delay: 0.4s; }
        .info-card:nth-child(3) { animation-delay: 0.6s; }
        .info-card:hover {
            transform:translateY(-5px);
            box-shadow:0 8px 20px rgba(0,0,0,0.2);
        }
        .info-card h4 { margin-bottom:10px; }
        .info-card p { font-size:14px; }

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
            width:80px;          /* Tamaño del círculo */
            height:80px;
            border-radius:50%;   /* Esto hace que sea un círculo */
            object-fit:cover;    /* Mantiene la proporción de la imagen */
            border:3px solid #fff;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
        }

        .footer-section h3, .footer-section h4 { margin-bottom:10px; }
        .footer-bottom { text-align:center; margin-top:20px; font-size:14px; }

        /* RESPONSIVE */
        @media(max-width:768px){
            .info-section { flex-direction:column; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-content" style="display:flex; align-items:center; justify-content:center; gap:20px;">
        <h1 style="font-size:36px; font-weight:700; text-shadow:2px 2px 5px rgba(0,0,0,0.2); animation: fadeIn 1s ease-out;">
            Agendar Cita - Clínica Valle Salud
        </h1>
        <div class="logo-container" style="animation: fadeInZoom 1s ease-out;">
            <img src="{{ asset('images/logo.png') }}" alt="Clínica Logo" class="logo-circle">
        </div>
    </div>
    <p style="margin-top:10px; font-size:18px; color:#e0f7ff; text-align:center; animation: fadeIn 1.5s ease-out;">
        Rellena el formulario y selecciona tu especialidad, médico y horario
    </p>
</header>

<!-- MAIN -->
<main class="main">
    <!-- SECCION EXTRA: INFO RÁPIDA -->
    <div class="info-section">
        <div class="info-card">
            <h4>✅ Fácil y rápido</h4>
            <p>Agenda tu cita en menos de 2 minutos.</p>
        </div>
        <div class="info-card">
            <h4>🩺 Médicos expertos</h4>
            <p>Selecciona especialistas altamente calificados.</p>
        </div>
        <div class="info-card">
            <h4>📅 Control total</h4>
            <p>Elige fecha y horario que más te convenga.</p>
        </div>
    </div>

    <!-- FORMULARIO -->
    <div class="form-container">
        <h2>Formulario de Cita</h2>
        <form id="citaForm">
            <div class="form-group">
                <label for="nombre">Nombre Completo del Paciente:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre completo" required>
            </div>

            <div class="form-group">
                <label for="fecha">Fecha de la Cita:</label>
                <input type="date" id="fecha" name="fecha" required>
            </div>

            <div class="form-group">
                <label for="especialidad">Especialidad:</label>
                <select id="especialidad" name="especialidad" required>
                    <option value="" disabled selected>Selecciona una especialidad</option>
                    <option value="cardiologia">Cardiología</option>
                    <option value="pediatria">Pediatría</option>
                    <option value="dermatologia">Dermatología</option>
                    <option value="odontologia">Odontología</option>
                </select>
            </div>

            <div class="form-group">
                <label for="medico">Médico:</label>
                <select id="medico" name="medico" required>
                    <option value="" disabled selected>Selecciona un médico</option>
                </select>
            </div>

            <div class="form-group">
                <label for="horario">Horario:</label>
                <select id="horario" name="horario" required>
                    <option value="" disabled selected>Selecciona un horario</option>
                    <option value="09:00">09:00 AM</option>
                    <option value="10:00">10:00 AM</option>
                    <option value="11:00">11:00 AM</option>
                    <option value="13:00">01:00 PM</option>
                    <option value="14:00">02:00 PM</option>
                    <option value="15:00">03:00 PM</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Agendar Cita</button>
        </form>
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
        <p>&copy; 2024 Clínica Valle Salud. Todos los derechos reservados.</p>
    </div>
</footer>

<script>
    // Mapeo de especialidades a médicos
    const medicosPorEspecialidad = {
        cardiologia: ["Dr. Juan Pérez", "Dra. Ana Gómez"],
        pediatria: ["Dra. Carla Ruiz", "Dr. Miguel Torres"],
        dermatologia: ["Dr. Luis Fernández", "Dra. María López"],
        odontologia: ["Dra. Paula Sánchez", "Dr. Alberto Díaz"]
    };

    const especialidadSelect = document.getElementById('especialidad');
    const medicoSelect = document.getElementById('medico');

    especialidadSelect.addEventListener('change', function() {
        const seleccion = this.value;
        medicoSelect.innerHTML = '<option value="" disabled selected>Selecciona un médico</option>';
        if (medicosPorEspecialidad[seleccion]) {
            medicosPorEspecialidad[seleccion].forEach(medico => {
                const option = document.createElement('option');
                option.value = medico;
                option.textContent = medico;
                medicoSelect.appendChild(option);
            });
        }
    });
</script>

</body>
</html>
