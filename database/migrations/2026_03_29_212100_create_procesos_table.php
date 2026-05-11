<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procesos', function (Blueprint $table) {
            $table->id('id_proceso');
            $table->string('codigo', 30)->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->unsignedTinyInteger('progreso')->default(0);
            $table->enum('estado', ['pendiente', 'activo', 'completado', 'pausado'])->default('pendiente');
            $table->string('area', 100)->nullable();
            $table->string('sucursal', 100)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->timestamp('fecha_registro')->nullable();

            $table->foreign('usuario_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procesos');
    }
};
