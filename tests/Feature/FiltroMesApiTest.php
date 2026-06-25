<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Transaccion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiltroMesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_aislamiento_temporal_solo_devuelve_mes_solicitado()
    {
        $categoria = Categoria::factory()->create();

        // 1. Precondición: Creamos una transacción en el mes pasado (Mayo)
        Transaccion::factory()->create([
            'monto' => 100,
            'fecha' => '2026-05-15',
            'categoria_id' => $categoria->id
        ]);

        // 2. Creamos una transacción en el mes actual (Junio)
        Transaccion::factory()->create([
            'monto' => 50,
            'fecha' => '2026-06-18', 
            'categoria_id' => $categoria->id
        ]);

        // 3. Ejecución: Consultamos la API forzando el filtro al mes de Junio
        $response = $this->getJson('/api/transacciones?mes=06&anio=2026');

        // 4. Verificación: La API debe ignorar los 100 de Mayo y traer solo 1 registro (el de Junio)
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.monto', 50);
    }
}