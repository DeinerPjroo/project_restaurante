<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuCategoria;

class MenuCategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            ['nombre' => 'Entradas', 'orden' => 1, 'estacion_impresion' => 'cocina'],
            ['nombre' => 'Platos Fuertes', 'orden' => 2, 'estacion_impresion' => 'cocina'],
            ['nombre' => 'Bebidas', 'orden' => 3, 'estacion_impresion' => 'barra'],
            ['nombre' => 'Postres', 'orden' => 4, 'estacion_impresion' => 'postres'],
        ];

        foreach ($cats as $c) {
            MenuCategoria::create($c);
        }
    }
}
