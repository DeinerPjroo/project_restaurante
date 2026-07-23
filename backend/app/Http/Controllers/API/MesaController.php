<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mesa;
use App\Models\Pedido;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::all();
        return response()->json($mesas);
    }

    public function abrir(Request $request, $mesaId)
    {
        $mesa = Mesa::findOrFail($mesaId);
        if ($mesa->estado !== 'libre') {
            return response()->json(['message' => 'Mesa no disponible'], 422);
        }

        $pedido = Pedido::create([
            'mesa_id' => $mesa->id,
            'mesero_id' => $request->user()->id,
            'estado' => 'abierto',
        ]);

        $mesa->update(['estado' => 'ocupada']);

        return response()->json($pedido, 201);
    }
}
