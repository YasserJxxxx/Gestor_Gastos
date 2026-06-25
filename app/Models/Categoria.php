<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // Campos permitidos para inserción masiva
    protected $fillable = ['nombre', 'tipo'];

    // Una categoría tiene muchas transacciones
    public function transacciones()
    {
        return $this->hasMany(Transaccion::class);
    }
}