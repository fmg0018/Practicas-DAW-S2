<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Simulación de estilos minimalistas para el ejemplo -->
    <style>
        /* El fondo ahora es un degradado sutil */
        body { 
            margin: 0; 
            font-family: sans-serif; 
            background-image: radial-gradient(circle at top left, #fbfaff, #e5e5f5); /* Blanco muy claro a gris malva sutil */
            min-height: 100vh; /* Asegura que el degradado cubra toda la altura */
        } 
        .nav-bar {
            background-color: #8250e0;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .nav-left a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2em;
        }
        .user-menu {
            position: relative;
            cursor: pointer;
        }
        .user-toggle {
            display: flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 5px;
            background-color: #6e44b9;
        }
        .user-toggle:hover {
            background-color: #5d3a9e;
        }
        .dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 10;
            min-width: 150px;
            /* Inicia oculto */
            display: none; 
            padding: 5px 0;
        }
        .dropdown a {
            color: #333;
            padding: 10px 15px;
            text-decoration: none;
            display: block;
        }
        .dropdown button {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            padding: 10px 15px;
            color: #333;
            cursor: pointer;
        }
        .dropdown a:hover, .dropdown button:hover {
            background-color: #f0f0f0;
        }
        .content {
            padding: 20px;
            text-align: center;
        }
        .role-display {
            padding: 15px;
            background-color: #fff;
            border-left: 5px solid #8250e0;
            border-radius: 5px;
            margin-top: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            font-weight: 600;
            display: inline-block; /* Para que el ancho se ajuste al contenido */
        }
        /* CLASES CRÍTICAS PARA EL TOGGLE */
        .hidden { display: none !important; } 
        .show { display: block !important; }

        /* --- ESTILO PARA BOTONES DE ACCIÓN (minimalista) --- */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            text-decoration: none;
            font-weight: bold;
            color: white;
            background-color: #8250e0; /* Color principal */
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.1s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn:hover {
            background-color: #6e44b9; /* Color más oscuro al pasar el ratón */
            transform: translateY(-1px); /* Efecto 3D sutil */
        }
        /* ----------------------------------------------------------- */
    </style>
</head>
<body>

<div class="nav-bar">
    <div class="nav-left">
        <!-- Enlace de Dashboard a la izquierda -->
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </div>

    @auth
    <div class="user-menu" id="userMenu">
        <!-- Nombre del usuario con flecha desplegable -->
        <div class="user-toggle" id="userToggle"> 
            {{ Auth::user()->name }} 
            <!-- Icono de flecha: puedes usar un icono SVG o una entidad HTML como ▼ -->
            <span style="margin-left: 8px;">&#9660;</span> 
        </div>

        <div class="dropdown hidden" id="dropdownMenu">
            <!-- Opción Perfil -->
            <a href="{{ route('profile.edit') }}">Perfil</a>
            
            <!-- Opción Cerrar Sesión (Logout) -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar Sesión</button>
            </form>
        </div>
    </div>
    @endauth
</div>

<div class="content">
    <h1>Bienvenido a tu Tablero</h1>

    @auth
        <!-- Muestra el rol actual del usuario de forma limpia -->
        <div class="role-display">
            Tu Rol Asignado es: 
            <strong class="text-indigo-500 dark:text-indigo-300">
                {{ ucfirst(Auth::user()->role ?? 'Sin Rol') }}
            </strong>
        </div>
    @endauth

    <p style="margin-top: 20px;">¡Has iniciado sesión correctamente! Aquí tienes tus accesos rápidos:</p>

    <!-- Enlaces de navegación rápida (solo si tienen permiso, usando el campo 'role') -->
    <div style="margin-top: 30px;">
        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'SuperAdmin')
            <a href="{{ route('admin.panel') }}" class="btn">Ir al Panel de Administración</a>
        @endif

        @if(Auth::user()->role === 'Student')
            <a href="{{ route('student.courses') }}" class="btn">Ir a Mis Cursos</a>
        @endif
    </div>
</div>

<script>
    // Usamos una función que se ejecuta inmediatamente (IIFE)
    (function() {
        const userToggle = document.getElementById('userToggle');
        const dropdownMenu = document.getElementById('dropdownMenu');

        if (userToggle && dropdownMenu) {
            
            // 1. Función para alternar la visibilidad
            const toggleDropdown = (event) => {
                if (event) event.stopPropagation();
                
                // Lógica de toggle explícita
                if (dropdownMenu.classList.contains('hidden')) {
                    dropdownMenu.classList.remove('hidden');
                    dropdownMenu.classList.add('show');
                } else {
                    dropdownMenu.classList.remove('show');
                    dropdownMenu.classList.add('hidden');
                }
            };

            // 2. Evento para abrir/cerrar al hacer clic en el nombre de usuario
            userToggle.addEventListener('click', toggleDropdown);

            // 3. Evento para cerrar al hacer clic en cualquier otro lugar
            document.addEventListener('click', function(event) {
                // Si el clic no está dentro del menú desplegable ni en el botón de alternancia
                if (!userToggle.contains(event.target) && !dropdownMenu.contains(event.target)) {
                    dropdownMenu.classList.remove('show');
                    dropdownMenu.classList.add('hidden');
                }
            });
        }
    })();
</script>

</body>
</html>