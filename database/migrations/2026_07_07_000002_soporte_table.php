<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soporte_mensajes', function (Blueprint $table) {
            $table->id();

            // Tipo de mensaje enviado desde el frontend
            $table->enum('tipo', ['recomendacion', 'queja', 'reclamo', 'soporte']);

            // Contenido del mensaje
            $table->text('mensaje');

            // Correo opcional (si el usuario no está logueado)
            $table->string('correo', 150)->nullable();

            // Usuario opcional (si está logueado)
            $table->unsignedBigInteger('usuario_id')->nullable();

            $table->timestamps();

            // Relación opcional
            $table->foreign('usuario_id')
                  ->references('id')->on('usuarios')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soporte_mensajes');
    }
};
