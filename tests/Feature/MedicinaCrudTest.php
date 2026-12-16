<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Lote;
use App\Models\Medicina;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicinaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventario_route_renders_almacen_view_with_medicinas_categorias_and_lotes(): void
    {
        $categoria = Categoria::factory()->create(['nombre' => 'Antibióticos']);
        $medicina = Medicina::factory()->create([
            'categoria_id' => $categoria->id,
            'codigo' => 'MED-900',
            'nombre' => 'Amoxicilina 500mg',
            'stock_total' => 25,
            'stock_minimo' => 10,
        ]);
        Lote::factory()->create([
            'medicina_id' => $medicina->id,
            'numero_lote' => 'LOT-ALM-01',
            'cantidad_actual' => 25,
            'fecha_vencimiento' => now()->addDays(30)->toDateString(),
        ]);

        $response = $this->get(route('inventario.index'));

        $response->assertOk();
        $response->assertViewIs('almacen.index');
        $response->assertViewHas('medicinas');
        $response->assertSee('Amoxicilina 500mg');
        $response->assertSee('Antibióticos');
    }

    public function test_show_displays_medicina_with_categoria_and_lotes(): void
    {
        $categoria = Categoria::factory()->create(['nombre' => 'Antialérgicos']);
        $medicina = Medicina::factory()->create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Loratadina 10mg',
        ]);
        $lote = Lote::factory()->create([
            'medicina_id' => $medicina->id,
            'numero_lote' => 'LOT-SHOW-01',
            'cantidad_actual' => 15,
        ]);

        $response = $this->get(route('medicinas.show', $medicina));

        $response->assertOk();
        $response->assertViewIs('medicinas.show');
        $response->assertSee('Loratadina 10mg');
        $response->assertSee('Antialérgicos');
        $response->assertSee($lote->numero_lote);
    }

    public function test_store_and_update_handle_requiere_recipe_boolean_and_stock_minimo(): void
    {
        $categoria = Categoria::factory()->create();

        // El formulario envía '0' mediante input hidden cuando el checkbox no está marcado.
        $storeResponse = $this->post(route('medicinas.store'), [
            'codigo' => 'MED-BOOL-1',
            'nombre' => 'Ibuprofeno 400mg',
            'categoria_id' => $categoria->id,
            'presentacion' => 'Caja x 10 tabletas',
            'precio_unitario' => 3.50,
            'stock_minimo' => 8,
            'requiere_recipe' => '0',
        ]);

        $storeResponse->assertRedirect(route('medicinas.index'));
        $storeResponse->assertSessionHasNoErrors();

        $medicina = Medicina::query()->where('codigo', 'MED-BOOL-1')->firstOrFail();
        $this->assertFalse($medicina->requiere_recipe);
        $this->assertSame(8, $medicina->stock_minimo);

        // Actualizamos marcando requiere_recipe='1' y cambiando stock_minimo a 15.
        $updateOn = $this->put(route('medicinas.update', $medicina), [
            'codigo' => 'MED-BOOL-1',
            'nombre' => 'Ibuprofeno 400mg',
            'categoria_id' => $categoria->id,
            'presentacion' => 'Caja x 20 tabletas',
            'precio_unitario' => 6.00,
            'stock_minimo' => 15,
            'requiere_recipe' => '1',
        ]);

        $updateOn->assertRedirect(route('medicinas.index'));
        $updateOn->assertSessionHasNoErrors();
        $this->assertTrue($medicina->fresh()->requiere_recipe);
        $this->assertSame(15, $medicina->fresh()->stock_minimo);

        // Actualizamos desmarcando el checkbox (envía '0').
        $this->put(route('medicinas.update', $medicina), [
            'codigo' => 'MED-BOOL-1',
            'nombre' => 'Ibuprofeno 400mg',
            'categoria_id' => $categoria->id,
            'presentacion' => 'Caja x 20 tabletas',
            'precio_unitario' => 6.00,
            'stock_minimo' => 12,
            'requiere_recipe' => '0',
        ])->assertRedirect(route('medicinas.index'));

        $this->assertFalse($medicina->fresh()->requiere_recipe);
        $this->assertSame(12, $medicina->fresh()->stock_minimo);
    }

    public function test_store_and_update_require_presentacion(): void
    {
        $categoria = Categoria::factory()->create();
        $medicina = Medicina::factory()->create(['categoria_id' => $categoria->id]);

        $this->post(route('medicinas.store'), [
            'codigo' => 'MED-NOPRES',
            'nombre' => 'Sin Presentación',
            'categoria_id' => $categoria->id,
            'presentacion' => '',
            'precio_unitario' => 2.00,
        ])->assertSessionHasErrors('presentacion');

        $this->put(route('medicinas.update', $medicina), [
            'codigo' => $medicina->codigo,
            'nombre' => $medicina->nombre,
            'categoria_id' => $categoria->id,
            'presentacion' => '',
            'precio_unitario' => 2.00,
            'stock_minimo' => 5,
        ])->assertSessionHasErrors('presentacion');
    }
}
