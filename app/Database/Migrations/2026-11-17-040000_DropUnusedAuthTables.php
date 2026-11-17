<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Drops Shield tables for features this application does not use:
 *
 *  - auth_token_logins     bearer-token login attempts (API tokens are not used)
 *
 * auth_remember_tokens is NOT dropped: Shield runs queries against it on every logout
 * (purgeRememberTokens), even when remember-me is disabled.
 *
 * A table is dropped only when it is empty. If it has rows, it is kept and a
 * log entry is written, so no data is lost by accident.
 *
 * Note: if token auth or remember-me is enabled later, run `php spark migrate:refresh`
 * for Shield's own migration, or re-run this migration's down().
 */
class DropUnusedAuthTables extends Migration
{
    private const TABLES = ['auth_token_logins'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (! $this->db->tableExists($table)) {
                continue;
            }

            if ($this->db->table($table)->countAllResults() > 0) {
                log_message('warning', "DropUnusedAuthTables: {$table} has rows, kept.");

                continue;
            }

            $this->forge->dropTable($table, true);
        }
    }

    /**
     * Recreates the tables with Shield's original schema (empty).
     */
    public function down(): void
    {
        if (! $this->db->tableExists('auth_token_logins')) {
            $this->forge->addField([
                'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'ip_address' => ['type' => 'varchar', 'constraint' => 255],
                'user_agent' => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
                'id_type'    => ['type' => 'varchar', 'constraint' => 255],
                'identifier' => ['type' => 'varchar', 'constraint' => 255],
                'user_id'    => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'date'       => ['type' => 'datetime'],
                'success'    => ['type' => 'tinyint', 'constraint' => 1],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addKey(['id_type', 'identifier']);
            $this->forge->addKey('user_id');
            $this->forge->createTable('auth_token_logins', true, ['ENGINE' => 'InnoDB']);
        }

        if (! $this->db->tableExists('auth_remember_tokens')) {
            $this->forge->addField([
                'id'              => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'selector'        => ['type' => 'varchar', 'constraint' => 255],
                'hashedValidator' => ['type' => 'varchar', 'constraint' => 255],
                'user_id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
                'expires'         => ['type' => 'datetime'],
                'created_at'      => ['type' => 'datetime', 'null' => false],
                'updated_at'      => ['type' => 'datetime', 'null' => false],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('selector');
            $this->forge->addForeignKey('user_id', 'users', 'id', '', 'CASCADE');
            $this->forge->createTable('auth_remember_tokens', true, ['ENGINE' => 'InnoDB']);
        }
    }
}
