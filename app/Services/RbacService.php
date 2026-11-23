<?php

declare(strict_types=1);

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Shield\Authorization\PermissionMatcher;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Dynamic roles and per-user permissions.
 *
 *   Permission catalogue  config/AuthGroups.php -> $permissions (code-defined, cannot be edited in the UI)
 *   Roles                 auth_roles, auth_role_permissions (editable)
 *   User -> roles         auth_groups_users (Shield table; group = role name)
 *   User -> extra perms   auth_permissions_users (Shield table)
 *
 * Use service('rbac') everywhere. $user->can() is answered from here too (see App\Entities\User).
 */
final class RbacService
{
    /** Permission needed to change roles; at least one active user must keep it. */
    public const MANAGE_PERMISSION = 'roles.edit';

    /** Stored in auth_role_permissions to mean "every permission in the catalogue, now and later". */
    public const ALL_PERMISSIONS = '*';

    private const NAME_PATTERN = '/^[a-z][a-z0-9_-]{1,63}$/';

    /** @var array<int, list<string>> user id => grants, cached per request */
    private array $grantCache = [];

    public function __construct(private readonly BaseConnection $db)
    {
    }

    // ------------------------------------------------------------------
    // Catalogue
    // ------------------------------------------------------------------

    /**
     * @return array<string, string> permission => description
     */
    public function catalogue(): array
    {
        return config('AuthGroups')->permissions;
    }

    // ------------------------------------------------------------------
    // Roles
    // ------------------------------------------------------------------

    /**
     * @return list<array{id: int, name: string, title: string, description: ?string, is_system: bool, permissions: list<string>, members: int}>
     */
    public function roles(): array
    {
        $roles = $this->db->table('auth_roles')
            ->orderBy('is_system', 'DESC')
            ->orderBy('name', 'ASC')
            ->get()->getResultArray();

        $grants = [];

        foreach ($this->db->table('auth_role_permissions')->orderBy('permission', 'ASC')->get()->getResultArray() as $row) {
            $grants[(int) $row['role_id']][] = $row['permission'];
        }

        $members = [];

        $rows = $this->db->query(
            'SELECT g.`group` AS name, COUNT(DISTINCT g.user_id) AS total
               FROM auth_groups_users g
               JOIN users u ON u.id = g.user_id AND u.deleted_at IS NULL
              GROUP BY g.`group`',
        )->getResultArray();

        foreach ($rows as $row) {
            $members[$row['name']] = (int) $row['total'];
        }

        return array_map(fn (array $role): array => $this->shapeRole($role, $grants, $members), $roles);
    }

    /**
     * @return array{id: int, name: string, title: string, description: ?string, is_system: bool, permissions: list<string>, members: int}|null
     */
    public function role(int $id): ?array
    {
        foreach ($this->roles() as $role) {
            if ($role['id'] === $id) {
                return $role;
            }
        }

        return null;
    }

    /**
     * @param list<string> $permissions
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function createRole(string $name, string $title, ?string $description, array $permissions): int
    {
        $name  = strtolower(trim($name));
        $title = $this->cleanTitle($title);
        $description = $this->cleanDescription($description);
        $permissions = $this->validPermissions($permissions);

        if (preg_match(self::NAME_PATTERN, $name) !== 1) {
            throw new InvalidArgumentException('El nombre debe tener entre 2 y 64 caracteres: letras minúsculas, números, "_" o "-", y empezar por una letra.');
        }

        if ($this->db->table('auth_roles')->where('name', $name)->countAllResults() > 0) {
            throw new InvalidArgumentException('Ya existe un rol con ese nombre.');
        }

        $id = $this->transact(function () use ($name, $title, $description, $permissions): int {
            $now = date('Y-m-d H:i:s');

            $this->db->table('auth_roles')->insert([
                'name'        => $name,
                'title'       => $title,
                'description' => $description,
                'is_system'   => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            $id = (int) $this->db->insertID();
            $this->writeRolePermissions($id, $permissions);

            return $id;
        });

        service('audit')->created('roles', $id, ['name' => $name, 'title' => $title, 'description' => $description, 'permissions' => $permissions]);

        return $id;
    }

    /**
     * The name is the role's identity (it is stored on users) and cannot be changed.
     *
     * @param list<string> $permissions
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function updateRole(int $id, string $title, ?string $description, array $permissions): void
    {
        if ($this->findRoleRow($id) === null) {
            throw new InvalidArgumentException('Rol no encontrado.');
        }

        $title       = $this->cleanTitle($title);
        $description = $this->cleanDescription($description);
        $permissions = $this->validPermissions($permissions);

        // A role with every permission keeps it; its checkboxes are not editable.
        if ($this->hasAllPermissions($id)) {
            $permissions = [self::ALL_PERMISSIONS];
        }

        $before = $this->roleSnapshot($id);

        $this->transact(function () use ($id, $title, $description, $permissions): void {
            $this->db->table('auth_roles')->where('id', $id)->update([
                'title'       => $title,
                'description' => $description,
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);

            $this->writeRolePermissions($id, $permissions);
        });

        service('audit')->updated('roles', $id, $before, $this->roleSnapshot($id));
    }

    /** Rol que exige que el usuario tenga un servicio de emergencia asignado. */
    public const OPERATOR_ROLE = 'operador';

    /**
     * Un usuario con el rol Operador debe tener un servicio de emergencia asignado.
     *
     * @param list<string> $roleNames
     *
     * @throws InvalidArgumentException
     */
    public function assertServiceForRoles(array $roleNames, ?int $emergencyServiceId): void
    {
        if (in_array(self::OPERATOR_ROLE, $roleNames, true) && $emergencyServiceId === null) {
            throw new InvalidArgumentException('El rol Operador requiere un servicio de emergencia. Asígnalo al usuario antes.');
        }
    }

    /**
     * Deletes a custom role. Users who had it simply lose it. System roles cannot be deleted.
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function deleteRole(int $id): void
    {
        $role = $this->findRoleRow($id);

        if ($role === null) {
            throw new InvalidArgumentException('Rol no encontrado.');
        }

        if ((bool) $role['is_system']) {
            throw new InvalidArgumentException('Los roles del sistema no se pueden eliminar. Puedes editar sus permisos.');
        }

        $before = $this->roleSnapshot($id);

        $this->transact(function () use ($id, $role): void {
            $this->db->table('auth_groups_users')->where('group', $role['name'])->delete();
            $this->db->table('auth_role_permissions')->where('role_id', $id)->delete();
            $this->db->table('auth_roles')->where('id', $id)->delete();
        });

        service('audit')->deleted('roles', $id, $before);
    }

    // ------------------------------------------------------------------
    // Per-user access
    // ------------------------------------------------------------------

    public function isSuperadmin(int $userId): bool
    {
        return in_array('superadmin', $this->userRoles($userId), true);
    }

    /**
     * @return list<string> role names the user has
     */
    public function userRoles(int $userId): array
    {
        $rows = $this->db->table('auth_groups_users')->select('group')->where('user_id', $userId)->get()->getResultArray();

        return array_values(array_unique(array_column($rows, 'group')));
    }

    /**
     * Extra permissions granted directly to this user.
     *
     * @return list<string>
     */
    public function userDirectPermissions(int $userId): array
    {
        $rows = $this->db->table('auth_permissions_users')->select('permission')->where('user_id', $userId)->get()->getResultArray();

        return array_values(array_unique(array_column($rows, 'permission')));
    }

    /**
     * Permissions the user gets through their roles.
     *
     * @return list<string>
     */
    public function userRolePermissions(int $userId): array
    {
        $rows = $this->db->table('auth_groups_users g')
            ->select('rp.permission')
            ->join('auth_roles r', 'r.name = g.group')
            ->join('auth_role_permissions rp', 'rp.role_id = r.id')
            ->where('g.user_id', $userId)
            ->get()->getResultArray();

        return $this->expand(array_column($rows, 'permission'));
    }

    /**
     * Replaces the user's roles and extra permissions in one transaction.
     *
     * @param list<string> $roleNames
     * @param list<string> $permissions
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function setUserAccess(int $userId, array $roleNames, array $permissions): void
    {
        $known = array_column($this->db->table('auth_roles')->select('name')->get()->getResultArray(), 'name');

        foreach ($roleNames as $name) {
            if (! in_array($name, $known, true)) {
                throw new InvalidArgumentException("Rol desconocido: {$name}");
            }
        }

        // El rol Operador exige un servicio de emergencia asignado al usuario.
        $currentService = $this->db->table('users')->select('emergency_service_id')->where('id', $userId)->get()->getRow('emergency_service_id');
        $this->assertServiceForRoles($roleNames, $currentService === null ? null : (int) $currentService);

        // Only one active user may be superadmin.
        if (in_array('superadmin', $roleNames, true)) {
            $others = $this->db->table('auth_groups_users g')
                ->join('users u', 'u.id = g.user_id AND u.deleted_at IS NULL')
                ->where('g.group', 'superadmin')
                ->where('g.user_id !=', $userId)
                ->countAllResults();

            if ($others > 0) {
                throw new InvalidArgumentException('Solo puede haber un usuario superadmin. Quita antes ese rol al otro usuario.');
            }
        }

        $permissions = $this->validPermissions($permissions);

        $before = ['roles' => $this->userRoles($userId), 'permissions' => $this->userDirectPermissions($userId)];

        $this->transact(function () use ($userId, $roleNames, $permissions): void {
            $now = date('Y-m-d H:i:s');

            $this->db->table('auth_groups_users')->where('user_id', $userId)->delete();
            foreach (array_unique($roleNames) as $name) {
                $this->db->table('auth_groups_users')->insert(['user_id' => $userId, 'group' => $name, 'created_at' => $now]);
            }

            $this->db->table('auth_permissions_users')->where('user_id', $userId)->delete();
            foreach ($permissions as $permission) {
                $this->db->table('auth_permissions_users')->insert(['user_id' => $userId, 'permission' => $permission, 'created_at' => $now]);
            }
        });

        service('audit')->updated('user_access', $userId, $before, [
            'roles'       => array_values(array_unique($roleNames)),
            'permissions' => $permissions,
        ]);
    }

    /**
     * @return array{name: string, title: string, description: ?string, permissions: list<string>}
     */
    private function roleSnapshot(int $roleId): array
    {
        $role = $this->findRoleRow($roleId) ?? [];

        return [
            'name'        => $role['name'] ?? null,
            'title'       => $role['title'] ?? null,
            'description' => $role['description'] ?? null,
            'permissions' => $this->expand(array_column(
                $this->db->table('auth_role_permissions')->select('permission')->where('role_id', $roleId)->get()->getResultArray(),
                'permission',
            )),
        ];
    }

    /**
     * Whether any of the given permissions is granted to the user (direct or through a role).
     * Same semantics as Shield's can(), including wildcard grants.
     */
    public function userCan(int $userId, string ...$permissions): bool
    {
        $grants = $this->grantsFor($userId);

        foreach ($permissions as $permission) {
            if (PermissionMatcher::matches(strtolower($permission), $grants)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Number of active users who can manage roles. Used to prevent lockouts.
     */
    public function countManagers(): int
    {
        $sql = 'SELECT COUNT(DISTINCT u.id) AS total
                  FROM users u
                 WHERE u.deleted_at IS NULL
                   AND (
                        EXISTS (SELECT 1 FROM auth_permissions_users p
                                 WHERE p.user_id = u.id AND p.permission = ?)
                     OR EXISTS (SELECT 1 FROM auth_groups_users g
                                  JOIN auth_roles r ON r.name = g.group
                                  JOIN auth_role_permissions rp ON rp.role_id = r.id
                                 WHERE g.user_id = u.id AND rp.permission IN (?, ?))
                   )';

        $manage = self::MANAGE_PERMISSION;

        return (int) $this->db->query($sql, [$manage, $manage, self::ALL_PERMISSIONS])->getRow()->total;
    }

    /**
     * Turns the "*" grant into the full catalogue, so new permissions are included automatically.
     *
     * @param list<string> $permissions
     *
     * @return list<string>
     */
    private function expand(array $permissions): array
    {
        if (in_array(self::ALL_PERMISSIONS, $permissions, true)) {
            $permissions = [...$permissions, ...array_keys($this->catalogue())];
        }

        return array_values(array_unique(array_diff($permissions, [self::ALL_PERMISSIONS])));
    }

    private function hasAllPermissions(int $roleId): bool
    {
        return $this->db->table('auth_role_permissions')
            ->where('role_id', $roleId)
            ->where('permission', self::ALL_PERMISSIONS)
            ->countAllResults() > 0;
    }

    // ------------------------------------------------------------------
    // Internals
    // ------------------------------------------------------------------

    /**
     * @return list<string>
     */
    private function grantsFor(int $userId): array
    {
        if (! isset($this->grantCache[$userId])) {
            $this->grantCache[$userId] = array_values(array_unique(array_merge(
                $this->userDirectPermissions($userId),
                $this->userRolePermissions($userId),
            )));
        }

        return $this->grantCache[$userId];
    }

    /**
     * Runs the writes in a transaction. Rolls back if they would leave nobody able to manage roles.
     *
     * @template T
     *
     * @param callable(): T $work
     *
     * @return T
     */
    private function transact(callable $work): mixed
    {
        $this->db->transStart();

        try {
            $result = $work();

            if ($this->countManagers() < 1) {
                throw new RuntimeException('Este cambio dejaría a ningún usuario activo con el permiso "' . self::MANAGE_PERMISSION . '".');
            }

            $this->db->transComplete();
        } catch (Throwable $e) {
            $this->db->transRollback();
            $this->grantCache = [];

            throw $e;
        }

        $this->grantCache = [];

        if (! $this->db->transStatus()) {
            throw new RuntimeException('No se pudieron guardar los cambios. Inténtalo de nuevo.');
        }

        return $result;
    }

    /**
     * @param list<string> $permissions
     */
    private function writeRolePermissions(int $roleId, array $permissions): void
    {
        $this->db->table('auth_role_permissions')->where('role_id', $roleId)->delete();

        foreach ($permissions as $permission) {
            $this->db->table('auth_role_permissions')->insert([
                'role_id'    => $roleId,
                'permission' => $permission,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findRoleRow(int $id): ?array
    {
        return $this->db->table('auth_roles')->where('id', $id)->get()->getRowArray();
    }

    /**
     * @param list<string>            $permissions
     *
     * @return list<string>
     *
     * @throws InvalidArgumentException
     */
    private function validPermissions(array $permissions): array
    {
        $catalogue = array_keys($this->catalogue());
        $clean     = [];

        foreach ($permissions as $permission) {
            $permission = strtolower(trim((string) $permission));

            if ($permission === '') {
                continue;
            }

            if (! in_array($permission, $catalogue, true)) {
                throw new InvalidArgumentException("Permiso desconocido: {$permission}");
            }

            $clean[$permission] = $permission;
        }

        return array_values($clean);
    }

    private function cleanTitle(string $title): string
    {
        $title = trim($title);

        if ($title === '' || mb_strlen($title) > 100) {
            throw new InvalidArgumentException('El título es obligatorio (máximo 100 caracteres).');
        }

        return $title;
    }

    private function cleanDescription(?string $description): ?string
    {
        $description = trim((string) $description);

        if (mb_strlen($description) > 255) {
            throw new InvalidArgumentException('La descripción es demasiado larga (máximo 255 caracteres).');
        }

        return $description === '' ? null : $description;
    }

    /**
     * @param array<string, mixed>        $role
     * @param array<int, list<string>>    $grants
     * @param array<string, int>          $members
     *
     * @return array{id: int, name: string, title: string, description: ?string, is_system: bool, permissions: list<string>, members: int}
     */
    private function shapeRole(array $role, array $grants, array $members): array
    {
        $id = (int) $role['id'];

        $stored = $grants[$id] ?? [];

        return [
            'id'              => $id,
            'name'            => $role['name'],
            'title'           => $role['title'],
            'description'     => $role['description'],
            'is_system'       => (bool) $role['is_system'],
            'all_permissions' => in_array(self::ALL_PERMISSIONS, $stored, true),
            'permissions'     => $this->expand($stored),
            'members'         => $members[$role['name']] ?? 0,
        ];
    }
}
