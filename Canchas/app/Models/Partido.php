<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partido extends Model
{
    use HasFactory;

    protected $table = 'partidos';

    protected $fillable = [
        'torneo_id',
        'categoria_id',
        'fecha',
        'hora',
        'cancha_id',
        'local_id',
        'visitante_id',
        'goles_local',
        'goles_visitante',
        'estado',
        'motivo',
        'fixture_version',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'goles_local' => 'integer',
            'goles_visitante' => 'integer',
            'fixture_version' => 'integer',
        ];
    }

    /**
     * Torneo del partido
     */
    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    /**
     * Categoría del partido
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Cancha del partido
     */
    public function cancha(): BelongsTo
    {
        return $this->belongsTo(Cancha::class);
    }

    /**
     * Equipo local
     */
    public function local(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'local_id');
    }

    /**
     * Equipo visitante
     */
    public function visitante(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'visitante_id');
    }

    /**
     * Reclamos del partido
     */
    public function reclamos(): HasMany
    {
        return $this->hasMany(Reclamo::class);
    }
}

