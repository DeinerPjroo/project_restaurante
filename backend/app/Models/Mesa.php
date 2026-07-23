<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    use HasFactory;

    protected $table = 'mesas';
    protected $fillable = ['numero', 'zona', 'capacidad', 'estado'];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'mesa_id');
    }
}
