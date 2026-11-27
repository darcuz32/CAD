<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuthGroupUserModel;
use App\Models\AuthPermissionUserModel;
use App\Models\AuthRoleModel;
use App\Models\AuthRolePermissionModel;
use App\Models\UserModel;
use CodeIgniter\Shield\Authorization\PermissionMatcher;
use InvalidArgumentException;
use RuntimeException;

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
        $grants = [];

        foreach (model(AuthRolePermissionModel::class)->allGrantsOrdered() as $row) {
            $grants[(int) $row['role_id']][] = $row['permission'];
        }

        $members = model(AuthGroupUserModel::class)->memberCounts();

        return array_map(
            fn (array $role): array => $this->shapeRole($role, $grants, $members),
            model(AuthRoleModel::class)->allOrdered(),
        );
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

        if (model(AuthRoleModel::class)->nameExists($name)) {
            throw new InvalidArgumentException('Ya existe un rol con ese nombre.');
        }

        $id = $this->transact(function () use ($name, $title, $description, $permissions): int {
            $now = date('Y-m-d H:i:s');

            $id = model(AuthRoleModel::class)->insertRole([
                'name'        => $name,
                'title'       => $title,
                'description' => $description,
                'is_system'   => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            model(AuthRolePermissionModel::class)->replaceForRole($id, $permissions);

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
            model(AuthRoleModel::class)->updateRole($id, [
                'title'       => $title,
                'description' => $description,
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);

            model(AuthRolePermissionModel::class)->replaceForRole($id, $permissions);
        });

        service('audit')->updated('roles', $id, $before, $this->roleSnapshot($id));
    }

    /** Rol que exige una corporación asignada al usuario (despachos por corporación). */
    public const DISPATCHER_ROLE = 'despachador';

    /**
     * @param list<string> $roleNames
     *
     * @throws InvalidArgumentException
     */
    public function assertCorporationForRoles(array $roleNames, ?int $corporationId): void
    {
        if (in_array(self::DISPATCHER_ROLE, $roleNames, true) && $corporationId === null) {
            throw new InvalidArgumentException('El rol Despachador requiere una corporación asignada al usuario.');
        }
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
        // Operador y Despachador trabajan dentro de un servicio de emergencia.
        if (array_intersect([self::OPERATOR_ROLE, 'despachador'], $roleNames) !== [] && $emergencyServiceId === null) {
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
            model(AuthGroupUserModel::class)->deleteByGroup($role['name']);
            model(AuthRolePermissionModel::class)->deleteForRole($id);
            model(AuthRoleModel::class)->deleteRole($id);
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
        return array_values(array_unique(model(AuthGroupUserModel::class)->rolesOfUser($userId)));
    }

    /**
     * Extra permissions granted directly to this user.
     *
     * @return list<string>
     */
    public function userDirectPermissions(int $userId): array
    {
        return array_values(array_unique(model(AuthPermissionUserModel::class)->permissionsOfUser($userId)));
    }

    /**
     * Permissions the user gets through their roles.
     *
     * @return list<string>
     */
    public function userRolePermissions(int $userId): array
    {
        return $this->expand(model(AuthRolePermissionModel::class)->permissionsForUser($userId));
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
        $known = model(AuthRoleModel::class)->names();

        foreach ($roleNames as $name) {
            if (! in_array($name, $known, true)) {
                throw new InvalidArgumentException("Rol desconocido: {$name}");
            }
        }

        $users = model(UserModel::class);

        // El rol Operador exige un servicio de emergencia asignado al usuario.
        $this->assertServiceForRoles($roleNames, $users->serviceIdOf($userId));
        $this->assertCorporationForRoles($roleNames, $users->corporationIdOf($userId));

        // Only one active user may be superadmin.
        if (in_array('superadmin', $roleNames, true)
            && model(AuthGroupUserModel::class)->otherActiveMembers('superadmin', $userId) > 0) {
            throw new InvalidArgumentException('Solo puede haber un usuario superadmin. Quita antes ese rol al otro usuario.');
        }

        $permissions = $this->validPermissions($permissions);

        $before = ['roles' => $this->userRoles($userId), 'permissions' => $this->userDirectPermissions($userId)];

        $this->transact(function () use ($userId, $roleNames, $permissions): void {
            $now        = date('Y-m-d H:i:s');
            $memberships = model(AuthGroupUserModel::class);
            $grants      = model(AuthPermissionUserModel::class);

            $memberships->deleteForUser($userId);
            foreach (array_unique($roleNames) as $name) {
                $memberships->insertMembership($userId, $name, $now);
            }

            $grants->deleteForUser($userId);
            foreach ($permissions as $permission) {
                $grants->insertPermission($userId, $permission, $now);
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
            'permissions' => $this->expand(model(AuthRolePermissionModel::class)->permissionsOfRole($roleId)),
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
        return model(UserModel::class)->countManagers(self::MANAGE_PERMISSION, self::ALL_PERMISSIONS);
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
        return model(AuthRolePermissionModel::class)->hasAll($roleId, self::ALL_PERMISSIONS);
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
        try {
            return model(AuthRoleModel::class)->transaction(function () use ($work): mixed {
                $result = $work();

                if ($this->countManagers() < 1) {
                    throw new RuntimeException('Este cambio dejaría a ningún usuario activo con el permiso "' . self::MANAGE_PERMISSION . '".');
                }

                return $result;
            }, 'No se pudieron guardar los cambios. Inténtalo de nuevo.');
        } finally {
            $this->grantCache = [];
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findRoleRow(int $id): ?array
    {
        return model(AuthRoleModel::class)->find($id);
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
