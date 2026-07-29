<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 100);
            $table->string('apellido', 100);

            $table->string('documento', 50)->unique();
            $table->string('correo', 150)->unique();

            $table->string('telefono', 50)->nullable();
            $table->string('direccion', 150)->nullable();

            $table->string('genero', 20)->nullable();

            $table->enum('rol', ['Administrador', 'Supervisor', 'Operario'])
                  ->default('Operario');

            $table->unsignedBigInteger('area_id')->nullable();

            $table->string('password');
            $table->boolean('debe_cambiar_password')->default(false);

            $table->enum('estado', ['activo', 'inactivo'])->default('activo');

            $table->string('photo')->nullable();

            $table->timestamps();

            // FK hacia áreas (se crea después)
            $table->foreign('area_id')->references('id')->on('areas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
