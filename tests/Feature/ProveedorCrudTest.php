<?php

namespace Tests\Feature;

use App\Models\Proveedor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProveedorCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_proveedores_list(): void
    {
        $proveedor = Proveedor::factory()->create([
            'rif' => 'J-12345678-9',
            'razon_social' => 'Droguería Central C.A.',
        ]);

        $response = $this->get(route('proveedores.index'));

        $response->assertOk();
        $response->assertSee('Gestión de Proveedores');
        $response->assertSee($proveedor->rif);
        $response->assertSee($proveedor->razon_social);
    }

    public function test_create_displays_registration_form(): void
    {
        $response = $this->get(route('proveedores.create'));

        $response->assertOk();
        $response->assertSee('Registrar Nuevo Proveedor');
        $response->assertSee(route('proveedores.store'));
    }

    public function test_store_creates_a_new_proveedor(): void
    {
        $payload = [
            'rif' => 'J-98765432-1',
            'razon_social' => 'Laboratorios Farma S.A.',
            'telefono' => '0414-5551234',
            'correo' => 'contacto@farma.test',
            'direccion' => 'Av. Principal #10',
        ];

        $response = $this->post(route('proveedores.store'), $payload);

        $response->assertRedirect(route('proveedores.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('proveedores', [
            'rif' => 'J-98765432-1',
            'razon_social' => 'Laboratorios Farma S.A.',
            'correo' => 'contacto@farma.test',
        ]);
    }

    public function test_store_validates_required_and_unique_fields(): void
    {
        Proveedor::factory()->create(['rif' => 'J-11111111-1']);

        $response = $this->post(route('proveedores.store'), [
            'rif' => 'J-11111111-1',
            'razon_social' => '',
            'correo' => 'correo-invalido',
        ]);

        $response->assertSessionHasErrors(['rif', 'razon_social', 'correo']);
    }

    public function test_edit_displays_existing_proveedor(): void
    {
        $proveedor = Proveedor::factory()->create([
            'rif' => 'J-22222222-2',
            'razon_social' => 'Distribuidora Salud',
        ]);

        $response = $this->get(route('proveedores.edit', $proveedor));

        $response->assertOk();
        $response->assertSee($proveedor->rif);
        $response->assertSee($proveedor->razon_social);
        $response->assertSee(route('proveedores.update', $proveedor));
    }

    public function test_update_modifies_existing_proveedor(): void
    {
        $proveedor = Proveedor::factory()->create([
            'rif' => 'J-33333333-3',
            'razon_social' => 'Nombre Anterior',
        ]);

        $response = $this->put(route('proveedores.update', $proveedor), [
            'rif' => 'J-33333333-3',
            'razon_social' => 'Nombre Actualizado S.A.',
            'telefono' => '0212-9998877',
            'correo' => 'nuevo@farma.test',
            'direccion' => 'Calle Nueva',
        ]);

        $response->assertRedirect(route('proveedores.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('proveedores', [
            'id' => $proveedor->id,
            'razon_social' => 'Nombre Actualizado S.A.',
            'telefono' => '0212-9998877',
        ]);
    }

    public function test_destroy_deletes_proveedor(): void
    {
        $proveedor = Proveedor::factory()->create();

        $response = $this->delete(route('proveedores.destroy', $proveedor));

        $response->assertRedirect(route('proveedores.index'));
        $this->assertModelMissing($proveedor);
    }
}
