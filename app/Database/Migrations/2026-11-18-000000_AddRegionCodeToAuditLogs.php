<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Guarda en cada registro de auditoría la región donde se produjo.
 * Así, cuando se compartan datos entre regiones, cada entrada conserva su origen.
 */
class AddRegionCodeToAuditLogs extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('audit_logs', [
            'region_code' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'user_agent'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('audit_logs', 'region_code');
    }
}
