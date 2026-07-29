<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('novedades', function (Blueprint $table) {
            $table->id();

            // Usuario que reporta la novedad
            $table->unsignedBigInteger('usuario_id');

            // Área donde ocurre la novedad
            $table->unsignedBigInteger('area_id');

            // Tipo de novedad
            $table->enum('tipo', ['permiso', 'incapacidad', 'otro']);

            // Descripción detallada
            $table->text('descripcion');

            // Estado del proceso
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])
                  ->default('pendiente');

            // Fecha de la novedad
            $table->date('fecha');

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
        Schema::dropIfExists('novedades');
    }
};
