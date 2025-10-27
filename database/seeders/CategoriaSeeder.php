<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Alimentos'],
            ['nombre' => 'Accesorios'],
            ['nombre' => 'Juguetes'],
            ['nombre' => 'Higiene y Limpieza'],
            ['nombre' => 'Camas y Muebles'],
            ['nombre' => 'Salud y Bienestar'],
            ['nombre' => 'Paseo y Transporte'],
            ['nombre' => 'Ropa y Moda']
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
