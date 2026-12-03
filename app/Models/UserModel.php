<?php

declare(strict_types=1);

namespace App\Models;

use App\Entities\User as AppUser;
use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Database\BaseBuilder;

class UserModel extends ShieldUserModel
{
    // Users are returned as App\Entities\User so can() uses the database-backed RBAC.
    protected $returnType = AppUser::class;

    protected function initialize(): void
    {
        parent::initialize();

        $this->allowedFields = [
            ...$this->allowedFields,

            // 'first_name',
        ];
    }

    protected function saveEmailIdentity(array $data): array
    {
        if ($this->tempUser !== null) {
            $this->tempUser->email = $this->tempUser->username;
        }

        return parent::saveEmailIdentity($data);
    }

    public function findByCredentials(array $credentials): ?User
    {
        if (isset($credentials['username'])) {
            $credentials['email'] = $credentials['username'];
            unset($credentials['username']);
        }

        return parent::findByCredentials($credentials);
    }

    /**
     * Subconsulta de los nombres de los roles (grupos) de cada usuario, separados por coma.
     */
    public function groupNamesSql(): string
    {
        return '(SELECT GROUP_CONCAT(g.`group` ORDER BY g.`group` SEPARATOR \', \')
                  FROM auth_groups_users g WHERE g.user_id = u.id AND g.deleted_at IS NULL)';
    }

    /**
     * Subconsulta de la última fecha de inicio de sesión exitoso (Shield: auth_logins, success = 1).
     */
    public function lastLoginSql(): string
    {
        return '(SELECT MAX(l.date) FROM auth_logins l
                  WHERE l.user_id = u.id AND l.success = 1)';
    }

    /**
     * Consulta base de la tabla de usuarios (DataTables), sin eliminados.
     */
    public function dataTableQuery(): BaseBuilder
    {
        $groups    = $this->groupNamesSql();
        $lastLogin = $this->lastLoginSql();

        return $this->db->table('users u')
            ->select("u.id, u.username,
                      {$groups} AS group_names,
                      {$lastLogin} AS last_login,
                      u.active, u.created_at", false)
            ->where('u.deleted_at', null);
    }

    /**
     * Corporación asignada al usuario, o null.
     */
    public function corporationIdOf(int $id): ?int
    {
        $value = $this->db->table($this->table)->select('corporation_id')->where('id', $id)->get()->getRow('corporation_id');

        return $value === null ? null : (int) $value;
    }

    /**
     * Servicio de emergencia asignado al usuario, o null.
     */
    public function serviceIdOf(int $id): ?int
    {
        $value = $this->db->table($this->table)->select('emergency_service_id')->where('id', $id)->get()->getRow('emergency_service_id');

        return $value === null ? null : (int) $value;
    }

    /**
     * Usuarios activos que tienen el permiso indicado, directo o por un rol (un rol con "*" lo tiene todo).
     */
    public function countManagers(string $permission, string $allPermission): int
    {
        $sql = 'SELECT COUNT(DISTINCT u.id) AS total
                  FROM users u
                 WHERE u.deleted_at IS NULL
                   AND (
                        EXISTS (SELECT 1 FROM auth_permissions_users p
                                 WHERE p.user_id = u.id AND p.permission = ? AND p.deleted_at IS NULL)
                     OR EXISTS (SELECT 1 FROM auth_groups_users g
                                  JOIN auth_roles r ON r.name = g.group AND r.deleted_at IS NULL
                                  JOIN auth_role_permissions rp ON rp.role_id = r.id
                                 WHERE g.user_id = u.id AND g.deleted_at IS NULL AND rp.deleted_at IS NULL AND rp.permission IN (?, ?))
                   )';

        return (int) $this->db->query($sql, [$permission, $permission, $allPermission])->getRow()->total;
    }

    /**
     * Asigna el servicio de emergencia y la corporación del usuario (alta o cambio).
     */
    public function setAssignments(int $id, ?int $serviceId, ?int $corporationId): void
    {
        $this->db->table($this->table)->where('id', $id)->update([
            'emergency_service_id' => $serviceId,
            'corporation_id'       => $corporationId,
        ]);
    }

    /**
     * Actualiza columnas del usuario por id (nombre, asignaciones, fecha de cambio).
     *
     * @param array<string, mixed> $data
     */
    public function updateProfile(int $id, array $data): void
    {
        $this->db->table($this->table)->where('id', $id)->update($data);
    }

    /**
     * Fila cruda del usuario (para auditoría), o un arreglo vacío.
     *
     * @return array<string, mixed>
     */
    public function rowArray(int $id): array
    {
        return $this->db->table($this->table)->where('id', $id)->get()->getRowArray() ?? [];
    }

    /**
     * Indica si otro usuario (distinto de $ignoreId) ya usa ese nombre.
     */
    public function usernameTaken(string $username, ?int $ignoreId): bool
    {
        $query = $this->db->table($this->table)->where('username', $username);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        return $query->countAllResults() > 0;
    }

}
