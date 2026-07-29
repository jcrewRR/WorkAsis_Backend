<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencia', function (Blueprint $table) {
            $table->id();

            // Usuario que registra la asistencia
            $table->unsignedBigInteger('usuario_id');

            // Área donde se registra
            $table->unsignedBigInteger('area_id');

            // Tipo de registro: entrada o salida
            $table->enum('type', ['entrada', 'salida']);

            // Momento exacto del registro
            $table->dateTime('timestamp');

            // Razón opcional (permiso, novedad, etc.)
            $table->text('reason')->nullable();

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
        Schema::dropIfExists('asistencia');
    }
};
