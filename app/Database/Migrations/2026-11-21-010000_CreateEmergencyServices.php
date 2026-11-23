<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Catálogo de servicios de emergencia (teléfono y nombre).
 */
class CreateEmergencyServices extends Migration
{
    private const PERMISSIONS = [
        'emergency_services.view',
        'emergency_services.create',
        'emergency_services.edit',
        'emergency_services.delete',
    ];

    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('emergency_services', false, ['ENGINE' => 'InnoDB']);

        // El rol Administrador recibe los permisos del catálogo (Superadmin ya tiene todos).
        $role = $this->db->table('auth_roles')->where('name', 'admin')->get()->getRowArray();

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
        $role = $this->db->table('auth_roles')->where('name', 'admin')->get()->getRowArray();

        if ($role !== null) {
            $this->db->table('auth_role_permissions')
                ->where('role_id', $role['id'])
                ->whereIn('permission', self::PERMISSIONS)
                ->delete();
        }

        $this->forge->dropTable('emergency_services', true);
    }
}
