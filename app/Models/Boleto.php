<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Boleto extends Model
{
    use HasFactory;

    protected $fillable = [
        'venta_id',
        'funcion_id',
        'butaca_id',
        'codigo_unico',
        'precio_pagado',
        'utilizado',
        'validado_en',
    ];

    protected function casts(): array
    {
        return [
            'utilizado'   => 'boolean',
            'validado_en' => 'datetime',
        ];
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }

    public function funcion(): BelongsTo
    {
        return $this->belongsTo(Funcion::class);
    }

    public function butaca(): BelongsTo
    {
        return $this->belongsTo(Butaca::class);
    }
}
