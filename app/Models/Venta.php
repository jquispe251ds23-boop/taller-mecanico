<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Venta extends Model
{
    use HasFactory;

    public const METODOS = [
        'efectivo' => 'Efectivo',
        'tarjeta' => 'Tarjeta',
        'transferencia' => 'Transferencia',
        'yape_plin' => 'Yape / Plin',
    ];

    protected $fillable = [
        'cliente_id',
        'user_id',
        'total',
        'metodo_pago',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    public function etiquetaMetodo(): string
    {
        return self::METODOS[$this->metodo_pago] ?? ucfirst((string) $this->metodo_pago);
    }

    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        $termino = trim((string) $termino);

        if ($termino === '') {
            return $query;
        }

        if (str_starts_with($termino, '#')) {
            $numeroVenta = substr($termino, 1);
            if ($numeroVenta !== '' && ctype_digit($numeroVenta)) {
                return $query->where('id', (int) $numeroVenta);
            }
        }

        if (ctype_digit($termino)) {
            if (strlen($termino) >= 7) {
                return $query->whereHas('cliente', function (Builder $qc) use ($termino) {
                    $qc->where('dni', 'like', "{$termino}%");
                });
            }

            return $query->where('id', (int) $termino);
        }

        return $query->whereHas('cliente', function (Builder $qc) use ($termino) {
            $qc->where('nombres', 'ilike', "%{$termino}%")
                ->orWhere('apellidos', 'ilike', "%{$termino}%");
        });
    }

    public function recalcularTotal(): void
    {
        $total = (float) $this->detalles()
            ->sum(DB::raw('cantidad * precio_unitario'));

        $this->total = round($total, 2);
        $this->save();
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class);
    }
}