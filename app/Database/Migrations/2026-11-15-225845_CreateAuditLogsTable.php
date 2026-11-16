<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuditLogsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'            => 'BIGINT',
                'unsigned'        => true,
                'auto_increment'  => true,
            ],
            'user_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'action' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'entity' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'entity_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'old_values' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'new_values' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'user_agent' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addPrimaryKey('id');

        $this->forge->addKey(
            'user_id',
            false,
            false,
            'idx_audit_user'
        );

        $this->forge->addKey(
            ['entity', 'entity_id'],
            false,
            false,
            'idx_audit_entity'
        );

        $this->forge->addKey(
            'action',
            false,
            false,
            'idx_audit_action'
        );

        $this->forge->addKey(
            'created_at',
            false,
            false,
            'idx_audit_created'
        );

        $this->forge->createTable('audit_logs', true, [
            'ENGINE' => 'InnoDB',
        ]);
    }

    public function down(): void
    {
        $this->forge->dropTable('audit_logs', true);
    }
}
