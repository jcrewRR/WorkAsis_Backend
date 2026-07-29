<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();

            // Título del reporte (ej: "Reporte de Asistencia Enero")
            $table->string('titulo', 255);

            // Tipo de reporte
            $table->enum('tipo', ['novedades', 'asistencia']);

            // Filtros usados para generar el reporte (JSON)
            $table->json('filtros')->nullable();

            // Snapshot del reporte (columnas + filas en JSON)
            $table->json('snapshot')->nullable();

            // Usuario que generó el reporte
            $table->unsignedBigInteger('usuario_id');

            $table->timestamps();

            // Relación
            $table->foreign('usuario_id')
                  ->references('id')->on('usuarios')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
