<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PedidoRonda;

class CocinaController extends Controller
{
    public function index()
    {
        $rondas = PedidoRonda::with(['pedido.mesa', 'items.producto'])
            ->whereHas('items', fn($q) => $q->where('estado', 'pendiente'))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.cocina', compact('rondas'));
    }
}
