<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\IncidentDispatchModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Referencia a un incidente en las URLs: "12" es el incidente base; "d7" es el hijo de despacho 7.
 *
 * Los registros de Avisos y Notas de un hijo guardan dispatch_id; los del base lo dejan vacío.
 * Un hijo se ve (y se modifica) solo por el despachador de su corporación, o por usuarios sin corporación
 * dentro del mismo servicio de emergencia.
 */
final class IncidentRef
{
    /**
     * @return array{base: int, dispatch: ?int, row: ?array<string, mixed>}
     */
    public static function parse(string $ref): array
    {
        if (preg_match('/^d(\d+)$/', $ref, $m) === 1) {
            $row = model(IncidentDispatchModel::class)->find((int) $m[1])
                ?? throw PageNotFoundException::forPageNotFound();

            self::authorizeDispatch($row);

            return ['base' => (int) $row['base_incident_id'], 'dispatch' => (int) $row['id'], 'row' => $row];
        }

        if (! ctype_digit($ref)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return ['base' => (int) $ref, 'dispatch' => null, 'row' => null];
    }

    /**
     * Clave de la URL para un base o un hijo.
     */
    public static function key(int $base, ?int $dispatch): string
    {
        return $dispatch === null ? (string) $base : 'd' . $dispatch;
    }

    /**
     * Filtra los registros de Avisos y Notas: el base ve solo los suyos (dispatch_id vacío); un hijo ve los del base
     * y los propios.
     */
    public static function scope(mixed $builder, ?int $dispatch, string $column = 'dispatch_id'): mixed
    {
        if ($dispatch === null) {
            return $builder->where($column, null);
        }

        return $builder->groupStart()->where($column, null)->orWhere($column, $dispatch)->groupEnd();
    }

    /**
     * El despachador solo ve los hijos de su corporación.
     *
     * @param array<string, mixed> $row
     */
    private static function authorizeDispatch(array $row): void
    {
        $user = auth()->user();

        // El supervisor ve los despachos de todas las corporaciones.
        if ($user !== null && $user->can('incidents.supervise')) {
            return;
        }

        $userCorporation = self::userCorporationId();

        if ($userCorporation !== null && (int) $row['corporation_id'] !== $userCorporation) {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    public static function userCorporationId(): ?int
    {
        $userId = auth()->id();

        if ($userId === null) {
            return null;
        }

        return model(UserModel::class)->corporationIdOf((int) $userId);
    }
}
