<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemModificador extends Model
{
    use HasFactory;

    protected $table = 'item_modificadores';
    protected $fillable = ['pedido_item_id', 'modificador_id'];

    public function pedidoItem()
    {
        return $this->belongsTo(PedidoItem::class, 'pedido_item_id');
    }

    public function modificador()
    {
        return $this->belongsTo(Modificador::class, 'modificador_id');
    }
}
