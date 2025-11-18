<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Clínica Valle Salud</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        .main { padding:50px 5%; max-width:1400px; margin:0 auto; }

        /* TABS */
        .tabs {
            display: flex;
            margin-bottom: 30px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            background: #2980B9;
            color: white;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
        }
        .tab.active {
            background: #1B4F72;
        }
        .tab:hover:not(.active) {
            background: #3498DB;
        }

        /* CONTENIDO DE TABS */
        .tab-content {
            display: none;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            animation: fadeIn 0.5s ease-out;
        }
        .tab-content.active {
            display: block;
        }

        /* FORMULARIOS */
        .form-container {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .form-container h3 {
            color: #1B4F72;
            margin-bottom: 20px;
        }
        .form-group { margin-bottom:20px; }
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

        /* TABLAS */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background-color: #2980B9;
            color: white;
            font-weight: 500;
        }
        tr:hover {
            background-color: #f5f9ff;
        }

        /* BOTONES */
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-primary {
            background: #2980B9;
            color: white;
        }
        .btn-primary:hover {
            background: #1B4F72;
        }
        .btn-danger {
            background: #E74C3C;
            color: white;
        }
        .btn-danger:hover {
            background: #C0392B;
        }
        .btn-success {
            background: #27AE60;
            color: white;
        }
        .btn-success:hover {
            background: #219653;
        }

        /* SECCIÓN INFORMATIVA */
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
            .tabs { flex-direction: column; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-content" style="display:flex; align-items:center; justify-content:center; gap:20px;">
        <h1 style="font-size:36px; font-weight:700; text-shadow:2px 2px 5px rgba(0,0,0,0.2); animation: fadeIn 1s ease-out;">
            Panel Administrativo - Clínica Valle Salud
        </h1>
        <div class="logo-container" style="animation: fadeInZoom 1s ease-out;">
            <img src="{{ asset('images/logo.png') }}" alt="Clínica Logo" class="logo-circle">
        </div>
    </div>
    <p style="margin-top:10px; font-size:18px; color:#e0f7ff; text-align:center; animation: fadeIn 1.5s ease-out;">
        Gestión completa de horarios, consultorios, pacientes y médicos
    </p>
</header>

<!-- MAIN -->
<main class="main">
    <div class="info-section">
        <div class="info-card"><h4>📊 Gestión completa</h4><p>Administra todos los aspectos de la clínica.</p></div>
        <div class="info-card"><h4>👨‍⚕️ Médicos y consultorios</h4><p>Asigna médicos a consultorios específicos.</p></div>
        <div class="info-card"><h4>📅 Control de horarios</h4><p>Gestiona los horarios disponibles para citas.</p></div>
    </div>

    <!-- TABS -->
    <div class="tabs">
        <div class="tab active" data-tab="horarios">Horarios</div>
        <div class="tab" data-tab="consultorios">Consultorios</div>
        <div class="tab" data-tab="medicos">Médicos</div>
        <div class="tab" data-tab="pacientes">Pacientes</div>
        <div class="tab" data-tab="asignaciones">Asignaciones</div>
    </div>

    <!-- CONTENIDO DE TABS -->

    <!-- TAB HORARIOS -->
    <div class="tab-content active" id="horarios">
        <div class="form-container">
            <h3>Agregar Nuevo Horario</h3>
            <form id="formHorario">
                <div class="form-group">
                    <label for="horaInicio">Hora de Inicio:</label>
                    <input type="time" id="horaInicio" name="horaInicio" required>
                </div>
                <div class="form-group">
                    <label for="horaFin">Hora de Fin:</label>
                    <input type="time" id="horaFin" name="horaFin" required>
                </div>
                <div class="form-group">
                    <label for="diaSemana">Día de la Semana:</label>
                    <select id="diaSemana" name="diaSemana" required>
                        <option value="" disabled selected>Selecciona un día</option>
                        <option value="Lunes">Lunes</option>
                        <option value="Martes">Martes</option>
                        <option value="Miércoles">Miércoles</option>
                        <option value="Jueves">Jueves</option>
                        <option value="Viernes">Viernes</option>
                        <option value="Sábado">Sábado</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Agregar Horario</button>
            </form>
        </div>

        <h3>Horarios Disponibles</h3>
        <div class="table-container">
            <table id="tablaHorarios">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Horario</th>
                    <th>Día</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <!-- Los horarios se cargarán dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB CONSULTORIOS -->
    <div class="tab-content" id="consultorios">
        <div class="form-container">
            <h3>Agregar Nuevo Consultorio</h3>
            <form id="formConsultorio">
                <div class="form-group">
                    <label for="numeroConsultorio">Número de Consultorio:</label>
                    <input type="text" id="numeroConsultorio" name="numeroConsultorio" placeholder="Ej: Consultorio 101" required>
                </div>
                <button type="submit" class="btn btn-primary">Agregar Consultorio</button>
            </form>
        </div>

        <h3>Consultorios Disponibles</h3>
        <div class="table-container">
            <table id="tablaConsultorios">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Número de Consultorio</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <!-- Los consultorios se cargarán dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB MÉDICOS -->
    <div class="tab-content" id="medicos">
        <h3>Médicos Registrados</h3>
        <div class="table-container">
            <table id="tablaMedicos">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Nombre</th>
                    <th>Especialidad</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <!-- Los médicos se cargarán dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB PACIENTES -->
    <div class="tab-content" id="pacientes">
        <h3>Pacientes Registrados</h3>
        <div class="table-container">
            <table id="tablaPacientes">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Nombre</th>
                    <th>Fecha de Nacimiento</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <!-- Los pacientes se cargarán dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB ASIGNACIONES -->
    <div class="tab-content" id="asignaciones">
        <div class="form-container">
            <h3>Asignar Médico a Consultorio</h3>
            <form id="formAsignacion">
                <div class="form-group">
                    <label for="medicoAsignacion">Médico:</label>
                    <select id="medicoAsignacion" name="medicoAsignacion" required>
                        <option value="" disabled selected>Selecciona un médico</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="consultorioAsignacion">Consultorio:</label>
                    <select id="consultorioAsignacion" name="consultorioAsignacion" required>
                        <option value="" disabled selected>Selecciona un consultorio</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Asignar</button>
            </form>
        </div>

        <h3>Asignaciones Actuales</h3>
        <div class="table-container">
            <table id="tablaAsignaciones">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Médico</th>
                    <th>Consultorio</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <!-- Las asignaciones se cargarán dinámicamente -->
                </tbody>
            </table>
        </div>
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
            <p>📧 admin@clinicavallesalud.com</p>
            <p>📍 Av. Principal #123, Valle de Bravo</p>
        </div>
        <div class="footer-section">
            <h4>Horarios Administrativos</h4>
            <p>Lunes-Viernes: 8:00 AM - 6:00 PM</p>
            <p>Sábados: 8:00 AM - 12:00 PM</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2024 Clínica Valle Salud. Panel Administrativo.</p>
    </div>
</footer>

<script>
    // Funcionalidad de pestañas
    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
            // Remover clase active de todas las pestañas y contenidos
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

            // Agregar clase active a la pestaña clickeada
            tab.classList.add('active');

            // Mostrar el contenido correspondiente
            const tabId = tab.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');

            // Cargar datos según la pestaña
            if (tabId === 'horarios') {
                cargarHorarios();
            } else if (tabId === 'consultorios') {
                cargarConsultorios();
            } else if (tabId === 'medicos') {
                cargarMedicos();
            } else if (tabId === 'pacientes') {
                cargarPacientes();
            } else if (tabId === 'asignaciones') {
                cargarMedicosParaAsignacion();
                cargarConsultoriosParaAsignacion();
                cargarAsignaciones();
            }
        });
    });

    // =============================================
    // HORARIOS - INTEGRADO CON LARAVEL
    // =============================================

    // Cargar horarios desde la base de datos
    async function cargarHorarios() {
        try {
            const response = await fetch('/horarios');
            const horarios = await response.json();

            const tbody = document.querySelector('#tablaHorarios tbody');
            tbody.innerHTML = '';

            if (horarios.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center;">No hay horarios registrados</td></tr>';
                return;
            }

            horarios.forEach((horario, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${horario.horario}</td>
                    <td>${horario.dia}</td>
                    <td>
                        <button class="btn btn-danger" onclick="eliminarHorario(${horario.id_asigna})">Eliminar</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        } catch (error) {
            console.error('Error al cargar horarios:', error);
            alert('Error al cargar horarios: ' + error.message);
        }
    }

    // Agregar horario (con Laravel)
    document.getElementById('formHorario').addEventListener('submit', async function(e) {
        e.preventDefault();

        const horaInicio = document.getElementById('horaInicio').value;
        const horaFin = document.getElementById('horaFin').value;
        const diaSemana = document.getElementById('diaSemana').value;

        // Validaciones
        if (!horaInicio || !horaFin) {
            alert('Por favor selecciona hora de inicio y fin');
            return;
        }

        if (horaInicio >= horaFin) {
            alert('La hora de fin debe ser mayor que la hora de inicio');
            return;
        }

        if (!diaSemana) {
            alert('Por favor selecciona un día');
            return;
        }

        try {
            const response = await fetch('/horarios', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    horaInicio: horaInicio,
                    horaFin: horaFin,
                    diaSemana: diaSemana
                })
            });

            const result = await response.json();

            if (result.success) {
                await cargarHorarios();
                this.reset();
                alert('Horario agregado correctamente: ' + result.horario.horario);
            } else {
                alert(result.message || 'Error al agregar horario');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al agregar horario: ' + error.message);
        }
    });

    // Eliminar horario (con Laravel)
    async function eliminarHorario(id) {
        if (confirm('¿Está seguro de que desea eliminar este horario?')) {
            try {
                const response = await fetch(`/horarios/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (result.success) {
                    await cargarHorarios();
                    alert('Horario eliminado correctamente');
                } else {
                    alert('Error al eliminar horario');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar horario');
            }
        }
    }

    // =============================================
    // CONSULTORIOS - INTEGRADO CON LARAVEL
    // =============================================

    // Cargar consultorios desde la base de datos
    async function cargarConsultorios() {
        try {
            const response = await fetch('/consultorios');
            const consultorios = await response.json();

            const tbody = document.querySelector('#tablaConsultorios tbody');
            tbody.innerHTML = '';

            if (consultorios.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" style="text-align: center;">No hay consultorios registrados</td></tr>';
                return;
            }

            consultorios.forEach(consultorio => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${consultorio.id_consultorio}</td>
                    <td>${consultorio.descripcion}</td>
                    <td>
                        <button class="btn btn-danger" onclick="eliminarConsultorio(${consultorio.id_consultorio})">Eliminar</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        } catch (error) {
            console.error('Error al cargar consultorios:', error);
            alert('Error al cargar consultorios');
        }
    }

    // Agregar consultorio (con Laravel)
    document.getElementById('formConsultorio').addEventListener('submit', async function(e) {
        e.preventDefault();

        const descripcion = document.getElementById('numeroConsultorio').value;

        try {
            const response = await fetch('/consultorios', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    descripcion: descripcion
                })
            });

            const result = await response.json();

            if (result.success) {
                await cargarConsultorios();
                this.reset();
                alert('Consultorio agregado correctamente');
            } else {
                alert('Error al agregar consultorio');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al agregar consultorio');
        }
    });

    // Eliminar consultorio (con Laravel)
    async function eliminarConsultorio(id) {
        if (confirm('¿Está seguro de que desea eliminar este consultorio?')) {
            try {
                const response = await fetch(`/consultorios/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (result.success) {
                    await cargarConsultorios();
                    alert('Consultorio eliminado correctamente');
                } else {
                    alert('Error al eliminar consultorio');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar consultorio');
            }
        }
    }

    // =============================================
    // MÉDICOS - INTEGRADO CON LARAVEL
    // =============================================

    // Cargar médicos desde la base de datos
    async function cargarMedicos() {
        try {
            const response = await fetch('/medicos');

            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }

            const medicos = await response.json();

            const tbody = document.querySelector('#tablaMedicos tbody');
            tbody.innerHTML = '';

            if (medicos.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No hay médicos registrados</td></tr>';
                return;
            }

            medicos.forEach((medico, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${medico.nombre}</td>
                    <td>${medico.especialidad || 'Por asignar'}</td>
                    <td>${medico.telefono || 'No registrado'}</td>
                    <td>${medico.email || 'No registrado'}</td>
                    <td>
                        <button class="btn btn-danger" onclick="eliminarMedico(${medico.id_medico})">Eliminar</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        } catch (error) {
            console.error('Error al cargar médicos:', error);
            alert('Error al cargar médicos: ' + error.message);
        }
    }

    // Eliminar médico (con Laravel)
    async function eliminarMedico(id) {
        if (confirm('¿Está seguro de que desea eliminar este médico?')) {
            try {
                const response = await fetch(`/medicos/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Error del servidor');
                }

                if (result.success) {
                    await cargarMedicos();
                    alert('Médico eliminado correctamente');
                } else {
                    alert('Error al eliminar médico: ' + (result.message || ''));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar médico: ' + error.message);
            }
        }
    }

    // =============================================
    // PACIENTES - INTEGRADO CON LARAVEL
    // =============================================

    // Cargar pacientes desde la base de datos
    async function cargarPacientes() {
        try {
            const response = await fetch('/pacientes');

            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }

            const pacientes = await response.json();

            const tbody = document.querySelector('#tablaPacientes tbody');
            tbody.innerHTML = '';

            if (pacientes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No hay pacientes registrados</td></tr>';
                return;
            }

            pacientes.forEach((paciente, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${paciente.nombre}</td>
                    <td>${paciente.fecha_nacimiento || 'No registrada'}</td>
                    <td>${paciente.telefono || 'No registrado'}</td>
                    <td>${paciente.email || 'No registrado'}</td>
                    <td>
                        <button class="btn btn-danger" onclick="eliminarPaciente(${paciente.id_paciente})">Eliminar</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        } catch (error) {
            console.error('Error al cargar pacientes:', error);
            alert('Error al cargar pacientes: ' + error.message);
        }
    }

    // Eliminar paciente (con Laravel)
    async function eliminarPaciente(id) {
        if (confirm('¿Está seguro de que desea eliminar este paciente?')) {
            try {
                const response = await fetch(`/pacientes/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Error del servidor');
                }

                if (result.success) {
                    await cargarPacientes();
                    alert('Paciente eliminado correctamente');
                } else {
                    alert('Error al eliminar paciente: ' + (result.message || ''));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar paciente: ' + error.message);
            }
        }
    }

    // =============================================
    // ASIGNACIONES - INTEGRADO CON LARAVEL
    // =============================================

    // Cargar asignaciones desde la base de datos
    async function cargarAsignaciones() {
        try {
            const response = await fetch('/asignaciones');

            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }

            const asignaciones = await response.json();

            const tbody = document.querySelector('#tablaAsignaciones tbody');
            tbody.innerHTML = '';

            if (asignaciones.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center;">No hay asignaciones registradas</td></tr>';
                return;
            }

            asignaciones.forEach((asignacion, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                <td>${index + 1}</td>
                <td>${asignacion.medico}</td>
                <td>${asignacion.consultorio}</td>
                <td>
                    <button class="btn btn-danger" onclick="eliminarAsignacion(${asignacion.id_medico})">Quitar Asignación</button>
                </td>
            `;
                tbody.appendChild(tr);
            });
        } catch (error) {
            console.error('Error al cargar asignaciones:', error);
            alert('Error al cargar asignaciones: ' + error.message);
        }
    }

    // Cargar médicos disponibles para asignación
    async function cargarMedicosParaAsignacion() {
        try {
            const response = await fetch('/asignaciones/medicos-disponibles');

            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }

            const medicos = await response.json();

            const select = document.getElementById('medicoAsignacion');
            select.innerHTML = '<option value="" disabled selected>Selecciona un médico</option>';

            if (medicos.length === 0) {
                const option = document.createElement('option');
                option.value = "";
                option.textContent = "No hay médicos disponibles";
                option.disabled = true;
                select.appendChild(option);
                return;
            }

            medicos.forEach(medico => {
                const option = document.createElement('option');
                option.value = medico.id_medico;
                option.textContent = medico.nombre;
                select.appendChild(option);
            });
        } catch (error) {
            console.error('Error al cargar médicos para asignación:', error);
        }
    }

    // Cargar consultorios para asignación
    async function cargarConsultoriosParaAsignacion() {
        try {
            const response = await fetch('/consultorios');

            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }

            const consultorios = await response.json();

            const select = document.getElementById('consultorioAsignacion');
            select.innerHTML = '<option value="" disabled selected>Selecciona un consultorio</option>';

            if (consultorios.length === 0) {
                const option = document.createElement('option');
                option.value = "";
                option.textContent = "No hay consultorios disponibles";
                option.disabled = true;
                select.appendChild(option);
                return;
            }

            consultorios.forEach(consultorio => {
                const option = document.createElement('option');
                option.value = consultorio.id_consultorio;
                option.textContent = consultorio.descripcion;
                select.appendChild(option);
            });
        } catch (error) {
            console.error('Error al cargar consultorios para asignación:', error);
        }
    }

    // Agregar asignación (con Laravel)
    document.getElementById('formAsignacion').addEventListener('submit', async function(e) {
        e.preventDefault();

        const medicoId = parseInt(document.getElementById('medicoAsignacion').value);
        const consultorioId = parseInt(document.getElementById('consultorioAsignacion').value);

        // Validaciones
        if (!medicoId || !consultorioId) {
            alert('Por favor selecciona un médico y un consultorio');
            return;
        }

        try {
            const response = await fetch('/asignaciones', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    medico_id: medicoId,
                    consultorio_id: consultorioId
                })
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Error del servidor');
            }

            if (result.success) {
                await cargarAsignaciones();
                await cargarMedicosParaAsignacion(); // Recargar médicos disponibles
                this.reset();
                alert('Asignación realizada correctamente: ' + result.asignacion.medico + ' → ' + result.asignacion.consultorio);
            } else {
                alert(result.message || 'Error al realizar la asignación');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al realizar la asignación: ' + error.message);
        }
    });

    // Eliminar asignación (con Laravel)
    async function eliminarAsignacion(id) {
        if (confirm('¿Está seguro de que desea quitar esta asignación? El médico quedará sin consultorio asignado.')) {
            try {
                const response = await fetch(`/asignaciones/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Error del servidor');
                }

                if (result.success) {
                    await cargarAsignaciones();
                    await cargarMedicosParaAsignacion(); // Recargar médicos disponibles
                    alert('Asignación eliminada correctamente');
                } else {
                    alert('Error al eliminar asignación: ' + (result.message || ''));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar asignación: ' + error.message);
            }
        }
    }
</script>

</body>
</html>
