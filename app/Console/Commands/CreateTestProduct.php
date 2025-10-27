<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Producto;

class CreateTestProduct extends Command
{
    protected $signature = 'app:create-test-product';
    protected $description = 'Crear un producto de prueba para verificar migraciones';

    public function handle()
    {
        try {
            $p = Producto::create([
                'nombre' => 'Collar para perro',
                'descripcion' => 'Collar ajustable de cuero',
                'stock' => 10,
                'precio' => 25.50,
                'tipo_animal' => 'Perro',
                'imagen' => 'collar.jpg',
                'categoria_id' => 1,
            ]);

            $this->info('Producto creado con id: '.$p->id);
        } catch (\Exception $e) {
            $this->error('ERROR: '.$e->getMessage());
            return 1;
        }

        return 0;
    }
}
