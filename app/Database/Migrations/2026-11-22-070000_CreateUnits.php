<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Unidades: pertenecen a una corporación. Código = código de la corporación + "-" + consecutivo
 * (consecutivo por corporación). Permisos para el rol Administrador.
 */
class CreateUnits extends Migration
{
    private const PERMISSIONS = ['units.view', 'units.create', 'units.edit', 'units.delete'];

    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'corporation_id' => ['type' => 'INT', 'unsigned' => true],
            'consecutive'    => ['type' => 'INT', 'unsigned' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 40],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['corporation_id', 'consecutive']);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('units', false, ['ENGINE' => 'InnoDB']);

        $this->db->query('ALTER TABLE units ADD CONSTRAINT units_corporation_fk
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

        $this->forge->dropTable('units', true);
    }
}
