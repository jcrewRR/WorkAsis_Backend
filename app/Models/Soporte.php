<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soporte extends Model
{
    protected $fillable = [
        'usuario_id',
        'categoria',
        'descripcion',
        'estado',
        'fecha',
        'respuesta',
        'fecha_respuesta'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}
