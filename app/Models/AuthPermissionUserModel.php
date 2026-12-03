<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Permisos concedidos directamente a un usuario (tabla auth_permissions_users de Shield).
 */
class AuthPermissionUserModel extends Model
{
    protected $table          = 'auth_permissions_users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * @return list<string>
     */
    public function permissionsOfUser(int $userId): array
    {
        return array_column(
            $this->db->table($this->table)->where('deleted_at', null)->select('permission')->where('user_id', $userId)->get()->getResultArray(),
            'permission',
        );
    }

    public function deleteForUser(int $userId): void
    {
        $this->db->table($this->table)->where('deleted_at', null)->where('user_id', $userId)->update(['deleted_at' => date('Y-m-d H:i:s')]);
    }

    public function insertPermission(int $userId, string $permission, string $createdAt): void
    {
        $this->db->table($this->table)->insert(['user_id' => $userId, 'permission' => $permission, 'created_at' => $createdAt]);
    }
}
