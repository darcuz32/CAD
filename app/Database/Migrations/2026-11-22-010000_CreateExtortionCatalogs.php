<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Catálogos de la entidad Extorsiones: tipos de teléfono, medios de contacto, tipos de extorsión,
 * identidades y bienes entregados. Todos tienen solo nombre.
 */
class CreateExtortionCatalogs extends Migration
{
    private const TABLES = ['phone_types', 'contact_means', 'extortion_types', 'identities', 'delivered_goods'];

    private const PERMISSIONS = [
        'extortion_catalogs.view',
        'extortion_catalogs.create',
        'extortion_catalogs.edit',
        'extortion_catalogs.delete',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable($table, false, ['ENGINE' => 'InnoDB']);
        }

        // El rol Administrador recibe los permisos de los catálogos (Superadmin ya tiene todos).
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

        foreach (self::TABLES as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
