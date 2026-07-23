<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CuentaCerrada implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cuenta;

    public function __construct($cuenta)
    {
        $this->cuenta = $cuenta;
    }

    public function broadcastOn()
    {
        return new Channel('cuentas');
    }

    public function broadcastWith()
    {
        return ['cuenta' => $this->cuenta];
    }
}
