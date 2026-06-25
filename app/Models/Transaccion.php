<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model
{
    use HasFactory;

    // Por convención, Laravel busca la tabla en plural. Lo forzamos para evitar errores de idioma.
    protected $table = 'transacciones';

    // Campos permitidos para inserción masiva
    protected $fillable = ['tipo', 'monto', 'fecha', 'nota', 'categoria_id'];

    // Una transacción pertenece a una sola categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}