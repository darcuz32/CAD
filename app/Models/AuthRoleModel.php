<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Transactional;
use CodeIgniter\Model;

/**
 * Roles (tabla auth_roles). Los permisos de cada rol están en AuthRolePermissionModel.
 */
class AuthRoleModel extends Model
{
    use Transactional;

    protected $table          = 'auth_roles';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Roles: primero los del sistema, luego por nombre.
     *
     * @return list<array<string, mixed>>
     */
    public function allOrdered(): array
    {
        return $this->db->table($this->table)
            ->where('deleted_at', null)
            ->orderBy('is_system', 'DESC')
            ->orderBy('name', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Nombres de todos los roles.
     *
     * @return list<string>
     */
    public function names(): array
    {
        return array_column($this->db->table($this->table)->where('deleted_at', null)->select('name')->get()->getResultArray(), 'name');
    }

    public function nameExists(string $name): bool
    {
        return $this->db->table($this->table)->where('name', $name)->countAllResults() > 0;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function insertRole(array $data): int
    {
        $this->db->table($this->table)->insert($data);

        return (int) $this->db->insertID();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updateRole(int $id, array $data): void
    {
        $this->db->table($this->table)->where('id', $id)->update($data);
    }

    public function deleteRole(int $id): void
    {
        $this->db->table($this->table)->where('id', $id)->update(['deleted_at' => date('Y-m-d H:i:s')]);
    }
}
