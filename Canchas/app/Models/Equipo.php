<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'color1',
        'color2',
        'logo_url',
        'estado',
        'dt_user_id',
    ];

    /**
     * Categoría del equipo
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * DT del equipo
     */
    public function dt(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dt_user_id');
    }

    /**
     * Partidos como local
     */
    public function partidosLocal(): HasMany
    {
        return $this->hasMany(Partido::class, 'local_id');
    }

    /**
     * Partidos como visitante
     */
    public function partidosVisitante(): HasMany
    {
        return $this->hasMany(Partido::class, 'visitante_id');
    }

    /**
     * Todos los partidos del equipo (local o visitante)
     * Nota: Esta es una relación compleja que requiere una query manual
     */
    public function getPartidosAttribute()
    {
        return Partido::where('local_id', $this->id)
            ->orWhere('visitante_id', $this->id)
            ->get();
    }
}

