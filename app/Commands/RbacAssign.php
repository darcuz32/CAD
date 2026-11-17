<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use InvalidArgumentException;
use RuntimeException;

/**
 * Adds a role to a user without removing the roles they already have.
 *
 *   php spark rbac:assign admin superadmin
 *
 * Useful for bootstrapping the first manager, since the Roles admin page needs
 * a user who already has the rbac.manage permission.
 */
class RbacAssign extends BaseCommand
{
    protected $group       = 'Auth';
    protected $name        = 'rbac:assign';
    protected $description = 'Añade un rol a un usuario (conserva sus otros roles).';
    protected $usage       = 'rbac:assign <username> <role>';
    protected $arguments   = [
        'username' => 'El usuario a modificar.',
        'role'     => 'El nombre del rol a añadir (p. ej. superadmin).',
    ];

    public function run(array $params): void
    {
        [$username, $role] = [$params[0] ?? null, $params[1] ?? null];

        if ($username === null || $role === null) {
            CLI::error('Uso: php spark rbac:assign <usuario> <rol>');

            return;
        }

        $user = model(UserModel::class)->where('username', $username)->first();

        if ($user === null) {
            CLI::error("Usuario no encontrado: {$username}");

            return;
        }

        $rbac = service('rbac');

        try {
            $roles = array_unique(array_merge($rbac->userRoles((int) $user->id), [$role]));
            $rbac->setUserAccess((int) $user->id, $roles, $rbac->userDirectPermissions((int) $user->id));
        } catch (InvalidArgumentException | RuntimeException $e) {
            CLI::error($e->getMessage());

            return;
        }

        CLI::write("{$username} ahora tiene los roles: " . implode(', ', $roles), 'green');
    }
}
