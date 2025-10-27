<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrito;
use App\Models\CarritoItem;
use App\Models\Producto;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CarritoController extends Controller
{
    // Agregar producto al carrito
    public function agregar(Request $request, $producto_id)
{
    $user = Auth::user();
    $producto = Producto::findOrFail($producto_id);

    $carrito = Carrito::firstOrCreate(
        ['user_id' => $user->id],
        ['subtotal' => 0, 'impuesto' => 0, 'total' => 0]
    );

    $item = $carrito->items()->where('producto_id', $producto_id)->first();
    if ($item) {
        $item->cantidad += 1;
        $item->subtotal = $item->cantidad * $item->precio_unitario;
        $item->save();
    } else {
        $carrito->items()->create([
            'producto_id' => $producto_id,
            'cantidad' => 1,
            'precio_unitario' => $producto->precio,
            'subtotal' => $producto->precio,
        ]);
    }

    // Recalcular totales
    $carrito->subtotal = $carrito->items->sum('subtotal');
    $carrito->impuesto = $carrito->subtotal * 0.13;
    $carrito->total = $carrito->subtotal + $carrito->impuesto;
    $carrito->save();

    // Contador total de items
    $totalItems = $carrito->items->sum('cantidad');

    // Retornar JSON si es AJAX
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'totalItems' => $totalItems
        ]);
    }

    return redirect()->route('carrito.mostrar')->with('success', 'Producto agregado al carrito.');
}


    // Mostrar carrito
    public function mostrar()
    {
        $carrito = Carrito::with('items.producto')->where('user_id', Auth::id())->first();
        return view('carrito', compact('carrito'));
    }

    // Eliminar producto del carrito
    public function eliminarItem($id)
    {
        $item = CarritoItem::findOrFail($id);
        $carrito = $item->carrito;
        $item->delete();

        // Recalcular totales
        $carrito->subtotal = $carrito->items->sum('subtotal');
        $carrito->impuesto = $carrito->subtotal * 0.13;
        $carrito->total = $carrito->subtotal + $carrito->impuesto;
        $carrito->save();

        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    // Comprar productos del carrito (pago en efectivo)
    public function comprar()
    {
        $user = Auth::user();
        $carrito = Carrito::with('items.producto')->where('user_id', $user->id)->first();

        if (!$carrito || $carrito->items->isEmpty()) {
            return redirect()->back()->with('error', 'Tu carrito está vacío.');
        }

        // Recalcular totales antes de crear el pedido
        $carrito->subtotal = $carrito->items->sum(fn($item) => $item->cantidad * $item->precio_unitario);
        $carrito->impuesto = $carrito->subtotal * 0.13;
        $carrito->total = $carrito->subtotal + $carrito->impuesto;
        $carrito->save();

        DB::beginTransaction();
        try {
            $pedido = Pedido::create([
                'user_id' => $user->id,
                'subtotal' => $carrito->subtotal,
                'impuesto' => $carrito->impuesto,
                'total' => $carrito->total,
                'estado' => 'pendiente',
                'payment_method' => null,
                'payment_status' => null,
                'direccion_envio' => null,
                'ciudad_envio' => null,
                'estado_envio' => null,
                'codigo_postal_envio' => null,
                'pais_envio' => '',
                'numero_tracking' => null,
                'servicio_envio' => null,
                'fecha_envio' => now(),
                'fecha_entrega_estimada' => now()->addDays(5),
            ]);

            foreach ($carrito->items as $item) {
                $pedido->productos()->attach($item->producto_id, [
                    'cantidad' => $item->cantidad,
                    'precio_unitario' => $item->precio_unitario,
                ]);

                // Reducir stock
                $item->producto->decrement('stock', $item->cantidad);
            }

            // Vaciar carrito
            $carrito->items()->delete();
            $carrito->update(['subtotal' => 0, 'impuesto' => 0, 'total' => 0]);

            DB::commit();
            return redirect()->route('carrito.mostrar')->with('success', 'Compra realizada con éxito ✅');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al procesar la compra: ' . $e->getMessage());
        }
    }
    public function historial()
{
    $compras = \App\Models\Pedido::where('user_id', auth()->id())
                 ->with('productos') // <-- aquí
                 ->orderBy('created_at', 'desc')
                 ->get();

    return view('historial', compact('compras'));
}

}
