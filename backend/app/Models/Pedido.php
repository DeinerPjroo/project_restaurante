<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';
    protected $fillable = ['mesa_id', 'mesero_id', 'estado', 'creado_en', 'cerrado_en'];
    public $timestamps = true;

    public function mesa()
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }

    public function mesero()
    {
        return $this->belongsTo(User::class, 'mesero_id');
    }

    public function rondas()
    {
        return $this->hasMany(PedidoRonda::class, 'pedido_id');
    }

    public function cuenta()
    {
        return $this->hasOne(Cuenta::class, 'pedido_id');
    }
}
