<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class OrdenReparacion extends Model
{
    use HasFactory;

    protected $table = 'ordenes_reparacion';

    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'en_reparacion' => 'En reparación',
        'finalizada' => 'Finalizada',
        'entregada' => 'Entregada',
    ];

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

    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        $termino = trim((string) $termino);

        if ($termino === '') {
            return $query;
        }

        // Si escriben #15 o solo dígitos (ej. 15), buscar solo por número de orden
        $numeroOrden = ltrim($termino, '#');
        if ($numeroOrden !== '' && ctype_digit($numeroOrden)) {
            return $query->where('id', (int) $numeroOrden);
        }

        return $query->where(function (Builder $q) use ($termino) {
            $q->where('falla_reportada', 'ilike', "%{$termino}%")
                ->orWhereHas('vehiculo', function (Builder $qv) use ($termino) {
                    $qv->where('placa', 'ilike', "%{$termino}%")
                        ->orWhere('marca', 'ilike', "%{$termino}%")
                        ->orWhere('modelo', 'ilike', "%{$termino}%")
                        ->orWhereHas('cliente', function (Builder $qc) use ($termino) {
                            $qc->where('nombres', 'ilike', "%{$termino}%")
                                ->orWhere('apellidos', 'ilike', "%{$termino}%");
                        });
                });
        });
    }

    public function scopePorEstado(Builder $query, ?string $estado): Builder
    {
        $estado = trim((string) $estado);

        if ($estado === '' || !array_key_exists($estado, self::ESTADOS)) {
            return $query;
        }

        return $query->where('estado', $estado);
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst($this->estado);
    }

    public function recalcularTotal(): void
    {
        $totalRepuestos = (float) $this->detalles()
            ->sum(DB::raw('cantidad * precio_unitario'));

        $this->costo_total = round((float) $this->costo_mano_obra + $totalRepuestos, 2);
        $this->save();
    }

    public function totalPagado(): float
    {
        return round((float) $this->pagos()->sum('monto'), 2);
    }

    public function saldoPendiente(): float
    {
        return max(0.0, round((float) $this->costo_total - $this->totalPagado(), 2));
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