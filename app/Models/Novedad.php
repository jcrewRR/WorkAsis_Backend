<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Novedad extends Model
{
    protected $fillable = [
        'usuario_id',
        'tipo',
        'descripcion',
        'fecha'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}
