<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Catálogos de Detenidos: escolaridad, ocupación y país (solo nombre), y oficiales (persona de una corporación
 * con cargo). Permisos de oficiales para el rol Administrador.
 */
class CreateDetainedCatalogs extends Migration
{
    private const NAME_TABLES = ['schooling_levels', 'occupations', 'countries'];

    private const PERMISSIONS = ['officers.view', 'officers.create', 'officers.edit', 'officers.delete'];

    public function up(): void
    {
        foreach (self::NAME_TABLES as $table) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable($table, false, ['ENGINE' => 'InnoDB']);
        }

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'corporation_id' => ['type' => 'INT', 'unsigned' => true],
            'first_name'     => ['type' => 'VARCHAR', 'constraint' => 120],
            'paternal_surname' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'maternal_surname' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'charge'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('officers', false, ['ENGINE' => 'InnoDB']);
        $this->db->query('ALTER TABLE officers ADD CONSTRAINT officers_corporation_fk
            FOREIGN KEY (corporation_id) REFERENCES corporations (id) ON DELETE RESTRICT ON UPDATE CASCADE');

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

        $this->forge->dropTable('officers', true);

        foreach (self::NAME_TABLES as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
