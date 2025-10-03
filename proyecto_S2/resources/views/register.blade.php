<!--<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>
    
    <style>
        /* Estilos base del formulario de registro */
        body {
            /* Degradado de morado de la marca */
            background: radial-gradient(circle, #8250e0 0%, #3a2266 100%);
        }
        h1 {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            color: #444;
            font-size: 32px;
            font-weight: 250;
            margin-bottom: 25px;
            letter-spacing: 1px;
            text-transform: none;
        }
        .form-container {
            width: 350px;
            margin: 50px auto;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        label {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #555;
            font-weight: 600;
            display: block;
            margin-top: 15px;
            text-align: left;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 5px;
        }
        .btn {
            background-color: #8250e0;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
            width: 100%; /* Botón de ancho completo */
        }
        .btn:hover {
            background-color: #6e44b9;
        }
        /* Estilos minimalistas para el enlace de inicio de sesión */
        .login-link-container {
            text-align: center;
            margin-top: 30px;
            font-family: sans-serif;
        }
        .login-link-container p {
            color: #333; /* Texto oscuro para contraste */
            margin-bottom: 5px;
            font-size: 0.95em;
        }
        .login-link {
            color: #8250e0; /* El color principal de tu marca */
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .login-link:hover {
            background-color: #e5e5f5; /* Un toque del color de fondo sutil del dashboard */
        }
        /* Estilos para mostrar errores de validación */
        .validation-errors {
            background-color: #fdd;
            border: 1px solid #f00;
            color: #c00;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: left;
            font-size: 0.9em;
        }
        .validation-errors ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Crear nuevo usuario</h1>

        @if ($errors->any())
            <div class="validation-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <!-- CORRECCIÓN CLAVE: Apuntar a la ruta 'register' de Laravel Breeze -->
         <!--<form method="POST" action="{{ route('register') }}"> 
            @csrf
            
            <label for="name">Nombre:</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus><br>
            
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required><br>
            
            <label for="password">Contraseña:</label><br>
            <input type="password" id="password" name="password" required autocomplete="new-password"><br>
            
           <!-- CAMPO REQUERIDO: Confirma la contraseña para pasar la validación 'confirmed' -->
            <!-- <label for="password_confirmation">Confirmar Contraseña:</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"><br>
            
            <button type="submit" class="btn">Registrar</button>
        </form>

        <!-- Enlace de inicio de sesión estilizado -->
         <!--<div class="login-link-container">
            <p>¿Ya tienes cuenta?</p>
            <a href="{{ route('login') }}" class="login-link">
                Iniciar Sesión
            </a>
        </div>
    </div>
</body>
</html>