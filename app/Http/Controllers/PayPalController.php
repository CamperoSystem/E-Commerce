<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Carrito;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PayPalController extends Controller
{
    // Iniciar pago con PayPal
    public function pagar()
    {
        $user = Auth::user();
        $carrito = Carrito::with('items.producto')->where('user_id', $user->id)->first();

        if (!$carrito || $carrito->items->isEmpty()) {
            return redirect()->route('carrito.mostrar')->with('error', 'Tu carrito está vacío.');
        }

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($carrito->total, 2, '.', ''),
                    ]
                ]
            ],
            "application_context" => [
                "return_url" => route('paypal.exito'),
                "cancel_url" => route('paypal.cancelar'),
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    session(['paypal_order_id' => $response['id']]);
                    return redirect()->away($link['href']);
                }
            }
        }

        return redirect()->route('carrito.mostrar')->with('error', 'No se pudo iniciar el pago con PayPal.');
    }

    // Pago exitoso
    public function exito(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
            $user = Auth::user();
            $carrito = Carrito::with('items.producto')->where('user_id', $user->id)->first();

            if ($carrito && $carrito->items->count() > 0) {
                // Recalcular totales
                $carrito->subtotal = $carrito->items->sum(function($item) {
                    return $item->cantidad * $item->precio_unitario;
                });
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
                        'estado' => 'pagado',
                        'payment_method' => 'paypal',
                        'payment_status' => 'completado',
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

                        $item->producto->decrement('stock', $item->cantidad);
                    }

                    $carrito->items()->delete();
                    $carrito->update(['subtotal' => 0, 'impuesto' => 0, 'total' => 0]);

                    DB::commit();
                    return redirect()->route('carrito.mostrar')->with('success', 'Pago realizado con éxito ✅');

                } catch (\Exception $e) {
                    DB::rollBack();
                    return redirect()->route('carrito.mostrar')->with('error', 'Error al guardar el pedido: ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('carrito.mostrar')->with('error', 'El pago no se completó correctamente.');
    }

    // Pago cancelado
    public function cancelar()
    {
        return redirect()->route('carrito.mostrar')->with('error', 'Has cancelado el pago.');
    }
}
