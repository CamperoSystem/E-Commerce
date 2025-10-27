<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-cyan-50 via-white to-cyan-50 min-h-screen p-6">

<div class="max-w-6xl mx-auto">

    {{-- Título --}}
    <h1 class="text-4xl font-bold mb-8 text-center text-cyan-700">🛒 Tu Carrito de Compras</h1>

    {{-- Mensajes dinámicos --}}
    <div id="alerts" class="mb-6"></div>

    @if($carrito && $carrito->items->count())
        {{-- Tabla de productos --}}
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-6 overflow-x-auto">
            <table class="w-full table-auto border-collapse">
                <thead class="bg-cyan-600 text-white rounded-t-lg">
                    <tr>
                        <th class="p-3 text-left">Producto</th>
                        <th class="p-3 text-center">Imagen</th>
                        <th class="p-3 text-center">Stock</th>
                        <th class="p-3 text-center">Cantidad</th>
                        <th class="p-3 text-center">Precio</th>
                        <th class="p-3 text-center">Subtotal</th>
                        <th class="p-3 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carrito->items as $item)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-3 font-semibold">{{ $item->producto->nombre }}</td>
                            <td class="p-3 text-center">
                                @if($item->producto->imagen)
                                    <img src="{{ asset('storage/productos/' . $item->producto->imagen) }}" 
     alt="{{ $item->producto->nombre }}" 
     class="w-20 h-20 object-cover rounded-lg mx-auto">

                                @else
                                    <span class="text-gray-400">Sin imagen</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->producto->stock }}</td>
                            <td class="text-center">{{ $item->cantidad }}</td>
                            <td class="text-center font-medium">{{ $item->precio_unitario }} €</td>
                            <td class="text-center font-semibold text-cyan-600">{{ $item->subtotal }} €</td>
                            <td class="text-center">
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition font-semibold" 
                                        onclick="eliminarItem({{ $item->id }})">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Resumen del carrito y acciones --}}
        <div class="bg-white p-6 rounded-2xl shadow-xl max-w-md ml-auto mb-6">
            <h2 class="text-2xl font-bold mb-4 text-cyan-700">Resumen del Carrito</h2>
            <div class="space-y-2 mb-4">
                <p class="flex justify-between"><span>Subtotal:</span> <span class="font-semibold">{{ $carrito->subtotal }} €</span></p>
                <p class="flex justify-between"><span>Impuesto (13%):</span> <span class="font-semibold">{{ $carrito->impuesto }} €</span></p>
                <p class="flex justify-between text-lg text-cyan-700 font-bold">Total: <span>{{ $carrito->total }} €</span></p>
            </div>

            {{-- Botones --}}
            <div class="flex flex-col md:flex-row gap-3 mb-3">
                <form action="{{ route('carrito.comprar') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition font-semibold">
                        Comprar 🛍️
                    </button>
                </form>
                <a href="{{ route('paypal.pagar') }}" class="w-full text-center bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition font-semibold">
                    Pagar con PayPal 💳
                </a>
            </div>

            {{-- Historial --}}
            <a href="{{ route('compras.historial') }}" class="block text-center bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition font-semibold mb-3">
                Ver Compras Realizadas 📄
            </a>

            {{-- Volver a la tienda --}}
            <a href="{{ route('home') }}" class="block text-center bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition font-semibold">
                ← Volver a la tienda
            </a>
        </div>
    @else
        <p class="text-gray-500 text-lg text-center mt-8">No tienes productos en el carrito.</p>
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition font-semibold">
                ← Volver a la tienda
            </a>
        </div>
    @endif
</div>

<script>
    // Función para eliminar un producto del carrito con AJAX
    async function eliminarItem(itemId) {
        try {
            const response = await fetch(`/carrito/eliminar/${itemId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            if(!response.ok) throw new Error('No se pudo eliminar el producto');

            const data = await response.json();

            mostrarAlerta(data.success ? data.message : 'Error al eliminar', data.success ? 'success' : 'error');

            if(data.success) setTimeout(() => location.reload(), 1000);
        } catch(err) {
            mostrarAlerta(err.message, 'error');
        }
    }

    // Mostrar alertas dinámicas
    function mostrarAlerta(mensaje, tipo='success') {
        const alertDiv = document.getElementById('alerts');
        let clases = '';
        if(tipo === 'success'){
            clases = 'bg-green-100 border border-green-400 text-green-700';
        } else {
            clases = 'bg-red-100 border border-red-400 text-red-700';
        }
        alertDiv.innerHTML = `<div class="${clases} px-4 py-3 rounded mb-4 transition-all">${mensaje}</div>`;
        setTimeout(() => alertDiv.innerHTML = '', 4000);
    }

    // Mostrar mensajes de sesión si existen
    @if(session('success'))
        mostrarAlerta("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        mostrarAlerta("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>
