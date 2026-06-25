<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;

class TransaccionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tipo' => $this->faker->randomElement(['Ingreso', 'Gasto']),
            'monto' => $this->faker->randomFloat(2, 10, 500),
            'fecha' => $this->faker->date('Y-m-d', 'now'), // Solo fechas hasta hoy
            'nota' => $this->faker->randomElement([
                'Compra de anzuelos para pejerrey', 
                'Almuerzo de lomo saltado', 
                'Alquiler de cancha de tenis', 
                'Pasajes a la Universidad Continental'
            ]),
            'categoria_id' => Categoria::factory(), // Crea una categoría si no existe
        ];
    }
}