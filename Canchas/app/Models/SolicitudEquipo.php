<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudEquipo extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_equipos';

    protected $fillable = [
        'torneo_id',
        'categoria_id',
        'nombre',
        'responsable_nombre',
        'contacto',
        'color1',
        'color2',
        'logo_url',
        'comentario',
        'estado',
        'motivo_rechazo',
        'fecha_ingreso',
        'modo_ingreso',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
        ];
    }

    /**
     * Torneo de la solicitud
     */
    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    /**
     * Categoría de la solicitud
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}

