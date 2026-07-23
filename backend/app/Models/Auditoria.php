<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    use HasFactory;

    protected $table = 'auditoria';
    protected $fillable = ['usuario_id', 'accion', 'entidad_afectada', 'entidad_id', 'detalle', 'creado_en'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
