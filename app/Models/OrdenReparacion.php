<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenReparacion extends Model
{
    use HasFactory;

    protected $table = 'ordenes_reparacion';

    protected $fillable = [
        'vehiculo_id',
        'tecnico_id',
        'falla_reportada',
        'diagnostico',
        'trabajos_realizados',
        'costo_mano_obra',
        'costo_total',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'costo_mano_obra' => 'decimal:2',
            'costo_total' => 'decimal:2',
        ];
    }

    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleReparacion::class, 'orden_reparacion_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'orden_reparacion_id');
    }
}