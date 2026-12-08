<?php

namespace App\Models;

use Database\Factories\LoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Lote
 *
 * Gestiona los lotes y fechas de vencimiento asociados a cada medicina.
 */
class Lote extends Model
{
    /** @use HasFactory<LoteFactory> */
    use HasFactory;

    protected $table = 'lotes';

    protected $fillable = [
        'medicina_id',
        'numero_lote',
        'fecha_vencimiento',
        'cantidad_actual',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_vencimiento' => 'date',
            'cantidad_actual' => 'integer',
        ];
    }

    /**
     * Relación inversa: Un lote pertenece a una medicina.
     */
    public function medicina(): BelongsTo
    {
        return $this->belongsTo(Medicina::class, 'medicina_id');
    }

    /**
     * Relación de uno a muchos: Un lote puede tener múltiples movimientos.
     */
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'lote_id');
    }
}
