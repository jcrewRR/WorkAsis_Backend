<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turnos', function (Blueprint $table) {
            $table->id();

            // Usuario asignado al turno
            $table->unsignedBigInteger('usuario_id');

            // Área donde trabaja ese turno
            $table->unsignedBigInteger('area_id');

            // Fecha del turno
            $table->date('fecha');

            // Horario del turno
            $table->time('hora_inicio');
            $table->time('hora_fin');

            $table->timestamps();

            // Relaciones
            $table->foreign('usuario_id')
                  ->references('id')->on('usuarios')
                  ->cascadeOnDelete();

            $table->foreign('area_id')
                  ->references('id')->on('areas')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos');
    }
};

