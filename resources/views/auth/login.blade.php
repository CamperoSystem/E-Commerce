<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PetShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* 1. Animación del Brillo/Glow del Borde (Efecto de "movimiento") */
        @keyframes pulsatingGlow {
            /* Brillo de color Cyan */
            0% { box-shadow: 0 0 5px rgba(0, 255, 255, 0.5), 0 0 10px rgba(0, 255, 255, 0.3); }
            50% { box-shadow: 0 0 15px rgba(0, 255, 255, 0.7), 0 0 25px rgba(0, 255, 255, 0.5); }
            100% { box-shadow: 0 0 5px rgba(0, 255, 255, 0.5), 0 0 10px rgba(0, 255, 255, 0.3); }
        }

        /* 2. Estilos para Glassmorphism y Animación */
        .glass-login-box {
            /* El corazón del Glassmorphism: Fondo desenfocado y translúcido */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px); /* Soporte para Safari */

            /* Borde sutil del "cristal" */
            border: 1px solid rgba(255, 255, 255, 0.2);

            /* Aplicar la animación del borde */
            animation: pulsatingGlow 4s infinite alternate;
        }

        /* 3. Animación de fade-in para el contenido */
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-800 via-blue-900 to-teal-900 min-h-screen flex items-center justify-center">

    <div class="fade-in max-w-md w-full p-8 rounded-3xl glass-login-box shadow-xl">
        
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="Logo PetShop" class="w-24 h-24 object-contain animate-bounce">
        </div>

        <h2 class="text-4xl font-extrabold mb-6 text-center text-white">Iniciar sesión</h2>

        @if(session('error'))
            <div class="bg-red-900 bg-opacity-30 border border-red-500 text-red-300 px-4 py-3 rounded mb-4 animate-pulse">
                {{ session('error') }}
            </div>
        @endif
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-white font-semibold mb-1" for="email">Correo</label>
                <input type="email" name="email" id="email" placeholder="Ingresa tu correo"
                    class="w-full px-4 py-3 bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition duration-300 shadow-inner" required>
            </div>

            <div class="mb-6">
                <label class="block text-white font-semibold mb-1" for="password">Contraseña</label>
                <input type="password" name="password" id="password" placeholder="Ingresa tu contraseña"
                    class="w-full px-4 py-3 bg-white bg-opacity-10 text-white placeholder-gray-300 border border-white border-opacity-30 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition duration-300 shadow-inner" required>
            </div>

            <button type="submit"
                class="w-full bg-cyan-500 hover:bg-cyan-600 text-white font-bold py-3 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                Ingresar
            </button>
        </form>

        <p class="text-center text-gray-200 mt-6 text-sm">
            ¿No tienes cuenta? 
            <a href="{{ route('register') }}" class="text-cyan-400 font-semibold hover:underline hover:text-cyan-300 transition duration-300">
                Regístrate
            </a>
        </p>
         <!-- Botón para ir a la tienda (Home) -->
        <a href="{{ route('home') }}"
            class="mt-4 w-full block text-center bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
            ← Volver a la Tienda
        </a>
    </div>

</body>
</html>