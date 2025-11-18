<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Clínica Valle Salud</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; margin:0; padding:0; background: linear-gradient(135deg,#2980B9,#6DD5FA); }

        .container { display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px; }

        .form-container {
            background:#1B4F72;
            padding:60px 50px;
            border-radius:20px;
            box-shadow:0 15px 30px rgba(0,0,0,0.2);
            width:100%;
            max-width:450px;
            text-align:center;
            color:white;
            position:relative;
        }

        .logo { position:absolute; top:-60px; left:50%; transform:translateX(-50%); width:100px; height:100px; border-radius:50%; overflow:hidden; border:4px solid #fff; }
        .logo img { width:100%; height:100%; object-fit:cover; }

        h2 { margin-top:60px; margin-bottom:30px; font-size:28px; font-weight:700; color:#F1F9FF; }

        .form-group { margin-bottom:20px; text-align:left; }
        .form-group label { display:block; margin-bottom:5px; font-weight:500; color:#E0F7FF; }
        .form-group input { width:100%; padding:15px 18px; border-radius:12px; border:none; font-size:16px; }
        .form-group input:focus { outline:none; box-shadow:0 0 10px rgba(255,255,255,0.5); }

        .btn-submit {
            background: linear-gradient(135deg, #6DD5FA, #2980B9);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 12px;
            width: 100%;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 700;
            font-size: 16px;
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #2980B9, #1B4F72);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .link { margin-top:15px; display:block; color:#E0F7FF; text-decoration:none; font-weight:500; }
        .link:hover { text-decoration:underline; }

        /* ✅ NUEVO: Estilos para mensajes de éxito/error */
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="form-container">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Clínica">
        </div>
        <h2>Iniciar Sesión</h2>

        <!-- ✅ NUEVO: Mostrar mensaje de éxito después del registro -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ✅ NUEVO: Mostrar mensajes de error -->
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <!-- ✅ MODIFICADO: Cambiar method="get" por method="POST" -->
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Correo:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit">Iniciar Sesión</button>
        </form>
        <a href="{{ route('register') }}" class="link">¿No tienes cuenta? Regístrate</a>
    </div>
</div>
</body>
</html>
