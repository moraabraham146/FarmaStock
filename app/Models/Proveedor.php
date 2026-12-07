<?php

namespace App\Models;

use Database\Factories\ProveedorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Proveedor
 *
 * Gestiona el directorio de laboratorios y distribuidores farmacéuticos.
 */
class Proveedor extends Model
{
    /** @use HasFactory<ProveedorFactory> */
    use HasFactory;

    protected $table = 'proveedores';

    protected $fillable = [
        'rif',
        'razon_social',
        'telefono',
        'correo',
        'direccion',
    ];

    /**
     * Relación de uno a muchos: Un proveedor puede estar asociado a múltiples movimientos de inventario.
     */
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'proveedor_id');
    }
}
