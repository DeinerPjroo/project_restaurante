<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cuenta;
use App\Models\Pedido;

class CajaController extends Controller
{
    public function index()
    {
        $pedidosAbiertos = Pedido::with(['mesa', 'mesero', 'rondas.items.producto'])->where('estado', 'abierto')->get();
        $cuentas = Cuenta::with(['pedido.mesa', 'cajero'])->latest('created_at')->take(10)->get();

        return view('admin.caja', compact('pedidosAbiertos', 'cuentas'));
    }
}
