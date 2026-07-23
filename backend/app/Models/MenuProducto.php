<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuProducto extends Model
{
    use HasFactory;

    protected $table = 'menu_productos';
    protected $fillable = ['nombre', 'descripcion', 'precio', 'categoria_id', 'disponible', 'imagen_url', 'tiempo_preparacion', 'estacion_impresion'];

    public function categoria()
    {
        return $this->belongsTo(MenuCategoria::class, 'categoria_id');
    }

    public function modificadores()
    {
        return $this->hasMany(Modificador::class, 'producto_id');
    }
}
