<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modificador extends Model
{
    use HasFactory;

    protected $table = 'modificadores';
    protected $fillable = ['producto_id', 'nombre', 'precio_extra'];

    public function producto()
    {
        return $this->belongsTo(MenuProducto::class, 'producto_id');
    }
}
