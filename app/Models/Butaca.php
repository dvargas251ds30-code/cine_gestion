<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Butaca extends Model
{
    use HasFactory;

    protected $fillable = ['sala_id', 'fila', 'numero', 'codigo'];

    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }

    public function boletos(): HasMany
    {
        return $this->hasMany(Boleto::class);
    }
}
