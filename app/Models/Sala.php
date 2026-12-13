<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sala extends Model
{
    use HasFactory;

    public const TIPOS = ['2D', '3D', 'Xtreme', 'IMAX'];

    protected $fillable = [
        'nombre',
        'tipo',
        'filas',
        'columnas',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function scopeActivas(Builder $consulta): void
    {
        $consulta->where('activa', true);
    }

    public function scopeDeTipo(Builder $consulta, ?string $tipo): void
    {
        if ($tipo) {
            $consulta->where('tipo', $tipo);
        }
    }

    public function butacas(): HasMany
    {
        return $this->hasMany(Butaca::class);
    }

    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class);
    }
}