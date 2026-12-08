<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'placa',
        'marca',
        'modelo',
        'anio',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'anio' => 'integer',
        ];
    }

    protected function placa(): Attribute
    {
        return Attribute::make(
            set: fn(?string $value) => $value ? strtoupper(trim($value)) : null,
        );
    }

    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        if (blank($termino)) {
            return $query;
        }

        $like = '%' . trim($termino) . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('placa', 'ilike', $like)
                ->orWhere('marca', 'ilike', $like)
                ->orWhere('modelo', 'ilike', $like)
                ->orWhereHas('cliente', function (Builder $qc) use ($like) {
                    $qc->where('nombres', 'ilike', $like)
                        ->orWhere('apellidos', 'ilike', $like)
                        ->orWhere('dni', 'ilike', $like);
                });
        });
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function consultas(): HasMany
    {
        return $this->hasMany(Consulta::class);
    }

    public function ordenesReparacion(): HasMany
    {
        return $this->hasMany(OrdenReparacion::class);
    }
}