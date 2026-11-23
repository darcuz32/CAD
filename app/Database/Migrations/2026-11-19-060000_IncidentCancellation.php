<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Cancelación de folios: motivo, fecha y usuario que cancela.
 * El estado "cancelado" se guarda en la columna status existente.
 */
class IncidentCancellation extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'cancel_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'actual_at'],
            'cancelled_at'  => ['type' => 'DATETIME', 'null' => true, 'after' => 'cancel_reason'],
            'cancelled_by'  => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'cancelled_at'],
        ]);

        $role = $this->db->table('auth_roles')->where('name', 'admin')->get()->getRowArray();

        if ($role !== null) {
            $exists = $this->db->table('auth_role_permissions')
                ->where('role_id', $role['id'])
                ->where('permission', 'incidents.cancel')
                ->countAllResults() > 0;

            if (! $exists) {
                $this->db->table('auth_role_permissions')->insert([
                    'role_id'    => $role['id'],
                    'permission' => 'incidents.cancel',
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
                ->where('permission', 'incidents.cancel')
                ->delete();
        }

        $this->forge->dropColumn('incidents', ['cancel_reason', 'cancelled_at', 'cancelled_by']);
    }
}
