<?php

namespace Tests\Feature;

use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaccionApiTest extends TestCase
{
    // CRÍTICO: Limpia la base de datos de testing después de cada prueba
    use RefreshDatabase;

    public function test_registro_exitoso_retorna_201()
    {
        $categoria = Categoria::factory()->create(['tipo' => 'Gasto']);

        $response = $this->postJson('/api/transacciones', [
            'tipo' => 'Gasto',
            'monto' => 45.50,
            'fecha' => now()->format('Y-m-d'),
            'nota' => 'Prueba de integración',
            'categoria_id' => $categoria->id,
        ]);

        // Verificamos respuesta HTTP
        $response->assertStatus(201)
                 ->assertJsonPath('message', 'Transacción registrada correctamente');

        // Verificamos que realmente se guardó en MySQL
        $this->assertDatabaseHas('transacciones', [
            'monto' => 45.50,
            'nota' => 'Prueba de integración'
        ]);
    }

    public function test_falla_con_monto_cero_o_negativo_retorna_422()
    {
        $categoria = Categoria::factory()->create(['tipo' => 'Gasto']);

        $response = $this->postJson('/api/transacciones', [
            'tipo' => 'Gasto',
            'monto' => 0, // Límite inferior inválido
            'fecha' => now()->format('Y-m-d'),
            'categoria_id' => $categoria->id,
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['monto']);

        // Verificamos que la BD sigue vacía (protección de integridad)
        $this->assertDatabaseCount('transacciones', 0);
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