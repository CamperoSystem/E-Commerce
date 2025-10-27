<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Compras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-cyan-50 via-white to-cyan-50 min-h-screen p-6">

<div class="max-w-7xl mx-auto">

    <h1 class="text-4xl font-bold text-cyan-700 mb-8 text-center">📄 Historial de Compras</h1>

    @if($compras->count())
        @foreach($compras as $pedido)
            <div class="bg-white shadow-lg rounded-2xl mb-8 p-6 transition transform hover:scale-105">
                <div class="flex flex-col md:flex-row md:justify-between items-start md:items-center mb-4">
                    <h2 class="text-2xl font-semibold text-cyan-700">Pedido #{{ $pedido->id }}</h2>
                    <span class="text-gray-500 mt-2 md:mt-0">{{ $pedido->created_at->format('d/m/Y H:i') }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full table-auto border-collapse">
                        <thead class="bg-cyan-600 text-white rounded-t-lg">
                            <tr>
                                <th class="p-3 text-left">Producto</th>
                                <th class="p-3 text-center">Imagen</th>
                                <th class="p-3 text-center">Cantidad</th>
                                <th class="p-3 text-center">Precio Unitario</th>
                                <th class="p-3 text-center">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedido->productos as $producto)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3 font-medium">{{ $producto->nombre }}</td>
                                <td class="p-3 text-center">
                                    @if($producto->imagen)
                                        <img src="{{ asset('storage/productos/' . $producto->imagen) }}" 
                                             alt="{{ $producto->nombre }}" 
                                             class="w-16 h-16 object-cover rounded-lg mx-auto">
                                    @else
                                        <span class="text-gray-400">Sin imagen</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $producto->pivot->cantidad }}</td>
                                <td class="text-center">{{ $producto->pivot->precio_unitario }} €</td>
                                <td class="text-center font-semibold text-cyan-700">{{ $producto->pivot->cantidad * $producto->pivot->precio_unitario }} €</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex flex-col md:flex-row md:justify-between items-start md:items-center">
                    <p class="text-right text-xl font-bold text-cyan-700">Total: {{ $pedido->total }} €</p>
                    <a href="{{ route('home') }}" 
                       class="mt-3 md:mt-0 inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition font-semibold">
                        ← Volver a la tienda
                    </a>
                </div>
            </div>
        @endforeach
    @else
        <p class="text-gray-500 text-lg text-center mt-12">No has realizado compras aún.</p>
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" 
               class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition font-semibold">
                ← Volver a la tienda
            </a>
        </div>
    @endif
</div>

</body>
</html>
