<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Medicina
 *
 * Gestiona el catálogo de fármacos, precios, umbrales de stock y relaciones de inventario.
 */
class Medicina extends Model
{
    use HasFactory;

    protected $table = 'medicinas';

    protected $fillable = [
        'categoria_id',
        'codigo',
        'nombre',
        'principio_activo',
        'presentacion',
        'laboratorio',
        'precio_unitario',
        'stock_minimo',
        'stock_total',
        'requiere_recipe',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio_unitario' => 'decimal:2',
            'stock_minimo' => 'integer',
            'stock_total' => 'integer',
            'requiere_recipe' => 'boolean',
        ];
    }

    /**
     * Relación inversa de uno a muchos: Una medicina pertenece a una categoría.
     *
     * @return BelongsTo
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Relación de uno a muchos: Una medicina posee múltiples lotes de vencimiento.
     *
     * @return HasMany
     */
    public function lotes()
    {
        return $this->hasMany(Lote::class, 'medicina_id');
    }
}
