<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Medicina;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Medicina>
 */
class MedicinaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'codigo' => 'MED-'.fake()->unique()->numerify('####'),
            'nombre' => fake()->words(2, true),
            'principio_activo' => fake()->word(),
            'presentacion' => 'Caja x 20 tabletas',
            'laboratorio' => fake()->company(),
            'precio_unitario' => fake()->randomFloat(2, 1, 100),
            'stock_minimo' => 5,
            'stock_total' => 20,
            'requiere_recipe' => false,
        ];
    }
}
