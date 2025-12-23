<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reclamo extends Model
{
    use HasFactory;

    protected $table = 'reclamos';

    protected $fillable = [
        'partido_id',
        'creado_por_user_id',
        'tipo',
        'descripcion',
        'evidencia_url',
        'estado',
    ];

    /**
     * Partido del reclamo
     */
    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class);
    }

    /**
     * Usuario que creó el reclamo
     */
    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por_user_id');
    }

    /**
     * Descargos del reclamo
     */
    public function descargos(): HasMany
    {
        return $this->hasMany(Descargo::class);
    }
}

