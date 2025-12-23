<?php

namespace App\Policies;

use App\Models\Reclamo;
use App\Models\User;
use App\Models\Partido;

class ReclamoPolicy
{
    /**
     * Verificar si el usuario puede crear un reclamo sobre un partido
     */
    public function create(User $user, Partido $partido): bool
    {
        // Solo DT pueden crear reclamos
        if (!$user->isDT()) {
            return false;
        }

        // Verificar que el usuario tenga un equipo asignado
        $equipo = $user->equipos()->first();
        if (!$equipo) {
            return false;
        }

        // Verificar que el partido involucre al equipo del DT
        return $partido->local_id === $equipo->id || $partido->visitante_id === $equipo->id;
    }

    /**
     * Verificar si el usuario puede ver un reclamo
     */
    public function view(User $user, Reclamo $reclamo): bool
    {
        // Admin puede ver todos
        if ($user->isAdmin()) {
            return true;
        }

        // DT solo puede ver reclamos de sus partidos
        if ($user->isDT()) {
            $equipo = $user->equipos()->first();
            if (!$equipo) {
                return false;
            }

            $partido = $reclamo->partido;
            return $partido->local_id === $equipo->id || $partido->visitante_id === $equipo->id;
        }

        return false;
    }

    /**
     * Verificar si el usuario puede cargar un descargo
     */
    public function cargarDescargo(User $user, Reclamo $reclamo): bool
    {
        // Solo DT pueden cargar descargos
        if (!$user->isDT()) {
            return false;
        }

        // El reclamo debe estar en estado "solicitar_descargo"
        if ($reclamo->estado !== 'solicitar_descargo') {
            return false;
        }

        // Verificar que el usuario tenga un equipo asignado
        $equipo = $user->equipos()->first();
        if (!$equipo) {
            return false;
        }

        // Verificar que el partido involucre al equipo del DT
        $partido = $reclamo->partido;
        $esParticipante = $partido->local_id === $equipo->id || $partido->visitante_id === $equipo->id;

        // El DT debe ser del equipo rival (no el que creó el reclamo)
        return $esParticipante && $reclamo->creado_por_user_id !== $user->id;
    }
}


