<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuthIdentityModel;
use App\Models\CorporationModel;
use App\Models\EmergencyServiceModel;
use App\Models\UserModel;
use CodeIgniter\Shield\Entities\User;
use InvalidArgumentException;
use RuntimeException;

/**
 * Creating, editing and deleting users (the Users page).
 *
 * Rules:
 *  - Deleting is logical (soft delete): the row stays, the user can no longer log in or appear.
 *  - The superadmin user cannot be deleted, and only a superadmin can edit the superadmin user.
 *  - Nobody can delete or deactivate their own account.
 *  - At least one active user must keep the permission to manage roles.
 */
final class UserAdminService
{
    private const USERNAME_PATTERN = '/^[a-zA-Z0-9.]+$/';

    public function __construct(
        private readonly UserModel $users,
        private readonly RbacService $rbac,
    ) {
    }

    /**
     * Creates an active user with the default role.
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function create(string $username, string $password, ?int $emergencyServiceId = null, ?int $corporationId = null): int
    {
        $username = trim($username);

        $this->assertUsername($username, null);
        $this->assertPassword($password);
        $this->assertServiceExists($emergencyServiceId);
        $this->assertCorporationExists($corporationId);
        // El rol por defecto es Operador: el usuario nuevo necesita servicio desde el principio.
        $this->rbac->assertServiceForRoles([config('AuthGroups')->defaultGroup], $emergencyServiceId);

        $user = new User([
            'username' => $username,
            'email'    => $username,
            'password' => $password,
        ]);

        $this->users->save($user);
        $id = (int) $this->users->getInsertID();

        $this->users->setAssignments($id, $emergencyServiceId, $corporationId);

        $entity = $this->findActive($id);
        $entity->activate();

        $this->rbac->setUserAccess($id, [config('AuthGroups')->defaultGroup], []);

        service('audit')->created('users', $id, ['username' => $username, 'active' => true]);

        return $id;
    }

    /**
     * @throws InvalidArgumentException|RuntimeException
     */
    public function update(int $id, string $username, ?string $password, bool $active, int $actorId, ?int $emergencyServiceId = null, ?int $corporationId = null): void
    {
        $this->findActive($id);
        $before = $this->snapshot($id);

        if ($this->rbac->isSuperadmin($id) && ! $this->rbac->isSuperadmin($actorId)) {
            throw new RuntimeException('Solo el superadmin puede modificar al superadmin.');
        }

        $username = trim($username);
        $this->assertUsername($username, $id);
        $this->assertServiceExists($emergencyServiceId);
        $this->rbac->assertServiceForRoles($this->rbac->userRoles($id), $emergencyServiceId);
        $this->assertCorporationExists($corporationId);
        $this->rbac->assertCorporationForRoles($this->rbac->userRoles($id), $corporationId);

        $changePassword = $password !== null && $password !== '';

        if ($changePassword) {
            $this->assertPassword($password);
        }

        if (! $active) {
            if ($id === $actorId) {
                throw new RuntimeException('No puedes desactivar tu propia cuenta.');
            }

            $this->assertNotLastManager($id);
        }

        $this->users->updateProfile($id, [
            'username'             => $username,
            'emergency_service_id' => $emergencyServiceId,
            'corporation_id'       => $corporationId,
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);

        model(AuthIdentityModel::class)->setEmailSecret($id, $username);

        $entity = $this->findActive($id);

        if ($changePassword) {
            $entity->setPassword($password);
            $this->users->save($entity);
        }

        $active ? $entity->activate() : $entity->deactivate();

        $audit = service('audit');
        $audit->updated('users', $id, $before, $this->snapshot($id));

        if ($changePassword) {
            // Only the fact of the change is logged; the password itself never is.
            $audit->log('password_change', 'users', $id);
        }
    }

    /**
     * Logical delete. The superadmin user can never be deleted.
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function delete(int $id, int $actorId): void
    {
        if ($id === $actorId) {
            throw new RuntimeException('No puedes eliminar tu propia cuenta.');
        }

        $this->findActive($id);

        if ($this->rbac->isSuperadmin($id)) {
            throw new RuntimeException('El usuario superadmin no se puede eliminar.');
        }

        $this->assertNotLastManager($id);

        $before = $this->snapshot($id);

        $this->users->delete($id);

        service('audit')->deleted('users', $id, $before);
    }

    /**
     * Fields of a user that are audited.
     *
     * @return array{username: ?string, active: bool, roles: list<string>}
     */
    private function snapshot(int $id): array
    {
        $row = $this->users->rowArray($id);

        return [
            'username'             => $row['username'] ?? null,
            'active'               => (bool) ($row['active'] ?? false),
            'emergency_service_id' => $row['emergency_service_id'] ?? null,
            'roles'                => $this->rbac->userRoles($id),
        ];
    }

    /**
     * @throws InvalidArgumentException
     */
    private function assertServiceExists(?int $emergencyServiceId): void
    {
        if ($emergencyServiceId !== null && model(EmergencyServiceModel::class)->find($emergencyServiceId) === null) {
            throw new InvalidArgumentException('El servicio de emergencia no existe.');
        }
    }

    /**
     * @return User entity of an existing, non-deleted user
     *
     * @throws RuntimeException
     */
    public function findActive(int $id): User
    {
        $user = $this->users->find($id);

        if ($user === null) {
            throw new RuntimeException('Usuario no encontrado.');
        }

        return $user;
    }

    /**
     * Refuses a change that would leave no active user able to manage roles.
     */
    private function assertNotLastManager(int $id): void
    {
        if ($this->rbac->userCan($id, RbacService::MANAGE_PERMISSION) && $this->rbac->countManagers() <= 1) {
            throw new RuntimeException('Este cambio dejaría a ningún usuario activo con el permiso para gestionar roles.');
        }
    }

    private function assertUsername(string $username, ?int $ignoreId): void
    {
        $length = mb_strlen($username);

        if ($length < 3 || $length > 30) {
            throw new InvalidArgumentException('El usuario debe tener entre 3 y 30 caracteres.');
        }

        if (preg_match(self::USERNAME_PATTERN, $username) !== 1) {
            throw new InvalidArgumentException('El usuario solo puede contener letras, números y puntos.');
        }

        if ($this->users->usernameTaken($username, $ignoreId)) {
            throw new InvalidArgumentException('Ya existe un usuario con ese nombre.');
        }
    }

    /**
     * @throws InvalidArgumentException
     */
    private function assertCorporationExists(?int $corporationId): void
    {
        if ($corporationId !== null && model(CorporationModel::class)->find($corporationId) === null) {
            throw new InvalidArgumentException('La corporación no existe.');
        }
    }

    private function assertPassword(string $password): void
    {
        $min = config('Auth')->minimumPasswordLength;

        if (mb_strlen($password) < $min) {
            throw new InvalidArgumentException("La contraseña debe tener al menos {$min} caracteres.");
        }
    }
}
