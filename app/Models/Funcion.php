<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Funcion extends Model
{
    use HasFactory;

    protected $table = 'funciones';

    public const MINUTOS_LIMPIEZA = 20; // RN03: margen obligatorio de limpieza

    protected $fillable = [
        'pelicula_id',
        'sala_id',
        'fecha_hora_inicio',
        'fecha_hora_fin',
        'precio_base',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora_inicio' => 'datetime',
            'fecha_hora_fin'    => 'datetime',
            'precio_base'       => 'decimal:2',
        ];
    }

    public function pelicula(): BelongsTo
    {
        return $this->belongsTo(Pelicula::class);
    }

    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }

    public function boletos(): HasMany
    {
        return $this->hasMany(Boleto::class);
    }

    // Verifica si la función ya tiene boletos vendidos/reservados o ya pasó
    public function esEditable(): bool
    {
        return $this->fecha_hora_inicio->isFuture()
            && ! $this->boletos()->exists();
    }

    // Scope para filtrar las funciones de una fecha específica
    public function scopeDelDia(Builder $consulta, CarbonInterface $dia): void
    {
        $consulta->whereBetween('fecha_hora_inicio', [
            $dia->copy()->startOfDay(),
            $dia->copy()->endOfDay(),
        ]);
    }

    // RN03: Funciones que se cruzan con el intervalo [$inicio, $fin) en la misma sala
    public function scopeQueSeCruzan(Builder $consulta, $inicio, $fin): void
    {
        $consulta->where('fecha_hora_inicio', '<', $fin)
                 ->where('fecha_hora_fin', '>', $inicio);
    }

    // Clientes y taquilleros solo ven cartelera futura; el administrador ve el historial completo
    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if (! $usuario->tieneRol('administrador')) {
            $consulta->where('fecha_hora_inicio', '>=', now())
                     ->whereHas('pelicula', fn ($q) => $q->where('estado', 'cartelera'))
                     ->whereHas('sala', fn ($q) => $q->where('activa', true));
        }
    }
}