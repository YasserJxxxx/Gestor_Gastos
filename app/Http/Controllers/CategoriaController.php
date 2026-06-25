<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        // Retorna todas las categorías ordenadas alfabéticamente
        return response()->json([
            'data' => Categoria::orderBy('nombre')->get()
        ], 200);
    }

    public function store(Request $request)
    {
        // Validaciones estrictas
        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:50|unique:categorias,nombre', // No duplicados
            'tipo' => 'required|in:Ingreso,Gasto',
        ]);

        $categoria = Categoria::create($datosValidados);

        return response()->json([
            'message' => 'Categoría creada exitosamente',
            'data' => $categoria
        ], 201);
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);

        // Regla de Negocio SQA: Proteger la integridad de datos
        if ($categoria->transacciones()->count() > 0) {
            return response()->json([
                'message' => 'No se puede eliminar la categoría porque tiene transacciones asociadas.'
            ], 422); // 422 Unprocessable Entity
        }

        $categoria->delete();

        return response()->json([
            'message' => 'Categoría eliminada exitosamente'
        ], 200);
    }
}