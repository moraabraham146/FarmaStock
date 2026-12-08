<?php

namespace Tests\Feature;

use App\Models\Medicina;
use App\Models\MovimientoInventario;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovimientoCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_movimientos_list(): void
    {
        $medicina = Medicina::factory()->create(['nombre' => 'Paracetamol 500mg']);
        $movimiento = MovimientoInventario::factory()->create([
            'medicina_id' => $medicina->id,
            'tipo' => 'entrada',
            'cantidad' => 15,
            'motivo' => 'Reposición mensual',
        ]);

        $response = $this->get(route('movimientos.index'));

        $response->assertOk();
        $response->assertSee('Movimientos de Almacén');
        $response->assertSee($medicina->nombre);
        $response->assertSee($movimiento->motivo);
    }

    public function test_create_displays_movimiento_form(): void
    {
        $medicina = Medicina::factory()->create(['nombre' => 'Ibuprofeno 400mg']);
        $proveedor = Proveedor::factory()->create(['razon_social' => 'Droguería Norte']);

        $response = $this->get(route('movimientos.create'));

        $response->assertOk();
        $response->assertSee(route('movimientos.store'));
        $response->assertSee($medicina->nombre);
        $response->assertSee($proveedor->razon_social);
    }

    public function test_store_entrada_updates_stock_even_without_existing_users(): void
    {
        $medicina = Medicina::factory()->create(['stock_total' => 10]);
        $proveedor = Proveedor::factory()->create();

        $response = $this->post(route('movimientos.store'), [
            'medicina_id' => $medicina->id,
            'proveedor_id' => $proveedor->id,
            'tipo' => 'entrada',
            'cantidad' => 25,
            'precio_costo_venta' => 4.50,
            'motivo' => 'Compra factura #100',
            'observacion' => 'Lote verificado',
        ]);

        $response->assertRedirect(route('movimientos.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('movimientos_inventario', [
            'medicina_id' => $medicina->id,
            'proveedor_id' => $proveedor->id,
            'tipo' => 'entrada',
            'cantidad' => 25,
            'motivo' => 'Compra factura #100',
        ]);

        $this->assertSame(35, $medicina->fresh()->stock_total);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_store_salida_decrements_stock(): void
    {
        User::factory()->create();
        $medicina = Medicina::factory()->create(['stock_total' => 20]);

        $response = $this->post(route('movimientos.store'), [
            'medicina_id' => $medicina->id,
            'tipo' => 'salida',
            'cantidad' => 6,
            'precio_costo_venta' => 8.00,
            'motivo' => 'Venta mostrador',
        ]);

        $response->assertRedirect(route('movimientos.index'));
        $response->assertSessionHasNoErrors();
        $this->assertSame(14, $medicina->fresh()->stock_total);
    }

    public function test_store_salida_rejects_insufficient_stock(): void
    {
        User::factory()->create();
        $medicina = Medicina::factory()->create(['stock_total' => 4]);

        $response = $this->post(route('movimientos.store'), [
            'medicina_id' => $medicina->id,
            'tipo' => 'salida',
            'cantidad' => 10,
            'motivo' => 'Venta mostrador',
        ]);

        $response->assertSessionHasErrors('cantidad');
        $this->assertDatabaseCount('movimientos_inventario', 0);
        $this->assertSame(4, $medicina->fresh()->stock_total);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->post(route('movimientos.store'), []);

        $response->assertSessionHasErrors(['medicina_id', 'tipo', 'cantidad', 'motivo']);
    }

    public function test_edit_and_update_recalculates_stock(): void
    {
        $medicina = Medicina::factory()->create(['stock_total' => 30]);
        $movimiento = MovimientoInventario::factory()->create([
            'medicina_id' => $medicina->id,
            'tipo' => 'entrada',
            'cantidad' => 10,
            'motivo' => 'Compra inicial',
        ]);

        $editResponse = $this->get(route('movimientos.edit', $movimiento));
        $editResponse->assertOk();
        $editResponse->assertSee(route('movimientos.update', $movimiento));

        $updateResponse = $this->put(route('movimientos.update', $movimiento), [
            'medicina_id' => $medicina->id,
            'proveedor_id' => $movimiento->proveedor_id,
            'tipo' => 'salida',
            'cantidad' => 5,
            'precio_costo_venta' => 15.00,
            'motivo' => 'Corrección a salida',
        ]);

        $updateResponse->assertRedirect(route('movimientos.index'));
        $updateResponse->assertSessionHasNoErrors();

        // 30 - 10 (revierte entrada) - 5 (aplica salida) = 15
        $this->assertSame(15, $medicina->fresh()->stock_total);
        $this->assertDatabaseHas('movimientos_inventario', [
            'id' => $movimiento->id,
            'tipo' => 'salida',
            'cantidad' => 5,
            'motivo' => 'Corrección a salida',
        ]);
    }

    public function test_destroy_reverts_stock_and_deletes_movimiento(): void
    {
        $medicina = Medicina::factory()->create(['stock_total' => 25]);
        $movimiento = MovimientoInventario::factory()->create([
            'medicina_id' => $medicina->id,
            'tipo' => 'entrada',
            'cantidad' => 10,
        ]);

        $response = $this->delete(route('movimientos.destroy', $movimiento));

        $response->assertRedirect(route('movimientos.index'));
        $this->assertModelMissing($movimiento);
        $this->assertSame(15, $medicina->fresh()->stock_total);
    }
}
