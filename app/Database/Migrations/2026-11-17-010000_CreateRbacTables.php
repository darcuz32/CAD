<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Dynamic roles.
 *
 * - auth_roles              one row per role (name = value stored in auth_groups_users.group)
 * - auth_role_permissions   permissions granted to each role
 *
 * Users keep their roles in Shield's auth_groups_users and their extra
 * per-user permissions in Shield's auth_permissions_users.
 *
 */
class CreateRbacTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 64],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_system'   => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('auth_roles', true, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'role_id'    => ['type' => 'INT', 'unsigned' => true],
            'permission' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['role_id', 'permission']);
        $this->forge->createTable('auth_role_permissions', true, ['ENGINE' => 'InnoDB']);

        // Roles are seeded by 2026-11-17-020000_ResetRolesFromConfig.
    }

    public function down(): void
    {
        $this->forge->dropTable('auth_role_permissions', true);
        $this->forge->dropTable('auth_roles', true);
    }
}
