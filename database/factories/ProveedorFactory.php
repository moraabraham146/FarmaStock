<?php

namespace Database\Factories;

use App\Models\Proveedor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proveedor>
 */
class ProveedorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rif' => 'J-'.fake()->unique()->numerify('########-#'),
            'razon_social' => fake()->company(),
            'telefono' => fake()->numerify('0414-#######'),
            'correo' => fake()->unique()->companyEmail(),
            'direccion' => fake()->address(),
        ];
    }
}
