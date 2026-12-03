<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Roles asignados a cada usuario (tabla auth_groups_users de Shield; el grupo es el nombre del rol).
 */
class AuthGroupUserModel extends Model
{
    protected $table          = 'auth_groups_users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Nombres de los roles de un usuario.
     *
     * @return list<string>
     */
    public function rolesOfUser(int $userId): array
    {
        return array_column(
            $this->db->table($this->table)->where('deleted_at', null)->select('group')->where('user_id', $userId)->get()->getResultArray(),
            'group',
        );
    }

    /**
     * Cuántos usuarios activos tiene cada rol: nombre => total.
     *
     * @return array<string, int>
     */
    public function memberCounts(): array
    {
        $rows = $this->db->query(
            'SELECT g.`group` AS name, COUNT(DISTINCT g.user_id) AS total
               FROM auth_groups_users g
               JOIN users u ON u.id = g.user_id AND u.deleted_at IS NULL
              WHERE g.deleted_at IS NULL
              GROUP BY g.`group`',
        )->getResultArray();

        $counts = [];

        foreach ($rows as $row) {
            $counts[$row['name']] = (int) $row['total'];
        }

        return $counts;
    }

    /**
     * Cuántos usuarios activos, distintos de este, tienen el rol indicado.
     */
    public function otherActiveMembers(string $group, int $exceptUserId): int
    {
        return $this->db->table($this->table . ' g')->where('g.deleted_at', null)
            ->join('users u', 'u.id = g.user_id AND u.deleted_at IS NULL')
            ->where('g.group', $group)
            ->where('g.user_id !=', $exceptUserId)
            ->countAllResults();
    }

    public function deleteForUser(int $userId): void
    {
        $this->db->table($this->table)->where('deleted_at', null)->where('user_id', $userId)->update(['deleted_at' => date('Y-m-d H:i:s')]);
    }

    public function insertMembership(int $userId, string $group, string $createdAt): void
    {
        $this->db->table($this->table)->insert(['user_id' => $userId, 'group' => $group, 'created_at' => $createdAt]);
    }

    /**
     * Quita un rol a todos los usuarios que lo tenían.
     */
    public function deleteByGroup(string $group): void
    {
        $this->db->table($this->table)->where('deleted_at', null)->where('group', $group)->update(['deleted_at' => date('Y-m-d H:i:s')]);
    }
}
