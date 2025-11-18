<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita - Clínica Valle Salud</title>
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
            margin-bottom: 15px;
        }
        .btn-submit:hover {
            background:#1B4F72;
            transform: translateY(-3px) scale(1.02);
            box-shadow:0 8px 20px rgba(0,0,0,0.2);
        }

        .btn-mis-citas {
            background:#9B59B6;
            color:white;
            padding:15px 20px;
            border:none;
            border-radius:10px;
            font-size:18px;
            cursor:pointer;
            width:100%;
            transition:0.3s;
            font-weight:500;
            margin-bottom: 15px;
        }
        .btn-mis-citas:hover {
            background:#8E44AD;
            transform: translateY(-3px) scale(1.02);
            box-shadow:0 8px 20px rgba(0,0,0,0.2);
        }

        .btn-pagar {
            background:#27AE60;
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
        .btn-pagar:hover {
            background:#219653;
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
            .info-section { flex-direction:column; }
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
    <div class="info-section">
        <div class="info-card"><h4>✅ Fácil y rápido</h4><p>Agenda tu cita en menos de 2 minutos.</p></div>
        <div class="info-card"><h4>🩺 Médicos expertos</h4><p>Selecciona especialistas altamente calificados.</p></div>
        <div class="info-card"><h4>📅 Control total</h4><p>Elige fecha y horario que más te convenga.</p></div>
    </div>

    <div class="form-container">
        <h2>Formulario de Cita</h2>
        <form id="citaForm" action="{{ route('guardar-cita') }}" method="POST">
            @csrf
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
                    <!-- Las especialidades se cargarán dinámicamente -->
                </select>
            </div>

            <div class="form-group">
                <label for="medico">Médico:</label>
                <select id="medico" name="medico" required>
                    <option value="" disabled selected>Selecciona un médico</option>
                    <!-- Los médicos se cargarán dinámicamente -->
                </select>
            </div>

            <!-- NUEVO CAMPO CONSULTORIO -->
            <div class="form-group">
                <label for="consultorio">Consultorio asignado:</label>
                <input type="text" id="consultorio" name="consultorio" readonly placeholder="Se asignará automáticamente">
            </div>

            <div class="form-group">
                <label for="horario">Horario:</label>
                <select id="horario" name="horario" required>
                    <option value="" disabled selected>Selecciona un horario</option>
                    <!-- Los horarios se cargarán dinámicamente -->
                </select>
            </div>

            <button type="submit" class="btn-submit">Agendar Cita</button>
            <button type="button" class="btn-mis-citas" id="btnMisCitas">Mis Citas</button>
            <button type="button" class="btn-pagar" id="btnPagar">Pagar</button>
        </form>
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
    // Elementos del DOM
    const especialidadSelect = document.getElementById('especialidad');
    const medicoSelect = document.getElementById('medico');
    const consultorioInput = document.getElementById('consultorio');
    const horarioSelect = document.getElementById('horario');
    const fechaInput = document.getElementById('fecha');

    // Cargar especialidades al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        cargarEspecialidades();

        // Establecer fecha mínima como hoy
        const today = new Date().toISOString().split('T')[0];
        fechaInput.min = today;
    });

    // Cargar especialidades desde la base de datos
    async function cargarEspecialidades() {
        try {
            const response = await fetch('/api/especialidades');
            const especialidades = await response.json();

            especialidadSelect.innerHTML = '<option value="" disabled selected>Selecciona una especialidad</option>';

            especialidades.forEach(especialidad => {
                const option = document.createElement('option');
                option.value = especialidad.id_especialidad;
                option.textContent = especialidad.descripcion;
                especialidadSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error al cargar especialidades:', error);
            // Fallback en caso de error
            especialidadSelect.innerHTML = `
            <option value="" disabled selected>Selecciona una especialidad</option>
            <option value="1">Cardiología</option>
            <option value="2">Pediatría</option>
            <option value="3">Dermatología</option>
            <option value="4">Odontología</option>
        `;
        }
    }

    // Cargar médicos según especialidad seleccionada
    especialidadSelect.addEventListener('change', async function() {
        const especialidadId = this.value;

        if (!especialidadId) return;

        try {
            const response = await fetch(`/api/medicos/${especialidadId}`);
            const medicos = await response.json();

            medicoSelect.innerHTML = '<option value="" disabled selected>Selecciona un médico</option>';
            consultorioInput.value = "";
            horarioSelect.innerHTML = '<option value="" disabled selected>Selecciona un horario</option>';

            if (medicos.length === 0) {
                const option = document.createElement('option');
                option.value = "";
                option.textContent = "No hay médicos disponibles para esta especialidad";
                option.disabled = true;
                medicoSelect.appendChild(option);
                return;
            }

            medicos.forEach(medico => {
                const option = document.createElement('option');
                option.value = medico.id_medico;
                option.textContent = medico.nombre;
                option.setAttribute('data-consultorio', medico.consultorio);
                medicoSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error al cargar médicos:', error);
        }
    });

    // Asignar consultorio automáticamente y cargar horarios
    medicoSelect.addEventListener('change', async function() {
        const selectedOption = this.options[this.selectedIndex];
        const consultorio = selectedOption.getAttribute('data-consultorio');
        const medicoId = this.value;
        const fecha = fechaInput.value;

        consultorioInput.value = consultorio || "Sin asignar";

        // Cargar horarios disponibles si ya se seleccionó fecha
        if (fecha && medicoId) {
            await cargarHorariosDisponibles(medicoId, fecha);
        }
    });

    // Cargar horarios cuando se seleccione fecha
    fechaInput.addEventListener('change', async function() {
        const medicoId = medicoSelect.value;
        const fecha = this.value;

        if (medicoId && fecha) {
            await cargarHorariosDisponibles(medicoId, fecha);
        }
    });

    // Cargar horarios disponibles
    async function cargarHorariosDisponibles(medicoId, fecha) {
        try {
            const response = await fetch(`/api/horarios-disponibles/${medicoId}/${fecha}`);
            const horarios = await response.json();

            horarioSelect.innerHTML = '<option value="" disabled selected>Selecciona un horario</option>';

            if (horarios.length === 0) {
                const option = document.createElement('option');
                option.value = "";
                option.textContent = "No hay horarios disponibles para esta fecha";
                option.disabled = true;
                horarioSelect.appendChild(option);
                return;
            }

            horarios.forEach(horario => {
                const option = document.createElement('option');
                option.value = horario;
                option.textContent = horario;
                horarioSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error al cargar horarios:', error);
            // Fallback con horarios básicos
            horarioSelect.innerHTML = `
            <option value="" disabled selected>Selecciona un horario</option>
            <option value="09:00">09:00 AM</option>
            <option value="10:00">10:00 AM</option>
            <option value="11:00">11:00 AM</option>
            <option value="13:00">01:00 PM</option>
            <option value="14:00">02:00 PM</option>
            <option value="15:00">03:00 PM</option>
        `;
        }
    }

    // Manejar envío del formulario
    document.getElementById('citaForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        // Validar que todos los campos estén completos
        const nombre = document.getElementById('nombre').value;
        const fecha = document.getElementById('fecha').value;
        const especialidad = document.getElementById('especialidad').value;
        const medico = document.getElementById('medico').value;
        const horario = document.getElementById('horario').value;

        if (!nombre || !fecha || !especialidad || !medico || !horario) {
            alert('Por favor, completa todos los campos del formulario antes de agendar la cita.');
            return;
        }

        try {
            const formData = new FormData(this);

            const response = await fetch('/agendar-cita', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    alert('Cita agendada correctamente. Ahora puedes proceder al pago.');
                    // Redirigir al pago
                    window.location.href = '/pago';
                } else {
                    alert('Error: ' + (result.message || 'No se pudo agendar la cita'));
                }
            } else {
                alert('Error al agendar la cita. Por favor, intenta nuevamente.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al agendar la cita.');
        }
    });

    // Redirigir a la vista de pagos
    document.getElementById('btnPagar').addEventListener('click', function() {
        // Simplemente enviar el formulario, la redirección se manejará en el submit
        document.getElementById('citaForm').dispatchEvent(new Event('submit'));
    });

    // Redirigir a la vista de Mis Citas
    document.getElementById('btnMisCitas').addEventListener('click', function() {
        // Verificar si el usuario está autenticado
        const userBar = document.querySelector('.user-bar');
        if (!userBar) {
            alert('Debes iniciar sesión para ver tus citas.');
            return;
        }

        // Redirigir a la vista de Mis Citas
        window.location.href = '/miscitas';
    });
</script>

</body>
</html>
