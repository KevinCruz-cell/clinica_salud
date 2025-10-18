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
    </style>
</head>
<body>
<div class="container">
    <div class="form-container">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Clínica">
        </div>
        <h2>Crear Cuenta</h2>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre" required>
            </div>
            <div class="form-group">
                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos" placeholder="Ingresa tus apellidos" required>
            </div>
            <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" placeholder="Ingresa tu teléfono" required>
            </div>
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" placeholder="Ingresa tu correo" required>
            </div>
            <div class="form-group">
                <label for="tipo">Tipo de Usuario:</label>
                <select id="tipo" name="tipo" required>
                    <option value="" disabled selected>Selecciona una opción</option>
                    <option value="paciente">Paciente</option>
                    <option value="medico">Médico</option>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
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
</body>
</html>
``
