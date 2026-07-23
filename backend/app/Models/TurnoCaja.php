<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TurnoCaja extends Model
{
    use HasFactory;

    protected $table = 'turnos_caja';
    protected $fillable = ['cajero_id', 'base_inicial', 'total_esperado', 'total_contado', 'diferencia', 'observaciones', 'apertura_en', 'cierre_en'];

    public function cajero()
    {
        return $this->belongsTo(User::class, 'cajero_id');
    }
}
