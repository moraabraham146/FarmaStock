<?php

namespace Database\Factories;

use App\Models\Medicina;
use App\Models\MovimientoInventario;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimientoInventario>
 */
class MovimientoInventarioFactory extends Factory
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
            'lote_id' => null,
            'proveedor_id' => Proveedor::factory(),
            'user_id' => User::factory(),
            'tipo' => 'entrada',
            'cantidad' => 5,
            'precio_costo_venta' => 12.50,
            'motivo' => 'Compra a proveedor',
            'observacion' => null,
        ];
    }
}
