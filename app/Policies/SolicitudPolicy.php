<?php

namespace App\Policies;

use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SolicitudPolicy
{
    public function view(User $user, Solicitud $solicitud): bool
    {
        // 1. Es el creador
        if ($solicitud->usuario_id === $user->id) {
            return true;
        }

        // 2. Está en la tabla de participaciones del chat
        if ($solicitud->participantes()
            ->where('usuario_id', $user->id)
            ->exists()) {
            return true;
        }


        // 3. Pertenece al grupo asignado a la solicitud
        if ($solicitud->grupo_id &&
            $user->grupos()
                ->where('grupos.id', $solicitud->grupo_id)
                ->exists()) {
            return true;
        }

        // En cualquier otro caso, no puede ver
        return false;
    }
}
