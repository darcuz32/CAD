<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Subcatálogo "Subtipos de incidentes": cada subtipo pertenece a un tipo de incidente.
 * El código tiene cuatro niveles numéricos separados por puntos (0.0.0.0).
 *
 * Los permisos se conceden al rol Administrador. Superadmin los tiene por "*".
 */
class CreateIncidentSubtypesTable extends Migration
{
    private const PERMISSIONS = [
        'incident_subtypes.view',
        'incident_subtypes.create',
        'incident_subtypes.edit',
        'incident_subtypes.delete',
    ];

    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_type_id' => ['type' => 'INT', 'unsigned' => true],
            'code'             => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('incident_type_id');
        // RESTRICT: a tipo de incidente con subtipos no se puede borrar.
        $this->forge->addForeignKey('incident_type_id', 'incident_types', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('incident_subtypes', true, ['ENGINE' => 'InnoDB']);

        $role = $this->db->table('auth_roles')->where('name', 'admin')->get()->getRowArray();

        if ($role === null) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        foreach (self::PERMISSIONS as $permission) {
            $exists = $this->db->table('auth_role_permissions')
                ->where('role_id', $role['id'])
                ->where('permission', $permission)
                ->countAllResults() > 0;

            if (! $exists) {
                $this->db->table('auth_role_permissions')->insert([
                    'role_id'    => $role['id'],
                    'permission' => $permission,
                    'created_at' => $now,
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

        $this->forge->dropTable('incident_subtypes', true);
    }
}
