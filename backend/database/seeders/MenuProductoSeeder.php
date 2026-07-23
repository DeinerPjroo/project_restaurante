<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuProducto;
use App\Models\MenuCategoria;

class MenuProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = MenuCategoria::all()->keyBy('nombre');

        $productos = [
            ['nombre' => 'Ensalada César', 'descripcion' => 'Lechuga, croutons, parmesano', 'precio' => 7.50, 'categoria' => 'Entradas', 'disponible' => true, 'estacion_impresion' => 'cocina'],
            ['nombre' => 'Hamburguesa clásica', 'descripcion' => 'Carne 180g, pan brioche', 'precio' => 12.00, 'categoria' => 'Platos Fuertes', 'disponible' => true, 'estacion_impresion' => 'cocina'],
            ['nombre' => 'Coca Cola', 'descripcion' => 'Lata 355ml', 'precio' => 2.50, 'categoria' => 'Bebidas', 'disponible' => true, 'estacion_impresion' => 'barra'],
            ['nombre' => 'Brownie', 'descripcion' => 'Brownie de chocolate con helado', 'precio' => 5.00, 'categoria' => 'Postres', 'disponible' => true, 'estacion_impresion' => 'postres'],
        ];

        foreach ($productos as $p) {
            $cat = $categorias[$p['categoria']] ?? null;
            MenuProducto::create([
                'nombre' => $p['nombre'],
                'descripcion' => $p['descripcion'],
                'precio' => $p['precio'],
                'categoria_id' => $cat ? $cat->id : null,
                'disponible' => $p['disponible'],
                'estacion_impresion' => $p['estacion_impresion'],
            ]);
        }
    }
}
