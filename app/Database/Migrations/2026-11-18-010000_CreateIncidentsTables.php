<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Entidad "Incidente" y su contador de folios.
 *
 * Folio = código de la región + últimos 2 dígitos del año + consecutivo de 7 dígitos.
 * El consecutivo se reinicia cada año (incident_counters tiene una fila por año).
 */
class CreateIncidentsTables extends Migration
{
    private const PERMISSIONS = ['incidents.view', 'incidents.create'];

    public function up(): void
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'folio'              => ['type' => 'VARCHAR', 'constraint' => 40],
            'called_at'          => ['type' => 'DATETIME'],
            'incident_type_id'   => ['type' => 'INT', 'unsigned' => true],
            'incident_subtype_id'=> ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'priority'           => ['type' => 'TINYINT', 'unsigned' => true, 'constraint' => 1],
            'relevant'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'reviewed'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'         => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'updated_by'         => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('folio');
        $this->forge->addKey('incident_type_id');
        $this->forge->addKey('incident_subtype_id');
        $this->forge->addForeignKey('incident_type_id', 'incident_types', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('incident_subtype_id', 'incident_subtypes', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('incidents', true, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'year_key' => ['type' => 'CHAR', 'constraint' => 2],
            'value'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addPrimaryKey('year_key');
        $this->forge->createTable('incident_counters', true, ['ENGINE' => 'InnoDB']);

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

        $this->forge->dropTable('incidents', true);
        $this->forge->dropTable('incident_counters', true);
    }
}
