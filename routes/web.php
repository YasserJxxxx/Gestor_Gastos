<?php

use Illuminate\Support\Facades\Route;
use App\Models\Categoria;

Route::get('/', function () {
    // Si no hay categorías, creamos un par por defecto para que la UI no esté vacía
    if(Categoria::count() == 0) {
        Categoria::create(['nombre' => 'Salario', 'tipo' => 'Ingreso']);
        Categoria::create(['nombre' => 'Alimentación', 'tipo' => 'Gasto']);
    }
    
    $categorias = Categoria::all();
    // Si llamaste a tu archivo gastos.blade.php, cambia 'welcome' por 'gastos'
    return view('gastos', compact('categorias')); 
});

Route::get('/categorias', function () {
    return view('categorias');
});