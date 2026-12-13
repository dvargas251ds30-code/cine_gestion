<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'funcion_id',
        'total',
        'estado',
        'expira_en',
    ];

    protected function casts(): array
    {
        return [
            'expira_en' => 'datetime',
        ];
    }

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function usuario()
{
    return $this->belongsTo(User::class, 'user_id');
}

    public function funcion(): BelongsTo
    {
        return $this->belongsTo(Funcion::class);
    }

    public function boletos(): HasMany
    {
        return $this->hasMany(Boleto::class);
    }
}