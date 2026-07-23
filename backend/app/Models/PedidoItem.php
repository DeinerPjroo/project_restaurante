<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoItem extends Model
{
    use HasFactory;

    protected $table = 'pedido_items';
    protected $fillable = ['ronda_id', 'producto_id', 'cantidad', 'notas', 'precio_unitario', 'estado'];

    public function ronda()
    {
        return $this->belongsTo(PedidoRonda::class, 'ronda_id');
    }

    public function producto()
    {
        return $this->belongsTo(MenuProducto::class, 'producto_id');
    }

    public function modificadores()
    {
        return $this->hasMany(ItemModificador::class, 'pedido_item_id');
    }
}
