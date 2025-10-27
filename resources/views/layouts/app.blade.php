<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PetShop')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#ff4500">

    <style>
        /* Dropdown */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 180px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            z-index: 50;
            border-radius: 0.75rem;
        }
        .dropdown.show .dropdown-content {
            display: block;
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Buscador */
        .search-results {
            position: absolute;
            background-color: white;
            border-radius: 0.75rem;
            width: 100%;
            top: 100%;
            left: 0;
            z-index: 50;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            animation: fadeIn 0.3s ease-in-out;
        }
        .search-results a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
        }
        .search-results a:hover {
            background-color: #e0f7f9;
            color: #0891b2;
        }

        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-[#f0fdfa] min-h-screen flex flex-col font-sans">

    <!-- HEADER -->
    <header class="bg-cyan-600 shadow-xl sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center space-y-3 md:space-y-0">

            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PetShop" class="w-12 h-12 rounded-full shadow-md">
                <a href="{{ route('home') }}" class="text-3xl font-extrabold text-white hover:text-cyan-100 transition duration-300">
                    PetShop
                </a>
            </div>

            <!-- Botón Hamburguesa Móvil -->
            <button id="menuBtn" class="md:hidden text-white text-3xl font-bold focus:outline-none">
                ☰
            </button>

            <!-- Contenedor del Menú -->
            <div id="menu" class="hidden md:flex flex-col md:flex-row items-center w-full md:w-auto space-y-3 md:space-y-0 md:space-x-6 mt-3 md:mt-0">

                <!-- Buscador -->
                <div class="relative w-full md:w-1/2">
                    <input 
                        type="text" 
                        id="search" 
                        placeholder="Buscar productos..." 
                        class="w-full rounded-xl border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-cyan-400 outline-none transition">
                    <div id="results" class="search-results hidden"></div>
                </div>

                <!-- NAV -->
                <nav class="flex flex-col md:flex-row items-center space-y-3 md:space-y-0 md:space-x-6 text-lg relative">

                    <!-- Dropdown Tipos de Animal -->
                    <div class="dropdown relative">
                        <button type="button" class="text-white hover:text-cyan-200 font-semibold transition flex items-center space-x-1">
                            Tipos de Animal ▼
                        </button>
                        <div class="dropdown-content mt-2 text-gray-700 absolute bg-white rounded-lg shadow-lg">
                            <a href="{{ route('productos.tipo', 'perro') }}" class="hover:bg-cyan-100 flex items-center gap-2 px-4 py-2">
                                <img src="{{ asset('images/icons/perro.png') }}" class="w-5 h-5"> Perros
                            </a>
                            <a href="{{ route('productos.tipo', 'gato') }}" class="hover:bg-cyan-100 flex items-center gap-2 px-4 py-2">
                                <img src="{{ asset('images/icons/gato.png') }}" class="w-5 h-5"> Gatos
                            </a>
                            <a href="{{ route('productos.tipo', 'ave') }}" class="hover:bg-cyan-100 flex items-center gap-2 px-4 py-2">
                                <img src="{{ asset('images/icons/ave.png') }}" class="w-5 h-5"> Aves
                            </a>
                            <a href="{{ route('productos.tipo', 'pez') }}" class="hover:bg-cyan-100 flex items-center gap-2 px-4 py-2">
                                <img src="{{ asset('images/icons/pez.png') }}" class="w-5 h-5"> Peces
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('home') }}" class="text-white hover:text-cyan-200 transition font-semibold">Inicio</a>

                    @guest
                        <a href="{{ route('login') }}" class="text-white hover:text-cyan-200 transition font-semibold">Login</a>
                        <a href="{{ route('register') }}" class="text-white hover:text-cyan-200 transition font-semibold">Registro</a>
                    @endguest

                    @auth
                        @php
                            $cartCount = \App\Models\Carrito::where('user_id', auth()->id())->first()?->items()->sum('cantidad') ?? 0;
                        @endphp

                        <a href="{{ route('carrito.mostrar') }}" id="cartLink"
                           class="relative text-white hover:text-cyan-200 transition flex items-center space-x-1 font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 7h13L17 13M17 13l1.5 7"/>
                            </svg>
                            <span id="cartCount"
                                  class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full px-2 py-0.5">
                                {{ $cartCount }}
                            </span>
                            <span>Carrito</span>
                        </a>

                        <!-- Dropdown de usuario -->
                        <div class="relative group">
                            <button type="button" class="text-white font-semibold hover:text-cyan-200 transition flex items-center space-x-1">
                                {{ Auth::user()->name }} ▼
                            </button>
                            <div class="absolute hidden group-hover:block right-0 mt-2 bg-white rounded-lg shadow-lg py-2 text-gray-700 w-40">
                                <a href="{{ route('compras.historial') }}" class="block px-4 py-2 hover:bg-cyan-100">Historial</a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="block w-full text-left px-4 py-2 hover:bg-red-100 text-red-600 font-semibold">
                                        Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- MAIN -->
    <main class="py-8 flex-grow max-w-7xl mx-auto px-4">
        {{-- Bienvenida solo para usuarios logueados --}}
        @auth
            <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-800 font-medium">
                ¡Bienvenido a la tienda, {{ Auth::user()->name }}!
            </div>
        @endauth

        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-cyan-700 text-white text-center py-4 mt-auto shadow-inner">
        <p>&copy; {{ date('Y') }} PetShop. Todos los derechos reservados.</p>
    </footer>

    <!-- SCRIPTS -->
    <script>
        // BUSCADOR DINÁMICO
        const searchInput = document.getElementById('search');
        const resultsDiv = document.getElementById('results');

        searchInput.addEventListener('input', async function() {
            const query = this.value.trim();
            if(query.length < 2){
                resultsDiv.classList.add('hidden');
                resultsDiv.innerHTML = '';
                return;
            }
            try {
                const response = await fetch(`{{ route('productos.buscar') }}?query=${encodeURIComponent(query)}`);
                if(!response.ok) throw new Error('Error en la búsqueda');
                const productos = await response.json();
                if(productos.length > 0){
                    resultsDiv.innerHTML = productos.map(p => `
                        <a href="/productos/${p.id}" class="flex items-center gap-3">
                            <img src="${p.imagen_url}" class="w-12 h-12 object-cover rounded-md border" />
                            <div>
                                <strong>${p.nombre}</strong><br>
                                <span class="text-sm text-gray-500">€${p.precio}</span>
                            </div>
                        </a>
                    `).join('');
                } else {
                    resultsDiv.innerHTML = '<p class="p-3 text-gray-500 text-sm text-center">Sin resultados</p>';
                }
                resultsDiv.classList.remove('hidden');
            } catch(e){
                resultsDiv.innerHTML = '<p class="p-3 text-red-500 text-sm text-center">Error en la búsqueda</p>';
                resultsDiv.classList.remove('hidden');
            }
        });

        document.addEventListener('click', e => {
            if(!searchInput.contains(e.target)){
                resultsDiv.classList.add('hidden');
            }
        });

        // DROPDOWN POR CLICK
        document.querySelectorAll('.dropdown > button').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const dropdown = btn.parentElement;
                dropdown.classList.toggle('show');
            });
        });

        document.addEventListener('click', e => {
            document.querySelectorAll('.dropdown').forEach(dropdown => {
                if(!dropdown.contains(e.target)) dropdown.classList.remove('show');
            });
        });

        // MENÚ HAMBURGUESA MÓVIL
        const menuBtn = document.getElementById('menuBtn');
        const menu = document.getElementById('menu');

        menuBtn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
