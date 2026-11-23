<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Matriz de atención: relaciona cada tipo de incidente con las corporaciones que lo atienden.
 * Un tipo puede tener muchas corporaciones; cada par (tipo, corporación) aparece una sola vez.
 * Si se elimina un tipo o una corporación, sus relaciones se eliminan con ellos.
 */
class CreateAttentionMatrix extends Migration
{
    private const PERMISSIONS = [
        'attention_matrix.view',
        'attention_matrix.create',
        'attention_matrix.edit',
        'attention_matrix.delete',
    ];

    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_type_id' => ['type' => 'INT', 'unsigned' => true],
            'corporation_id'   => ['type' => 'INT', 'unsigned' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['incident_type_id', 'corporation_id']);
        $this->forge->addForeignKey('incident_type_id', 'incident_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('corporation_id', 'corporations', 'id', 'CASCADE', 'CASCADE');
        // InnoDB: MyISAM ignora las claves foráneas.
        $this->forge->createTable('attention_matrix', false, ['ENGINE' => 'InnoDB']);

        // El rol Administrador recibe los permisos nuevos (Superadmin ya tiene todos).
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

        $this->forge->dropTable('attention_matrix', true);
    }
}
