<?php

namespace App\Models;

use Database\Factories\MovimientoInventarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo MovimientoInventario
 *
 * Registra las transacciones de entrada y salida de medicamentos en almacén.
 */
class MovimientoInventario extends Model
{
    /** @use HasFactory<MovimientoInventarioFactory> */
    use HasFactory;

    protected $table = 'movimientos_inventario';

    protected $fillable = [
        'medicina_id',
        'lote_id',
        'proveedor_id',
        'user_id',
        'tipo',
        'cantidad',
        'precio_costo_venta',
        'motivo',
        'observacion',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_costo_venta' => 'decimal:2',
        ];
    }

    /**
     * Relación inversa: Medicina afectada por el movimiento.
     */
    public function medicina(): BelongsTo
    {
        return $this->belongsTo(Medicina::class, 'medicina_id');
    }

    /**
     * Relación inversa: Lote opcional asociado al movimiento.
     */
    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class, 'lote_id');
    }

    /**
     * Relación inversa: Proveedor opcional asociado al movimiento.
     */
    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    /**
     * Relación inversa: Usuario que registró el movimiento.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
