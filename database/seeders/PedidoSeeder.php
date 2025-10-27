<?php

namespace Database\Seeders;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener usuarios y productos para usar en los pedidos
        $usuarios = User::all();
        $productos = Producto::all();

        // Crear varios pedidos de ejemplo
        for ($i = 0; $i < 10; $i++) {
            // Crear el pedido
            $pedido = Pedido::create([
                'user_id' => $usuarios->random()->id,
                'estado' => $this->getRandomEstado(),
                'total' => 0, // Se calculará basado en los productos
                'created_at' => $this->getRandomDate(),
                'updated_at' => Carbon::now()
            ]);

            // Agregar entre 1 y 4 productos aleatorios al pedido
            $productosParaPedido = $productos->random(rand(1, 4));
            $total = 0;

            foreach ($productosParaPedido as $producto) {
                $cantidad = rand(1, 3);
                $precio_unitario = $producto->precio;
                $subtotal = $cantidad * $precio_unitario;
                $total += $subtotal;

                // Agregar producto al pedido con cantidad y precio
                $pedido->productos()->attach($producto->id, [
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio_unitario,
                    'created_at' => $pedido->created_at,
                    'updated_at' => $pedido->updated_at
                ]);
            }

            // Actualizar el total del pedido
            $pedido->update(['total' => $total]);
        }
    }

    private function getRandomEstado(): string
    {
        $estados = ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'];
        return $estados[array_rand($estados)];
    }

    private function getRandomDate(): Carbon
    {
        // Generar fecha aleatoria en los últimos 30 días
        return Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 24))->subMinutes(rand(0, 60));
    }
}
