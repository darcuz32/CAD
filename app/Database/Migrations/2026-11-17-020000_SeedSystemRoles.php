<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Seeds the three system roles and their permissions.
 *
 * Roles live in the database (auth_roles / auth_role_permissions) and are
 * edited on the Roles page. The definitions below are only the starting point.
 *
 * Re-running this migration on a database that already has roles:
 *  - system roles are updated to the definitions below,
 *  - their permissions are rebuilt from the definitions below,
 *  - permissions no longer in the catalogue are removed,
 *  - system roles that are not listed below are removed and their users
 *    are moved to 'operador'.
 * Custom roles (is_system = 0) are never touched.
 */
class SeedSystemRoles extends Migration
{
    /** Permission applied to every permission in the catalogue, now and later. */
    private const ALL = '*';

    /**
     * Permission catalogue. Permissions are defined in code because the code checks them.
     *
     * @var array<string, string>
     */
    private const CATALOGUE = [
        'home.view'                => 'Ver la página de inicio',

        'users.view'               => 'Ver la lista de usuarios',
        'users.create'             => 'Añadir usuarios',
        'users.edit'               => 'Editar usuarios',
        'users.delete'             => 'Eliminar usuarios',
        'users.assign-permissions' => 'Asignar roles y permisos adicionales a usuarios',

        'roles.view'               => 'Ver roles y sus permisos',
        'roles.create'             => 'Añadir roles',
        'roles.edit'               => 'Editar roles (incluido eliminarlos)',
        'incident_types.view'   => 'Ver tipos de incidentes',
        'incident_types.create' => 'Añadir tipos de incidentes',
        'incident_types.edit'   => 'Editar tipos de incidentes',
        'incident_types.delete' => 'Eliminar tipos de incidentes',

        'incident_subtypes.view'   => 'Ver subtipos de incidentes',
        'incident_subtypes.create' => 'Añadir subtipos de incidentes',
        'incident_subtypes.edit'   => 'Editar subtipos de incidentes',
        'incident_subtypes.delete' => 'Eliminar subtipos de incidentes',

        'corporations.view'   => 'Ver corporaciones',
        'corporations.create' => 'Añadir corporaciones',
        'corporations.edit'   => 'Editar corporaciones',
        'corporations.delete' => 'Eliminar corporaciones',
        'reception_modes.view'   => 'Ver modos de recepción',
        'reception_modes.create' => 'Añadir modos de recepción',
        'reception_modes.edit'   => 'Editar modos de recepción',
        'reception_modes.delete' => 'Eliminar modos de recepción',

        'incidents.view'   => 'Ver incidentes',
        'incidents.create' => 'Crear incidentes',
        'incidents.edit'   => 'Completar y editar incidentes',
        'incidents.cancel' => 'Cancelar folios de incidentes',
    ];

    /**
     * The three system roles and the permissions they start with.
     *
     * @var array<string, array{title: string, description: string, permissions: list<string>}>
     */
    private const ROLES = [
        'superadmin' => [
            'title'       => 'Superadmin',
            'description' => 'Tiene todos los permisos, incluidos los que se añadan en el futuro.',
            'permissions' => [self::ALL],
        ],
        'admin' => [
            'title'       => 'Administrador',
            'description' => 'Tiene todos los permisos que existen actualmente.',
            'permissions' => [
                'home.view',
                'users.view', 'users.create', 'users.edit', 'users.delete', 'users.assign-permissions',
                'roles.view', 'roles.create', 'roles.edit',
                'incident_types.view', 'incident_types.create', 'incident_types.edit', 'incident_types.delete',
                'incident_subtypes.view', 'incident_subtypes.create', 'incident_subtypes.edit', 'incident_subtypes.delete',
                'corporations.view', 'corporations.create', 'corporations.edit', 'corporations.delete',
                'reception_modes.view', 'reception_modes.create', 'reception_modes.edit', 'reception_modes.delete',
                'incidents.view', 'incidents.create', 'incidents.edit', 'incidents.cancel',
            ],
        ],
        'operador' => [
            'title'       => 'Operador',
            'description' => 'Puede ver la página de inicio.',
            'permissions' => ['home.view', 'incidents.view', 'incidents.create', 'incidents.edit', 'incidents.cancel'],
        ],
    ];

    /** Role that users of removed system roles are moved to. */
    private const DEFAULT_ROLE = 'operador';

    public function up(): void
    {
        $now     = date('Y-m-d H:i:s');
        $catalog = array_keys(self::CATALOGUE);

        // 1. Permissions that no longer exist.
        $this->db->table('auth_permissions_users')->whereNotIn('permission', $catalog)->delete();
        $this->db->table('auth_role_permissions')->whereNotIn('permission', [...$catalog, self::ALL])->delete();

        // 2. System roles that are no longer defined: move their users to the default role, then remove them.
        $obsolete = $this->db->table('auth_roles')
            ->where('is_system', 1)
            ->whereNotIn('name', array_keys(self::ROLES))
            ->get()->getResultArray();

        foreach ($obsolete as $role) {
            $userIds = array_unique(array_column(
                $this->db->table('auth_groups_users')->select('user_id')->where('group', $role['name'])->get()->getResultArray(),
                'user_id',
            ));

            foreach ($userIds as $userId) {
                $hasDefault = $this->db->table('auth_groups_users')
                    ->where('user_id', $userId)
                    ->where('group', self::DEFAULT_ROLE)
                    ->countAllResults() > 0;

                if (! $hasDefault) {
                    $this->db->table('auth_groups_users')->insert([
                        'user_id'    => $userId,
                        'group'      => self::DEFAULT_ROLE,
                        'created_at' => $now,
                    ]);
                }
            }

            $this->db->table('auth_groups_users')->where('group', $role['name'])->delete();
            $this->db->table('auth_role_permissions')->where('role_id', $role['id'])->delete();
            $this->db->table('auth_roles')->where('id', $role['id'])->delete();
        }

        // 3. Create or update the system roles, then rebuild their permissions.
        foreach (self::ROLES as $name => $definition) {
            $row = $this->db->table('auth_roles')->where('name', $name)->get()->getRowArray();

            $fields = [
                'title'       => $definition['title'],
                'description' => $definition['description'],
                'is_system'   => 1,
                'updated_at'  => $now,
            ];

            if ($row === null) {
                $this->db->table('auth_roles')->insert($fields + ['name' => $name, 'created_at' => $now]);
                $roleId = (int) $this->db->insertID();
            } else {
                $this->db->table('auth_roles')->where('id', $row['id'])->update($fields);
                $roleId = (int) $row['id'];
            }

            $this->db->table('auth_role_permissions')->where('role_id', $roleId)->delete();

            $permissions = in_array(self::ALL, $definition['permissions'], true)
                ? [self::ALL]
                : $definition['permissions'];

            foreach ($permissions as $permission) {
                $this->db->table('auth_role_permissions')->insert([
                    'role_id'    => $roleId,
                    'permission' => $permission,
                    'created_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Not reversible: the previous roles are not kept.
    }
}
