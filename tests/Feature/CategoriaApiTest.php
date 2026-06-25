<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Transaccion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_categoria_exitosamente_retorna_201()
    {
        $response = $this->postJson('/api/categorias', [
            'nombre' => 'Educación',
            'tipo' => 'Gasto'
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('message', 'Categoría creada exitosamente');

        $this->assertDatabaseHas('categorias', ['nombre' => 'Educación']);
    }

    public function test_rechaza_eliminar_categoria_con_transacciones_asociadas()
    {
        // 1. Precondición: Creamos una categoría y le asociamos una transacción
        $categoria = Categoria::factory()->create();
        Transaccion::factory()->create([
            'categoria_id' => $categoria->id
        ]);

        // 2. Ejecución: Intentamos borrarla por la API
        $response = $this->deleteJson('/api/categorias/' . $categoria->id);

        // 3. Verificación: Debe devolver error 422 y el mensaje correcto
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'No se puede eliminar la categoría porque tiene transacciones asociadas.');

        // Verificamos que la categoría sigue existiendo en la base de datos
        $this->assertDatabaseHas('categorias', ['id' => $categoria->id]);
    }

    public function test_falla_al_crear_categoria_duplicada()
    {
        // 1. Precondición: Ya existe una categoría registrada
        Categoria::factory()->create([
            'nombre' => 'Pesca',
            'tipo' => 'Gasto'
        ]);

        // 2. Ejecución: Intentamos registrar exactamente el mismo nombre
        $response = $this->postJson('/api/categorias', [
            'nombre' => 'Pesca',
            'tipo' => 'Gasto'
        ]);

        // 3. Verificación: Debe fallar indicando que el nombre ya está en uso
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nombre']);

        // Verificamos que en la BD solo exista una (la original)
        $this->assertDatabaseCount('categorias', 1);
    }
}