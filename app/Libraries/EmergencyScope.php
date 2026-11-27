<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\UserModel;

/**
 * Servicio de emergencia del usuario que está conectado.
 *
 * Un usuario con servicio solo ve los incidentes de ese servicio. Un usuario sin servicio
 * (por ejemplo, un administrador) elige el servicio que quiere ver con el parámetro ?service=.
 */
final class EmergencyScope
{
    /**
     * Servicio asignado al usuario conectado, o null si no tiene.
     */
    public static function ownServiceId(): ?int
    {
        $userId = auth()->id();

        if ($userId === null) {
            return null;
        }

        return model(UserModel::class)->serviceIdOf((int) $userId);
    }
}
