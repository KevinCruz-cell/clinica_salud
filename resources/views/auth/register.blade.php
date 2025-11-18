<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Clínica Valle Salud</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; margin:0; padding:0; background: linear-gradient(135deg,#2980B9,#6DD5FA); }

        .container { display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px; }

        .form-container {
            background:#1B4F72;
            padding:60px 55px;
            border-radius:20px;
            box-shadow:0 15px 30px rgba(0,0,0,0.2);
            width:100%;
            max-width:550px;
            text-align:center;
            color:white;
            position:relative;
        }

        .logo { position:absolute; top:-60px; left:50%; transform:translateX(-50%); width:100px; height:100px; border-radius:50%; overflow:hidden; border:4px solid #fff; }
        .logo img { width:100%; height:100%; object-fit:cover; }

        h2 { margin-top:60px; margin-bottom:30px; font-size:28px; font-weight:700; color:#F1F9FF; }

        .form-group { margin-bottom:20px; text-align:left; }
        .form-group label { display:block; margin-bottom:5px; font-weight:500; color:#E0F7FF; }
        .form-group input, .form-group select { width:100%; padding:15px 18px; border-radius:12px; border:none; font-size:16px; }
        .form-group input:focus, .form-group select:focus { outline:none; box-shadow:0 0 10px rgba(255,255,255,0.5); }

        .btn { background:#6DD5FA; color:#1B4F72; padding:15px; border:none; border-radius:12px; width:100%; cursor:pointer; transition:0.3s; font-weight:700; font-size:16px; }
        .btn:hover { background:#85d7ff; transform:translateY(-2px); }

        .link { margin-top:15px; display:block; color:#E0F7FF; text-decoration:none; font-weight:500; }
        .link:hover { text-decoration:underline; }

        /* Campos ocultos por defecto */
        #cedula-group, #especialidad-group { display:none; }

        /* Estilos para mensajes de error y éxito */
        .alert { padding:15px; margin:20px 0; border-radius:5px; text-align:center; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        .error { color:#ff6b6b; font-size:14px; margin-top:5px; display:block; }
    </style>
</head>
<body>
<div class="container">
    <div class="form-container">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Clínica">
        </div>
        <h2>Crear Cuenta</h2>

        <!-- Mensajes de éxito/error -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- CAMBIO 1: Actualizar la acción del formulario -->
        <form action="{{ route('personas.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ingresa tu nombre" required>
                @error('nombre') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="apellido_paterno">Apellido Paterno:</label>
                <input type="text" id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno') }}" placeholder="Ingresa tu apellido paterno" required>
                @error('apellido_paterno') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="apellido_materno">Apellido Materno:</label>
                <input type="text" id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno') }}" placeholder="Ingresa tu apellido materno">
                @error('apellido_materno') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
                @error('fecha_nacimiento') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ingresa tu teléfono">
                @error('telefono') <span class="error">{{ $message }}</span> @enderror
            </div>

            <!-- CAMBIO 2: Cambiar 'email' por 'correo' para coincidir con la BD -->
            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="Ingresa tu correo" required>
                @error('correo') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="tipo">Tipo de Usuario:</label>
                <select id="tipo" name="tipo" required>
                    <option value="" disabled selected>Selecciona una opción</option>
                    <option value="paciente" {{ old('tipo') == 'paciente' ? 'selected' : '' }}>Paciente</option>
                    <option value="medico" {{ old('tipo') == 'medico' ? 'selected' : '' }}>Médico</option>
                </select>
                @error('tipo') <span class="error">{{ $message }}</span> @enderror
            </div>

            <!-- Campos visibles solo si selecciona "Médico" -->
            <div class="form-group" id="cedula-group">
                <label for="cedula">Cédula Profesional:</label>
                <input type="text" id="cedula" name="cedula" value="{{ old('cedula') }}" placeholder="Ingresa tu cédula profesional">
                @error('cedula') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" id="especialidad-group">
                <label for="especialidad">Especialidad:</label>
                <select id="especialidad" name="especialidad">
                    <option value="" disabled selected>Selecciona tu especialidad</option>
                    <option value="Cardiología" {{ old('especialidad') == 'Cardiología' ? 'selected' : '' }}>Cardiología</option>
                    <option value="Dermatología" {{ old('especialidad') == 'Dermatología' ? 'selected' : '' }}>Dermatología</option>
                    <option value="Pediatría" {{ old('especialidad') == 'Pediatría' ? 'selected' : '' }}>Pediatría</option>
                    <option value="Ginecología" {{ old('especialidad') == 'Ginecología' ? 'selected' : '' }}>Ginecología</option>
                    <option value="Medicina General" {{ old('especialidad') == 'Medicina General' ? 'selected' : '' }}>Medicina General</option>
                    <option value="Neurología" {{ old('especialidad') == 'Neurología' ? 'selected' : '' }}>Neurología</option>
                    <option value="Oftalmología" {{ old('especialidad') == 'Oftalmología' ? 'selected' : '' }}>Oftalmología</option>
                    <option value="Traumatología" {{ old('especialidad') == 'Traumatología' ? 'selected' : '' }}>Traumatología</option>
                </select>
                @error('especialidad') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Contraseña:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirma tu contraseña" required>
            </div>

            <button type="submit" class="btn">Registrarse</button>
        </form>
        <a href="{{ route('login') }}" class="link">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
</div>

<script>
    const tipoUsuario = document.getElementById('tipo');
    const cedulaGroup = document.getElementById('cedula-group');
    const especialidadGroup = document.getElementById('especialidad-group');

    // Mostrar/ocultar campos de médico al cargar la página (por si hay error de validación)
    function toggleCamposMedico() {
        if (tipoUsuario.value === 'medico') {
            cedulaGroup.style.display = 'block';
            especialidadGroup.style.display = 'block';
        } else {
            cedulaGroup.style.display = 'none';
            especialidadGroup.style.display = 'none';
        }
    }

    // Ejecutar al cargar la página
    document.addEventListener('DOMContentLoaded', toggleCamposMedico);

    // Ejecutar cuando cambie la selección
    tipoUsuario.addEventListener('change', toggleCamposMedico);
</script>
</body>
</html>
