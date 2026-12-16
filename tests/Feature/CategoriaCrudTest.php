<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Medicina;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_and_create_render_successfully(): void
    {
        $categoria = Categoria::factory()->create(['nombre' => 'Analgésicos']);

        $this->get(route('categorias.index'))
            ->assertOk()
            ->assertSee('Analgésicos');

        $this->get(route('categorias.create'))
            ->assertOk()
            ->assertSee(route('categorias.store'));
    }

    public function test_store_edit_and_update_categoria(): void
    {
        $storeResponse = $this->post(route('categorias.store'), [
            'nombre' => 'Vitaminas',
            'descripcion' => 'Suplementos nutricionales',
        ]);

        $storeResponse->assertRedirect(route('categorias.index'));
        $categoria = Categoria::query()->where('nombre', 'Vitaminas')->firstOrFail();

        $this->get(route('categorias.edit', $categoria))
            ->assertOk()
            ->assertSee(route('categorias.update', $categoria->id));

        $updateResponse = $this->put(route('categorias.update', $categoria), [
            'nombre' => 'Vitaminas y Minerales',
            'descripcion' => 'Suplementos diarios',
        ]);

        $updateResponse->assertRedirect(route('categorias.index'));
        $updateResponse->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
            'nombre' => 'Vitaminas y Minerales',
            'descripcion' => 'Suplementos diarios',
        ]);
    }

    public function test_destroy_deletes_empty_categoria(): void
    {
        $categoria = Categoria::factory()->create();

        $response = $this->delete(route('categorias.destroy', $categoria));

        $response->assertRedirect(route('categorias.index'));
        $response->assertSessionHas('success');
        $this->assertModelMissing($categoria);
    }

    public function test_destroy_prevents_deleting_categoria_with_medicinas_and_returns_friendly_error(): void
    {
        $categoria = Categoria::factory()->create();
        Medicina::factory()->create(['categoria_id' => $categoria->id]);

        $response = $this->delete(route('categorias.destroy', $categoria));

        $response->assertRedirect(route('categorias.index'));
        $response->assertSessionHas('error', 'No se puede eliminar la categoría porque tiene medicinas asociadas.');
        $this->assertModelExists($categoria);
    }
}
