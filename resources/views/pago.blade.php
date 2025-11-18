<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago - Clínica Valle Salud</title>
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
            content:"💳";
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

        .info-pago {
            background:#f8f9fa;
            border-left:4px solid #2980B9;
            padding:15px;
            margin-bottom:25px;
            border-radius:0 8px 8px 0;
        }
        .info-pago p {
            margin:5px 0;
            font-size:16px;
        }
        .info-pago strong {
            color:#1B4F72;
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
            margin-top:20px;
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

<!-- HEADER -->
<header class="header">
    <div class="header-content" style="display:flex; align-items:center; justify-content:center; gap:20px;">
        <h1 style="font-size:36px; font-weight:700; text-shadow:2px 2px 5px rgba(0,0,0,0.2); animation: fadeIn 1s ease-out;">
            Pago - Clínica Valle Salud
        </h1>
        <div class="logo-container" style="animation: fadeInZoom 1s ease-out;">
            <img src="{{ asset('images/logo.png') }}" alt="Clínica Logo" class="logo-circle">
        </div>
    </div>
    <p style="margin-top:10px; font-size:18px; color:#e0f7ff; text-align:center; animation: fadeIn 1.5s ease-out;">
        Completa los datos de pago para confirmar tu cita
    </p>
</header>

<!-- MAIN -->
<main class="main">
    <div class="info-section">
        <div class="info-card"><h4>✅ Pago seguro</h4><p>Tus datos están protegidos con encriptación SSL.</p></div>
        <div class="info-card"><h4>💰 Varias opciones</h4><p>Elige entre pago en efectivo o transferencia.</p></div>
        <div class="info-card"><h4>📧 Confirmación</h4><p>Recibirás un correo con los detalles de tu cita.</p></div>
    </div>

    <div class="form-container">
        <h2>Detalles del Pago</h2>

        <!-- Información de la cita - DATOS REALES -->
        <div class="info-pago">
            <p><strong>Paciente:</strong> <span id="nombre-paciente">{{ $datosCita['nombre_paciente'] ?? 'No disponible' }}</span></p>
            <p><strong>Fecha y hora:</strong> <span id="fecha-hora-cita">{{ $datosCita['fecha_hora']['completa'] ?? 'No disponible' }}</span></p>
            <p><strong>Médico:</strong> <span id="medico-cita">{{ $datosCita['medico'] ?? 'No disponible' }}</span></p>
            <p><strong>Especialidad:</strong> <span id="especialidad-cita">{{ $datosCita['especialidad'] ?? 'No disponible' }}</span></p>
            <p><strong>Consultorio:</strong> <span id="consultorio-cita">{{ $datosCita['consultorio'] ?? 'No disponible' }}</span></p>
            <p><strong>Horario:</strong> <span id="horario-cita">{{ $datosCita['horario'] ?? 'No disponible' }}</span></p>
        </div>

        <form id="pagoForm">
            @csrf
            <input type="hidden" name="cita_id" value="{{ $datosCita['cita_id'] ?? '' }}">

            <div class="form-group">
                <label for="metodo-pago">Método de Pago:</label>
                <select id="metodo-pago" name="metodo-pago" required>
                    <option value="" disabled selected>Selecciona un método de pago</option>
                    <option value="efectivo">Efectivo</option>
                    <option value="transferencia">Transferencia Bancaria</option>
                </select>
            </div>

            <!-- Campos específicos para transferencia -->
            <div id="campos-transferencia" style="display:none;">
                <div class="form-group">
                    <label for="banco">Banco:</label>
                    <select id="banco" name="banco">
                        <option value="" disabled selected>Selecciona tu banco</option>
                        <option value="bbva">BBVA</option>
                        <option value="santander">Santander</option>
                        <option value="banamex">Banamex</option>
                        <option value="hsbc">HSBC</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="numero-cuenta">Número de Cuenta:</label>
                    <input type="text" id="numero-cuenta" name="numero-cuenta" placeholder="Ingresa el número de cuenta">
                </div>

                <div class="form-group">
                    <label for="referencia">Número de Referencia:</label>
                    <input type="text" id="referencia" name="referencia" placeholder="Ingresa el número de referencia">
                </div>
            </div>

            <!-- Campos específicos para efectivo -->
            <div id="campos-efectivo" style="display:none;">
                <div class="form-group">
                    <p><strong>Instrucciones para pago en efectivo:</strong></p>
                    <p>Por favor, realiza el pago directamente en la recepción de la clínica al menos 15 minutos antes de tu cita programada.</p>
                    <p>Trae contigo una identificación oficial.</p>
                </div>
            </div>

            <button type="submit" class="btn-submit">Confirmar Pago</button>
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
    // Mostrar campos específicos según método de pago seleccionado
    const metodoPagoSelect = document.getElementById('metodo-pago');
    const camposTransferencia = document.getElementById('campos-transferencia');
    const camposEfectivo = document.getElementById('campos-efectivo');

    metodoPagoSelect.addEventListener('change', function() {
        const metodoSeleccionado = this.value;

        // Ocultar todos los campos primero
        camposTransferencia.style.display = 'none';
        camposEfectivo.style.display = 'none';

        // Mostrar campos según selección
        if (metodoSeleccionado === 'transferencia') {
            camposTransferencia.style.display = 'block';
        } else if (metodoSeleccionado === 'efectivo') {
            camposEfectivo.style.display = 'block';
        }
    });

    // Manejar envío del formulario
    document.getElementById('pagoForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        console.log("=== INICIANDO PROCESO DE PAGO ===");

        const metodoPago = document.getElementById('metodo-pago').value;
        const citaId = document.querySelector('input[name="cita_id"]').value;

        console.log("Datos a enviar:", {
            metodoPago: metodoPago,
            citaId: citaId
        });

        if (!metodoPago) {
            alert('Por favor selecciona un método de pago.');
            return;
        }

        if (!citaId) {
            alert('Error: No se encontró el ID de la cita.');
            return;
        }

        try {
            const formData = new FormData(this);

            console.log("Enviando solicitud a /procesar-pago...");

            const response = await fetch('/procesar-pago', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            console.log("Response status:", response.status);
            console.log("Response ok:", response.ok);

            const result = await response.json();
            console.log("Respuesta del servidor:", result);

            if (result.success) {
                alert(result.message);
                if (result.redirect_url) {
                    window.location.href = result.redirect_url;
                }
            } else {
                alert('Error: ' + (result.message || 'No se pudo procesar el pago'));
            }
        } catch (error) {
            console.error('Error en la solicitud:', error);
            alert('Error de conexión. Por favor, intenta nuevamente.');
        }
    });

    // DEBUG: Mostrar datos en consola
    console.log('Datos de la cita en pago:', {
        paciente: document.getElementById('nombre-paciente').textContent,
        fecha: document.getElementById('fecha-hora-cita').textContent,
        medico: document.getElementById('medico-cita').textContent,
        especialidad: document.getElementById('especialidad-cita').textContent,
        consultorio: document.getElementById('consultorio-cita').textContent,
        cita_id: document.querySelector('input[name="cita_id"]').value
    });
</script>

</body>
</html>
