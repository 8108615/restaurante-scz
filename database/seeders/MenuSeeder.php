<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $parrilla = Categoria::firstOrCreate(
            ['nombre' => 'Carnes a la Parrilla'],
            ['icono' => 'fas fa-fire', 'descripcion' => 'Cortes seleccionados a las brasas', 'estado' => true]
        );

        $tipicos = Categoria::firstOrCreate(
            ['nombre' => 'Platos Típicos SCZ'],
            ['icono' => 'fas fa-utensils', 'descripcion' => 'Sabor tradicional camba', 'estado' => true]
        );

        $bebidas = Categoria::firstOrCreate(
            ['nombre' => 'Bebidas y Refrescos'],
            ['icono' => 'fas fa-glass-cheers', 'descripcion' => 'Jugos naturales, gaseosas y refrescos típicos', 'estado' => true]
        );

        Producto::firstOrCreate(
            ['nombre' => 'Bife Chorizo (350g)'],
            [
                'categoria_id'   => $parrilla->id,
                'precio'         => 85.00,
                'descripcion'    => 'Acompañado de arroz con queso, yuca frita y ensalada.',
                'disponible'     => true,
                'controla_stock' => false,
            ]
        );

        Producto::firstOrCreate(
            ['nombre' => 'Majadito de Charque Batido'],
            [
                'categoria_id'   => $tipicos->id,
                'precio'         => 45.00,
                'descripcion'    => 'Con huevo frito, plátano maduro frito y ensalada fresca.',
                'disponible'     => true,
                'controla_stock' => false,
            ]
        );

        Producto::firstOrCreate(
            ['nombre' => 'Keperí al Horno'],
            [
                'categoria_id'   => $tipicos->id,
                'precio'         => 55.00,
                'descripcion'    => 'Porción jugosa de keperí con arroz con queso y yuca.',
                'disponible'     => true,
                'controla_stock' => false,
            ]
        );

        Producto::firstOrCreate(
            ['nombre' => 'Jarra de Mocochinchi (1.5 L)'],
            [
                'categoria_id'   => $bebidas->id,
                'precio'         => 25.00,
                'descripcion'    => 'Refresco tradicional bien frío con canela y clavo.',
                'disponible'     => true,
                'controla_stock' => true,
                'stock_actual'   => 25,
                'stock_minimo'   => 5,
            ]
        );
    }
}
