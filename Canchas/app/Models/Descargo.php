<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Descargo extends Model
{
    use HasFactory;

    protected $table = 'descargos';

    protected $fillable = [
        'reclamo_id',
        'user_id',
        'descripcion',
        'evidencia_url',
    ];

    /**
     * Reclamo del descargo
     */
    public function reclamo(): BelongsTo
    {
        return $this->belongsTo(Reclamo::class);
    }

    /**
     * Usuario que hizo el descargo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

