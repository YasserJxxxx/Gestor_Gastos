<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            // CA3.1: Límite de 50 caracteres para el nombre
            $table->string('nombre', 50);
            // CA3.2: Solo puede ser Ingreso o Gasto
            $table->enum('tipo', ['Ingreso', 'Gasto']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};