<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HealthController extends Controller
{
    public function ping()
    {
        // Retornamos un JSON simple con código HTTP 200 (OK)
        return response()->json([
            'status' => 'success',
            'message' => 'API del Gestor de Gastos funcionando al 100%',
            'timestamp' => now()->toDateTimeString()
        ], 200);
    }
}