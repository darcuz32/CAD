<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Permisos de cada rol (tabla auth_role_permissions). "*" significa todos los permisos del catálogo.
 */
class AuthRolePermissionModel extends Model
{
    protected $table          = 'auth_role_permissions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Todas las concesiones de todos los roles, ordenadas por permiso.
     *
     * @return list<array{role_id: int|string, permission: string}>
     */
    public function allGrantsOrdered(): array
    {
        return $this->db->table($this->table)->orderBy('permission', 'ASC')->get()->getResultArray();
    }

    /**
     * Permisos guardados de un rol.
     *
     * @return list<string>
     */
    public function permissionsOfRole(int $roleId): array
    {
        return array_column(
            $this->db->table($this->table)->select('permission')->where('role_id', $roleId)->get()->getResultArray(),
            'permission',
        );
    }

    public function hasAll(int $roleId, string $allPermission): bool
    {
        return $this->db->table($this->table)
            ->where('role_id', $roleId)
            ->where('permission', $allPermission)
            ->countAllResults() > 0;
    }

    /**
     * Sustituye los permisos de un rol.
     *
     * @param list<string> $permissions
     */
    public function replaceForRole(int $roleId, array $permissions): void
    {
        $this->deleteForRole($roleId);

        foreach ($permissions as $permission) {
            $this->db->table($this->table)->insert([
                'role_id'    => $roleId,
                'permission' => $permission,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function deleteForRole(int $roleId): void
    {
        $this->db->table($this->table)->where('role_id', $roleId)->delete();
    }

    /**
     * Permisos que un usuario recibe a través de sus roles (sin expandir "*").
     *
     * @return list<string>
     */
    public function permissionsForUser(int $userId): array
    {
        $rows = $this->db->table('auth_groups_users g')
            ->select('rp.permission')
            ->join('auth_roles r', 'r.name = g.group')
            ->join('auth_role_permissions rp', 'rp.role_id = r.id')
            ->where('g.user_id', $userId)
            ->get()->getResultArray();

        return array_column($rows, 'permission');
    }
}
