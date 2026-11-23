<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * El rol Operador puede hacer todo lo del formulario de incidentes:
 * ver, crear, capturar/terminar captura y cancelar.
 * No puede editar incidentes que ya no están en Capturando (lo impide el servicio).
 */
class OperatorIncidentPermissions extends Migration
{
    private const PERMISSIONS = [
        'incidents.view',
        'incidents.create',
        'incidents.edit',
        'incidents.cancel',
    ];

    public function up(): void
    {
        $role = $this->db->table('auth_roles')->where('name', 'operador')->get()->getRowArray();

        if ($role === null) {
            return;
        }

        foreach (self::PERMISSIONS as $permission) {
            $exists = $this->db->table('auth_role_permissions')
                ->where('role_id', $role['id'])
                ->where('permission', $permission)
                ->countAllResults() > 0;

            if (! $exists) {
                $this->db->table('auth_role_permissions')->insert([
                    'role_id'    => $role['id'],
                    'permission' => $permission,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function down(): void
    {
        $role = $this->db->table('auth_roles')->where('name', 'operador')->get()->getRowArray();

        if ($role !== null) {
            $this->db->table('auth_role_permissions')
                ->where('role_id', $role['id'])
                ->whereIn('permission', self::PERMISSIONS)
                ->delete();
        }
    }
}
