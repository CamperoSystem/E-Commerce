<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        return Pedido::with(['usuario', 'productos'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'total' => 'required|numeric',
            'productos' => 'required|array'
        ]);

        $pedido = Pedido::create([
            'user_id' => $request->user_id,
            'total' => $request->total,
            'estado' => 'pendiente'
        ]);

        foreach ($request->productos as $prod) {
            $pedido->productos()->attach($prod['producto_id'], [
                'cantidad' => $prod['cantidad'],
                'precio_unitario' => $prod['precio_unitario']
            ]);
        }

        return $pedido->load('productos');
    }

    public function update(Request $request, Pedido $pedido)
    {
        $pedido->update($request->only('estado'));
        return $pedido;
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return response()->noContent();
    }
}
