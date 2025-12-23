<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cancha extends Model
{
    use HasFactory;

    protected $table = 'canchas';

    protected $fillable = [
        'nombre',
        'ubicacion',
        'drenaje',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'drenaje' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    /**
     * Partidos en la cancha
     */
    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class);
    }
}

