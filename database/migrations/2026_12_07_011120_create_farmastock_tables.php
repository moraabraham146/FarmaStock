<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('categorias')) {
            Schema::create('categorias', function (Blueprint $table): void {
                $table->id();
                $table->string('nombre', 100)->unique();
                $table->string('descripcion', 255)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('proveedores')) {
            Schema::create('proveedores', function (Blueprint $table): void {
                $table->id();
                $table->string('rif', 20)->unique();
                $table->string('razon_social', 150);
                $table->string('telefono', 25)->nullable();
                $table->string('correo', 100)->nullable();
                $table->text('direccion')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('medicinas')) {
            Schema::create('medicinas', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
                $table->string('codigo', 50)->unique();
                $table->string('nombre', 150);
                $table->string('principio_activo', 150)->nullable();
                $table->string('presentacion', 80);
                $table->string('laboratorio', 100)->nullable();
                $table->decimal('precio_unitario', 10, 2)->default(0.00);
                $table->integer('stock_minimo')->default(5);
                $table->integer('stock_total')->default(0);
                $table->boolean('requiere_recipe')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('lotes')) {
            Schema::create('lotes', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('medicina_id')->constrained('medicinas')->cascadeOnDelete();
                $table->string('numero_lote', 60);
                $table->date('fecha_vencimiento');
                $table->integer('cantidad_actual')->default(0);
                $table->timestamps();
                $table->unique(['medicina_id', 'numero_lote']);
            });
        }

        if (! Schema::hasTable('movimientos_inventario')) {
            Schema::create('movimientos_inventario', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('medicina_id')->constrained('medicinas')->restrictOnDelete();
                $table->foreignId('lote_id')->nullable()->constrained('lotes')->nullOnDelete();
                $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
                $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
                $table->string('tipo', 10);
                $table->integer('cantidad');
                $table->decimal('precio_costo_venta', 10, 2)->nullable();
                $table->string('motivo', 150);
                $table->text('observacion')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
        Schema::dropIfExists('lotes');
        Schema::dropIfExists('medicinas');
        Schema::dropIfExists('proveedores');
        Schema::dropIfExists('categorias');
    }
};
