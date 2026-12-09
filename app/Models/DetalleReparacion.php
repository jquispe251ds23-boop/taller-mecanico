<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleReparacion extends Model
{
    use HasFactory;

    protected $table = 'detalle_reparacion';

    protected $fillable = [
        'orden_reparacion_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_unitario' => 'decimal:2',
        ];
    }

    public function subtotal(): float
    {
        return round($this->cantidad * (float) $this->precio_unitario, 2);
    }

    public function ordenReparacion(): BelongsTo
    {
        return $this->belongsTo(OrdenReparacion::class, 'orden_reparacion_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}