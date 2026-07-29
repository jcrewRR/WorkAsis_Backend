<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomina', function (Blueprint $table) {
            $table->id();

            // Usuario al que pertenece la nómina
            $table->unsignedBigInteger('usuario_id');

            // Periodo de pago
            $table->integer('mes');   // 1 a 12
            $table->integer('año');   // 2024, 2025, etc.

            // Datos calculados
            $table->integer('horas_trabajadas')->default(0);
            $table->decimal('valor_hora', 10, 2)->default(0);
            $table->decimal('total_pagar', 12, 2)->default(0);

            $table->timestamps();

            // Relaciones
            $table->foreign('usuario_id')
                  ->references('id')->on('usuarios')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomina');
    }
};
