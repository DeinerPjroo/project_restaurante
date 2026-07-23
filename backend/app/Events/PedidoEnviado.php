<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast as ShouldBroadcastContract;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PedidoEnviado implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $ronda;
    public $estacion;

    public function __construct($ronda)
    {
        $this->ronda = $ronda;
        // determinar estación por agrupación de productos
        $this->estacion = 'cocina';
        if (isset($ronda->items) && count($ronda->items)) {
            $first = $ronda->items[0]->producto ?? null;
            if ($first && isset($first->estacion_impresion)) {
                $this->estacion = $first->estacion_impresion ?? 'cocina';
            }
        }
    }

    public function broadcastOn()
    {
        return new Channel('estacion.' . $this->estacion);
    }

    public function broadcastWith()
    {
        return [
            'ronda' => $this->ronda,
            'estacion' => $this->estacion,
        ];
    }
}
