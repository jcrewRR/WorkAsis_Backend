<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $fillable = [
        'usuario_id',
        'turno_id',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'horas_trabajadas'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }
}
