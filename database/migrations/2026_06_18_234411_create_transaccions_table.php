<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transacciones', function (Blueprint $table) {
            $table->id();
            // CA1.1: Clasificación estricta
            $table->enum('tipo', ['Ingreso', 'Gasto']);
            // CA1.2: Decimal con 10 dígitos totales y 2 decimales
            $table->decimal('monto', 10, 2);
            // CA1.3: Fecha de la transacción
            $table->date('fecha');
            // Nota opcional
            $table->string('nota')->nullable();
            
            // Relación con categorías (CA4.2: Protección de datos con 'restrict')
            // Impide borrar una categoría si ya tiene transacciones
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('restrict');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transacciones');
    }
};