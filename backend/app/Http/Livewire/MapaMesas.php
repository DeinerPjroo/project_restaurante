<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Cuenta;
use App\Models\PedidoRonda;
use Illuminate\Support\Facades\DB;
use App\Events\PedidoActualizado;
use App\Events\CuentaCerrada;
use App\Events\MesaLiberada;
use App\Events\PedidoEnviado;

class MapaMesas extends Component
{
    public $mesas = [];

    protected $listeners = ['refreshMesas' => 'loadMesas'];

    public function mount()
    {
        $this->loadMesas();
    }

    public function loadMesas()
    {
        $this->mesas = Mesa::with(['pedidos' => function ($q) {
            $q->where('estado', 'abierto')->with(['rondas.items.producto']);
        }])->get()->toArray();
    }

    public function abrirMesa($mesaId)
    {
        try {
            $mesa = Mesa::findOrFail($mesaId);
            if ($mesa->estado !== 'libre') {
                $this->dispatchBrowserEvent('notify', ['type' => 'warning', 'message' => 'Mesa no libre']);
                return;
            }

            DB::beginTransaction();

            $pedido = Pedido::create(['mesa_id' => $mesa->id, 'mesero_id' => auth()->id() ?? 1, 'estado' => 'abierto']);

            // crear primera ronda para el pedido (permite agregar ítems inmediatamente)
            $ronda = PedidoRonda::create(['pedido_id' => $pedido->id, 'numero_ronda' => 1]);

            $mesa->update(['estado' => 'ocupada']);

            DB::commit();

            $this->dispatchBrowserEvent('notify', ['type' => 'success', 'message' => 'Mesa abierta y pedido creado (#' . $pedido->id . ')']);
            $this->loadMesas();
            event(new PedidoActualizado($pedido));
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Abrir mesa falló: ' . $e->getMessage());
            $this->dispatchBrowserEvent('notify', ['type' => 'error', 'message' => 'Error al abrir la mesa']);
        }
    }

    public function marcarEntregado($itemId)
    {
        $item = PedidoItem::findOrFail($itemId);
        $item->update(['estado' => 'entregado']);
        event(new PedidoActualizado($item->ronda->pedido));
        $this->loadMesas();
    }

    public function enviarRonda($rondaId)
    {
        $ronda = PedidoRonda::with('items.producto', 'pedido')->findOrFail($rondaId);

        // marcar todos los ítems como enviados para cocina
        foreach ($ronda->items as $item) {
            if ($item->estado === 'pendiente') {
                $item->update(['estado' => 'enviado']);
            }
        }

        // opcional: actualizar estado de ronda
        $ronda->update(['estado' => 'enviado']);

        // emitir evento para impresoras/pantallas
        try {
            event(new PedidoEnviado($ronda));
        } catch (\Exception $e) {
            \Log::warning('Broadcast send failed: ' . $e->getMessage());
        }

        $this->loadMesas();
    }

    public function cerrarCuenta($pedidoId)
    {
        $pedido = Pedido::with('rondas.items')->findOrFail($pedidoId);
        // calcular subtotal simple
        $subtotal = 0;
        foreach ($pedido->rondas as $r) {
            foreach ($r->items as $it) {
                $subtotal += $it->precio_unitario * $it->cantidad;
            }
        }

        $cuenta = Cuenta::create(['pedido_id' => $pedido->id, 'subtotal' => $subtotal, 'propina' => 0, 'descuento' => 0, 'metodo_pago' => 'efectivo']);

        $pedido->update(['estado' => 'cerrado', 'cerrado_en' => now()]);
        $pedido->mesa->update(['estado' => 'libre']);

        event(new CuentaCerrada($cuenta));
        event(new MesaLiberada($pedido->mesa->id));

        $this->loadMesas();
    }

    public function render()
    {
        return view('livewire.mapa-mesas');
    }
}
