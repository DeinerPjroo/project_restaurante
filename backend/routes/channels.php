<?php

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are used
| to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('estacion.{estacion}', function ($user, $estacion) {
    // canales públicos para impresoras/servicio de impresión; sin autorización estricta
    return true;
});

Broadcast::channel('mesas', function ($user) {
    return in_array($user->role, ['cajero', 'admin']);
});

Broadcast::channel('pedidos', function ($user) {
    return in_array($user->role, ['mesero', 'cajero', 'admin']);
});
