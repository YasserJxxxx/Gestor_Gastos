<?php

namespace App\Http\Controllers;

use App\Models\Transaccion;
use Illuminate\Http\Request;

class TransaccionController extends Controller
{
    public function index(Request $request)
        {
            // 1. Capturamos los parámetros de la URL. 
            // Si no envían nada, usamos el mes y año actual por defecto.
            $mes = $request->query('mes', now()->format('m'));
            $anio = $request->query('anio', now()->format('Y'));

            // 2. Filtramos estrictamente por el mes y año solicitados
            $transacciones = Transaccion::with('categoria')
                                ->whereMonth('fecha', $mes)
                                ->whereYear('fecha', $anio)
                                ->orderBy('fecha', 'desc')
                                ->get();

            // 3. Devolvemos los datos y confirmamos el periodo consultado
            return response()->json([
                'periodo' => "$anio-$mes",
                'data' => $transacciones
            ], 200);
        }

    public function store(Request $request)
    {
        // Validaciones estrictas de Caja Negra
        $datosValidados = $request->validate([
            'tipo' => 'required|in:Ingreso,Gasto',
            'monto' => 'required|numeric|gt:0', // Mayor a cero
            'fecha' => 'required|date|before_or_equal:today', // No fechas futuras
            'nota' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $transaccion = Transaccion::create($datosValidados);

        return response()->json([
            'message' => 'Transacción registrada correctamente',
            'data' => $transaccion
        ], 201); // 201 Created
    }
}