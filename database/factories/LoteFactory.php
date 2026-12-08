<?php

namespace Database\Factories;

use App\Models\Lote;
use App\Models\Medicina;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lote>
 */
class LoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'medicina_id' => Medicina::factory(),
            'numero_lote' => 'LOT-'.fake()->unique()->numerify('######'),
            'fecha_vencimiento' => now()->addYear()->toDateString(),
            'cantidad_actual' => 10,
        ];
    }
}
