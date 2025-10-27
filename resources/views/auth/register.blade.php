<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - PetShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* 1. Animación del Brillo/Glow del Borde (CORREGIDA) */
        @keyframes pulsatingGlow {
            /* Hacemos que el box-shadow cambie de un estado sutil a uno más brillante */
            0%, 100% { 
                box-shadow: 0 0 5px rgba(0, 255, 255, 0.4), 0 0 10px rgba(0, 255, 255, 0.2); 
            }
            50% { 
                box-shadow: 0 0 15px rgba(0, 255, 255, 0.8), 0 0 30px rgba(0, 255, 255, 0.4); 
            }
        }

        /* 2. Estilos para Glassmorphism y Animación de la caja principal */
        .glass-register-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);

            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem; 

            /* Aplicar la animación PULSANTE para el borde */
            animation: pulsatingGlow 3s infinite ease-in-out alternate;
        }

        /* 3. Estilo para Inputs Glassy */
        .glass-input {
            background-color: rgba(255, 255, 255, 0.1);
            color: white; 
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        .glass-input::placeholder {
            color: rgba(209, 213, 219, 0.8);
        }
        .glass-input:focus {
            outline: none;
            box-shadow: 0 0 0 2px #00aaff;
            border-color: #00aaff;
        }

        /* 4. Animación de fade-in */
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

    <div class="p-8 max-w-lg mx-auto glass-register-box shadow-xl fade-in">
        
        <h2 class="text-3xl font-extrabold mb-4 text-center text-white">Registro de Usuario</h2>
        
        @if(session('success'))
            <div class="bg-green-900 bg-opacity-30 border border-green-500 text-green-300 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-900 bg-opacity-30 border border-red-500 text-red-300 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" class="space-y-3">
            @csrf
            
            <input type="text" name="nombre" placeholder="Nombre completo" value="{{ old('nombre') }}"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
            
            <input type="email" name="email" placeholder="Correo electrónico" value="{{ old('email') }}"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
            
            <input type="password" name="password" placeholder="Contraseña"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
                
            <input type="password" name="password_confirmation" placeholder="Confirmar contraseña"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
                
            <input type="text" name="telefono" placeholder="Teléfono" value="{{ old('telefono') }}"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
                
            <input type="text" name="direccion" placeholder="Dirección" value="{{ old('direccion') }}"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
                
            <input type="text" name="ciudad" placeholder="Ciudad" value="{{ old('ciudad') }}"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
                
            <input type="text" name="codigo_postal" placeholder="Código Postal" value="{{ old('codigo_postal') }}"
                class="w-full px-4 py-3 rounded-xl glass-input" required>
                
            <input type="text" name="pais" placeholder="País (opcional)" value="{{ old('pais') }}"
                class="w-full px-4 py-3 rounded-xl glass-input">
                
            <button type="submit"
                class="w-full bg-cyan-500 hover:bg-cyan-600 text-white font-bold py-3 rounded-xl shadow-lg transform hover:scale-105 transition duration-300 mt-4">
                Registrar cuenta
            </button>
        </form>

        <p class="text-center text-gray-200 mt-6 text-sm">
            ¿Ya tienes cuenta? 
            <a href="{{ route('login') }}" class="text-cyan-400 font-semibold hover:underline hover:text-cyan-300 transition duration-300">
                Volver a Iniciar sesión
            </a>
        </p>
    </div>

</body>
</html>