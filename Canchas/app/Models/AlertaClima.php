<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlertaClima extends Model
{
    use HasFactory;

    protected $table = 'alertas_clima';

    public $timestamps = false;

    protected $fillable = [
        'fecha',
        'activo',
        'texto',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'activo' => 'boolean',
        ];
    }
}

