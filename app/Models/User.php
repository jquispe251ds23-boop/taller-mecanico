<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

#[Fillable(['name', 'email', 'password', 'rol', 'especialidad', 'telefono', 'activo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }
    public function cliente(): HasOne
    {
        return $this->hasOne(Cliente::class);
    }

    public function ordenesAsignadas(): HasMany
    {
        return $this->hasMany(OrdenReparacion::class, 'tecnico_id');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class);
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }

    public const ESPECIALIDADES = [
        'Mecánica General',
        'Electricidad Automotriz',
        'Frenos y Suspensión',
        'Diagnóstico Electrónico',
        'Motor y Transmisión',
    ];

    public function scopeTecnicos(Builder $consulta): void
    {
        $consulta->where('rol', 'tecnico_mecanico');
    }

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->where('activo', true);
    }

    public function scopeDeEspecialidad(Builder $consulta, ?string $especialidad): void
    {
        if ($especialidad) {
            $consulta->where('especialidad', $especialidad);
        }
    }
}
