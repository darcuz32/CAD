<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Estado inicial de la app: roles del sistema y sus permisos.
 * Sin datos de prueba. El primer usuario superadmin se crea con: php spark create:admin (o el comando que use la app).
 */
class InitialStateSeeder extends Seeder
{
    /** [nombre, título, descripción, es_sistema] */
    private const ROLES = [
        ['superadmin', 'Superadmin', 'Tiene todos los permisos, incluidos los que se añadan en el futuro.', 1],
        ['admin', 'Administrador', 'Tiene todos los permisos que existen actualmente.', 1],
        ['operador', 'Operador', 'Puede ver la página de inicio.', 1],
        ['despachador', 'Despachador', 'Toma los incidentes pendientes y los despacha. Mismos permisos que Operador.', 1],
        ['coordinador', 'Coordinador', 'Mismos permisos que Supervisor; además ve el estado de las unidades de todas las corporaciones.', 1],
        ['supervisor', 'Supervisor', 'Mismos permisos que Despachador y Operador; edita cualquier incidente en cualquier estado (salvo el tipo).', 1],
    ];

    /** Permisos por rol (el rol superadmin tiene '*', que significa todos). */
    private const PERMISSIONS = [
        'superadmin' => ['*'],
        'admin' => ['attention_matrix.create', 'attention_matrix.delete', 'attention_matrix.edit', 'attention_matrix.view', 'corporations.create', 'corporations.delete', 'corporations.edit', 'corporations.view', 'emergency_services.create', 'emergency_services.delete', 'emergency_services.edit', 'emergency_services.view', 'extortion_catalogs.create', 'extortion_catalogs.delete', 'extortion_catalogs.edit', 'extortion_catalogs.view', 'home.view', 'incidents.assign_corporation', 'incidents.cancel', 'incidents.create', 'incidents.edit', 'incidents.view', 'incident_subtypes.create', 'incident_subtypes.delete', 'incident_subtypes.edit', 'incident_subtypes.view', 'incident_types.create', 'incident_types.delete', 'incident_types.edit', 'incident_types.view', 'officers.create', 'officers.delete', 'officers.edit', 'officers.view', 'reception_modes.create', 'reception_modes.delete', 'reception_modes.edit', 'reception_modes.view', 'roles.create', 'roles.edit', 'roles.view', 'units.create', 'units.delete', 'units.edit', 'units.view', 'users.assign-permissions', 'users.create', 'users.delete', 'users.edit', 'users.view'],
        'operador' => ['home.view', 'incidents.cancel', 'incidents.create', 'incidents.edit', 'incidents.view'],
        'despachador' => ['home.view', 'incidents.cancel', 'incidents.create', 'incidents.dispatch', 'incidents.edit', 'incidents.view'],
        'supervisor' => ['home.view', 'incidents.cancel', 'incidents.create', 'incidents.dispatch', 'incidents.edit', 'incidents.supervise', 'incidents.view'],
        'coordinador' => ['home.view', 'incidents.cancel', 'incidents.create', 'incidents.dispatch', 'incidents.edit', 'incidents.supervise', 'incidents.units_overview', 'incidents.view'],
    ];

    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        foreach (self::ROLES as [$name, $title, $description, $isSystem]) {
            $exists = $this->db->table('auth_roles')->where('name', $name)->countAllResults() > 0;

            if (! $exists) {
                $this->db->table('auth_roles')->insert([
                    'name'        => $name,
                    'title'       => $title,
                    'description' => $description,
                    'is_system'   => $isSystem,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }

        foreach (self::PERMISSIONS as $name => $permissions) {
            $roleId = (int) $this->db->table('auth_roles')->where('name', $name)->get()->getRow('id');

            foreach ($permissions as $permission) {
                if ($this->db->table('auth_role_permissions')->where('role_id', $roleId)->where('permission', $permission)->countAllResults() > 0) {
                    continue;
                }

                $this->db->table('auth_role_permissions')->insert([
                    'role_id'    => $roleId,
                    'permission' => $permission,
                    'created_at' => $now,
                ]);
            }
        }
    }
}
