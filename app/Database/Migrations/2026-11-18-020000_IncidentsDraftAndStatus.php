<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Los incidentes se crean primero solo con su folio (borrador "Pendiente")
 * y los datos se completan después. Por eso hora, tipo y prioridad pasan a ser opcionales
 * en la base de datos; la aplicación los exige al guardar.
 */
class IncidentsDraftAndStatus extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('incidents', [
            'called_at'        => ['type' => 'DATETIME', 'null' => true],
            'incident_type_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'priority'         => ['type' => 'TINYINT', 'unsigned' => true, 'constraint' => 1, 'null' => true],
        ]);

        $this->forge->addColumn('incidents', [
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pendiente', 'after' => 'reviewed'],
        ]);

        $role = $this->db->table('auth_roles')->where('name', 'admin')->get()->getRowArray();

        if ($role !== null) {
            $exists = $this->db->table('auth_role_permissions')
                ->where('role_id', $role['id'])
                ->where('permission', 'incidents.edit')
                ->countAllResults() > 0;

            if (! $exists) {
                $this->db->table('auth_role_permissions')->insert([
                    'role_id'    => $role['id'],
                    'permission' => 'incidents.edit',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', 'status');

        $role = $this->db->table('auth_roles')->where('name', 'admin')->get()->getRowArray();

        if ($role !== null) {
            $this->db->table('auth_role_permissions')
                ->where('role_id', $role['id'])
                ->where('permission', 'incidents.edit')
                ->delete();
        }
    }
}
