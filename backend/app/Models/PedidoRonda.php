<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoRonda extends Model
{
    use HasFactory;

    protected $table = 'pedido_rondas';
    protected $fillable = ['pedido_id', 'numero_ronda', 'creado_en'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function items()
    {
        return $this->hasMany(PedidoItem::class, 'ronda_id');
    }
}
