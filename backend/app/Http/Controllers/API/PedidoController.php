<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoRonda;
use App\Models\PedidoItem;

class PedidoController extends Controller
{
    public function agregarItem(Request $request, $pedidoId)
    {
        $pedido = Pedido::findOrFail($pedidoId);
        $request->validate([
            'ronda_id' => 'nullable|exists:pedido_rondas,id',
            'producto_id' => 'required|exists:menu_productos,id',
            'cantidad' => 'required|integer|min:1',
            'notas' => 'nullable|string',
        ]);

        $rondaId = $request->ronda_id;
        if (! $rondaId) {
            // crear nueva ronda con número incremental
            $numero = $pedido->rondas()->count() + 1;
            $ronda = PedidoRonda::create(['pedido_id' => $pedido->id, 'numero_ronda' => $numero]);
            $rondaId = $ronda->id;
        }

        $producto = \App\Models\MenuProducto::findOrFail($request->producto_id);

        $item = PedidoItem::create([
            'ronda_id' => $rondaId,
            'producto_id' => $producto->id,
            'cantidad' => $request->cantidad,
            'notas' => $request->notas,
            'precio_unitario' => $producto->precio,
            'estado' => 'pendiente',
        ]);

        return response()->json($item, 201);
    }

    public function enviarRonda(Request $request, $pedidoId)
    {
        $pedido = Pedido::findOrFail($pedidoId);
        $request->validate(['ronda_id' => 'required|exists:pedido_rondas,id']);
        $ronda = PedidoRonda::with('items.producto')->findOrFail($request->ronda_id);

        // Broadcast event to Reverb/Pusher channels so clients and printers receive it
        try {
            event(new \App\Events\PedidoEnviado($ronda));
        } catch (\Exception $e) {
            // no bloquear el flujo si broadcasting no está configurado
            \Log::warning('Broadcast failed: ' . $e->getMessage());
        }

        return response()->json(['ronda' => $ronda]);
    }
}
