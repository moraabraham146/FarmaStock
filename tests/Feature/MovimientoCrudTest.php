<?php

namespace Tests\Feature;

use App\Models\Lote;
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
        $response->assertSee('Movimientos de inventario');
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

    public function test_store_entrada_creates_lote_with_numero_lote_and_fecha_vencimiento(): void
    {
        $medicina = Medicina::factory()->create(['stock_total' => 0]);

        $response = $this->post(route('movimientos.store'), [
            'medicina_id' => $medicina->id,
            'tipo' => 'entrada',
            'cantidad' => 12,
            'numero_lote' => 'LOT-2026-A1',
            'fecha_vencimiento' => '2027-08-15',
            'motivo' => 'Ingreso inicial con lote',
        ]);

        $response->assertRedirect(route('movimientos.index'));
        $response->assertSessionHasNoErrors();

        $lote = Lote::query()
            ->where('medicina_id', $medicina->id)
            ->where('numero_lote', 'LOT-2026-A1')
            ->first();

        $this->assertNotNull($lote);
        $this->assertSame('2027-08-15', $lote->fecha_vencimiento->toDateString());
        $this->assertSame(12, $lote->cantidad_actual);
        $this->assertSame(12, $medicina->fresh()->stock_total);
        $this->assertDatabaseHas('movimientos_inventario', [
            'medicina_id' => $medicina->id,
            'lote_id' => $lote->id,
            'cantidad' => 12,
        ]);
    }

    public function test_store_entrada_updates_existing_lote_and_accumulates_stock(): void
    {
        $medicina = Medicina::factory()->create(['stock_total' => 10]);
        $lote = Lote::factory()->create([
            'medicina_id' => $medicina->id,
            'numero_lote' => 'LOT-EXIST-01',
            'fecha_vencimiento' => '2027-01-10',
            'cantidad_actual' => 10,
        ]);

        $response = $this->post(route('movimientos.store'), [
            'medicina_id' => $medicina->id,
            'tipo' => 'entrada',
            'cantidad' => 8,
            'numero_lote' => 'LOT-EXIST-01',
            'fecha_vencimiento' => '2027-06-30',
            'motivo' => 'Reposición mismo lote',
        ]);

        $response->assertRedirect(route('movimientos.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('lotes', 1);
        $this->assertSame('2027-06-30', $lote->fresh()->fecha_vencimiento->toDateString());
        $this->assertSame(18, $lote->fresh()->cantidad_actual);
        $this->assertSame(18, $medicina->fresh()->stock_total);
    }

    public function test_store_requires_fecha_vencimiento_when_numero_lote_is_provided(): void
    {
        $medicina = Medicina::factory()->create(['stock_total' => 5]);

        $response = $this->post(route('movimientos.store'), [
            'medicina_id' => $medicina->id,
            'tipo' => 'entrada',
            'cantidad' => 5,
            'numero_lote' => 'LOT-SIN-FECHA',
            'motivo' => 'Prueba validación',
        ]);

        $response->assertSessionHasErrors('fecha_vencimiento');
        $this->assertDatabaseCount('lotes', 0);
        $this->assertSame(5, $medicina->fresh()->stock_total);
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
