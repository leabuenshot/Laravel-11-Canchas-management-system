<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin(): bool
    {
        return $this->role === 'ADMIN';
    }

    /**
     * Verificar si el usuario es DT
     */
    public function isDT(): bool
    {
        return $this->role === 'DT';
    }

    /**
     * Equipos donde el usuario es DT
     */
    public function equipos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Equipo::class, 'dt_user_id');
    }

    /**
     * Reclamos creados por el usuario
     */
    public function reclamosCreados(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reclamo::class, 'creado_por_user_id');
    }

    /**
     * Descargos del usuario
     */
    public function descargos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Descargo::class);
    }

    /**
     * Logs de auditoría del usuario
     */
    public function auditLogs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
