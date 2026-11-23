<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Campo booleano "Sucediendo" del incidente.
 */
class IncidentHappening extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'happening' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'reviewed'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', 'happening');
    }
}
