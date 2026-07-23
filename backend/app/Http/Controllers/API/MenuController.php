<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuCategoria;

class MenuController extends Controller
{
    public function categorias()
    {
        $cats = MenuCategoria::with(['productos' => function ($q) {
            $q->where('disponible', true);
        }])->orderBy('orden')->get();
        return response()->json($cats);
    }

    public function productos()
    {
        $productos = \App\Models\MenuProducto::where('disponible', true)->with('categoria')->get();
        return response()->json($productos);
    }
}
