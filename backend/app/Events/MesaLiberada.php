<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MesaLiberada implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $mesaId;

    public function __construct($mesaId)
    {
        $this->mesaId = $mesaId;
    }

    public function broadcastOn()
    {
        return new Channel('mesas');
    }

    public function broadcastWith()
    {
        return ['mesa_id' => $this->mesaId];
    }
}
