<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        User::factory()->create([
            'nombre' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // Crear algunos usuarios de prueba
        User::factory(5)->create();

        // Ejecutar seeders en orden
        $this->call([
            CategoriaSeeder::class,  // Primero categorías
            ProductoSeeder::class,    // Luego productos que dependen de categorías
            PedidoSeeder::class      // Finalmente pedidos que dependen de usuarios y productos
        ]);
    }
}
