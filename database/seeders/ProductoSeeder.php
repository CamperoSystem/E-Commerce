<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // Alimentos (categoria_id: 1)
            [
                'nombre' => 'Pienso Premium para Perros',
                'descripcion' => 'Alimento completo para perros adultos con proteínas de alta calidad',
                'precio' => 45.99,
                'stock' => 100,
                'tipo_animal' => 'Perro',
                'imagen' => 'pienso-perro.jpg',
                'categoria_id' => 1
            ],
            [
                'nombre' => 'Comida Húmeda para Gatos',
                'descripcion' => 'Alimento húmedo con trozos de pescado en salsa',
                'precio' => 2.99,
                'stock' => 200,
                'tipo_animal' => 'Gato',
                'imagen' => 'comida-gato.jpg',
                'categoria_id' => 1
            ],

            // Accesorios (categoria_id: 2)
            [
                'nombre' => 'Collar Ajustable Reflectante',
                'descripcion' => 'Collar para perros con material reflectante para paseos nocturnos',
                'precio' => 15.99,
                'stock' => 50,
                'tipo_animal' => 'Perro',
                'imagen' => 'collar-reflectante.jpg',
                'categoria_id' => 2
            ],
            [
                'nombre' => 'Arenero Automático',
                'descripcion' => 'Arenero autolimpiable para gatos con control de olores',
                'precio' => 129.99,
                'stock' => 30,
                'tipo_animal' => 'Gato',
                'imagen' => 'arenero-auto.jpg',
                'categoria_id' => 2
            ],

            // Juguetes (categoria_id: 3)
            [
                'nombre' => 'Pelota Interactiva',
                'descripcion' => 'Pelota dispensadora de premios para perros',
                'precio' => 12.99,
                'stock' => 75,
                'tipo_animal' => 'Perro',
                'imagen' => 'pelota-interactiva.jpg',
                'categoria_id' => 3
            ],
            [
                'nombre' => 'Ratón de Juguete Electrónico',
                'descripcion' => 'Ratón con movimiento automático para gatos',
                'precio' => 19.99,
                'stock' => 60,
                'tipo_animal' => 'Gato',
                'imagen' => 'raton-electronico.jpg',
                'categoria_id' => 3
            ],

            // Higiene y Limpieza (categoria_id: 4)
            [
                'nombre' => 'Champú Antipulgas',
                'descripcion' => 'Champú natural con protección contra pulgas',
                'precio' => 18.50,
                'stock' => 80,
                'tipo_animal' => 'Perro',
                'imagen' => 'champu-antipulgas.jpg',
                'categoria_id' => 4
            ],
            [
                'nombre' => 'Arena para Gatos Premium',
                'descripcion' => 'Arena aglomerante con control de olores',
                'precio' => 22.99,
                'stock' => 150,
                'tipo_animal' => 'Gato',
                'imagen' => 'arena-premium.jpg',
                'categoria_id' => 4
            ],

            // Camas y Muebles (categoria_id: 5)
            [
                'nombre' => 'Cama Ortopédica Grande',
                'descripcion' => 'Cama con espuma viscoelástica para perros grandes',
                'precio' => 89.99,
                'stock' => 25,
                'tipo_animal' => 'Perro',
                'imagen' => 'cama-ortopedica.jpg',
                'categoria_id' => 5
            ],
            [
                'nombre' => 'Árbol para Gatos Multinivel',
                'descripcion' => 'Centro de actividades con rascadores y plataformas',
                'precio' => 159.99,
                'stock' => 20,
                'tipo_animal' => 'Gato',
                'imagen' => 'arbol-gatos.jpg',
                'categoria_id' => 5
            ]
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
