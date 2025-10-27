@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">

    {{-- Carrusel principal --}}
    <div class="relative w-full h-64 md:h-96 mb-10 overflow-hidden rounded-2xl shadow-lg">
        <div class="carousel flex transition-transform duration-700" id="mainCarousel">
            <img src="{{ asset('images/banner2.jpeg') }}" class="w-full object-cover" alt="Banner 1">
            <img src="{{ asset('images/banner1.jpeg') }}" class="w-full object-cover" alt="Banner 2">
            <img src="{{ asset('images/banner4.jpeg') }}" class="w-full object-cover" alt="Banner 3">
        </div>
        <button id="prevSlide" class="absolute left-3 top-1/2 -translate-y-1/2 bg-cyan-600 text-white p-3 rounded-full shadow hover:bg-cyan-700">&#10094;</button>
        <button id="nextSlide" class="absolute right-3 top-1/2 -translate-y-1/2 bg-cyan-600 text-white p-3 rounded-full shadow hover:bg-cyan-700">&#10095;</button>
    </div>

    {{-- PRODUCTOS --}}
    <h2 class="text-3xl font-bold mb-6 text-gray-800 border-b-2 border-cyan-400 pb-2">
        Nuestra Tienda
    </h2>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        @forelse($productos as $producto)
        <div class="bg-white p-4 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:scale-[1.03] duration-300 border border-gray-100 flex flex-col">
            @if($producto->imagen)
            <img src="{{ asset('storage/productos/' . $producto->imagen) }}" 
                 alt="{{ $producto->nombre }}"
                 class="w-full h-40 object-cover rounded-lg mb-3 border border-gray-100">
            @else
            <div class="w-full h-40 flex items-center justify-center bg-gray-100 rounded-lg mb-3 text-gray-400">
                Sin Imagen
            </div>
            @endif

            <h3 class="text-xl font-bold text-gray-900 line-clamp-1">{{ $producto->nombre }}</h3>
            <p class="text-gray-600 mb-1 text-sm line-clamp-2">{{ $producto->descripcion }}</p>
            <div class="flex justify-between items-center text-sm mb-2">
                <p class="text-gray-500">Animal: {{ $producto->tipo_animal }}</p>
                <p class="text-gray-500">Stock: {{ $producto->stock }}</p>
            </div>
            <p class="text-cyan-600 font-extrabold text-2xl mb-3 mt-2">€{{ number_format($producto->precio, 2) }}</p>

            @auth
            {{-- Botón para agregar al carrito --}}
            <button 
                class="add-to-cart mt-auto bg-cyan-500 hover:bg-cyan-600 text-white font-semibold px-4 py-2 rounded" 
                data-id="{{ $producto->id }}">
                Agregar al carrito
            </button>
            @else
            <a href="{{ route('login') }}" class="mt-auto block">
                <p class="text-orange-600 font-medium text-center py-2 border border-orange-300 bg-orange-100 rounded-xl transition hover:bg-orange-200">
                    Inicia sesión para comprar
                </p>
            </a>
            @endauth
        </div>
        @empty
        <p class="col-span-full text-center text-gray-500 py-10">No hay productos disponibles.</p>
        @endforelse
    </div>

    {{-- Carrusel de marcas --}}
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Marcas Destacadas</h2>
    <div class="flex overflow-x-auto space-x-6 py-4 mb-10 scrollbar-hide">
        <img src="{{ asset('images/marcas/pedigree.png') }}" class="h-20 object-contain" alt="Pedigree">
        <img src="{{ asset('images/marcas/whiskas.png') }}" class="h-20 object-contain" alt="Whiskas">
        <img src="{{ asset('images/marcas/purina.png') }}" class="h-20 object-contain" alt="Purina">
        <img src="{{ asset('images/marcas/felix.png') }}" class="h-20 object-contain" alt="Felix">
        <img src="{{ asset('images/marcas/royalcanin.png') }}" class="h-20 object-contain" alt="Royal Canin">
         <img src="{{ asset('images/marcas/huesitos.png') }}" class="h-20 object-contain" alt="Royal Canin">
    </div>

    {{-- Sobre Nosotros --}}
    <section class="bg-white p-6 rounded-2xl shadow-md mb-10">
        <h2 class="text-3xl font-bold text-cyan-600 mb-4 text-center">Sobre Nosotros</h2>
        <p class="text-gray-700 leading-relaxed text-center max-w-3xl mx-auto">
            En <span class="font-semibold text-cyan-600">PetShop</span> nos dedicamos a ofrecer productos de la mejor calidad para que tus mascotas vivan felices y saludables.
        </p>
        <div class="text-center mt-6">
            <a href="{{ route('register') }}" class="bg-cyan-500 hover:bg-cyan-600 text-white font-semibold px-6 py-3 rounded-full transition shadow-lg">
                Únete a nuestra familia
            </a>
        </div>
    </section>
</div>

{{-- Scripts --}}
<script>
    // Carrusel
    let index = 0;
    const slides = document.querySelectorAll('#mainCarousel img');
    const total = slides.length;
    document.getElementById('nextSlide').addEventListener('click', () => moveSlide(1));
    document.getElementById('prevSlide').addEventListener('click', () => moveSlide(-1));
    function moveSlide(dir) {
        index = (index + dir + total) % total;
        document.getElementById('mainCarousel').style.transform = `translateX(-${index * 100}%)`;
    }
    setInterval(() => moveSlide(1), 5000);

    // Contador del carrito
    function updateCartCount(count) {
        document.getElementById('cartCount').textContent = count;
    }

    // AJAX para agregar al carrito
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const response = await fetch(`/carrito/agregar/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            if(response.ok){
                const data = await response.json();
                if(data.success){
                    updateCartCount(data.totalItems); // actualizar contador
                    alert('Producto agregado al carrito ✅');
                }
            }
        });
    });
</script>
@endsection
