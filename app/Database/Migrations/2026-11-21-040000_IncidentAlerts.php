<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Sección "Avisos" del incidente: contador de desaparecidos (0 por defecto).
 */
class IncidentAlerts extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'missing_persons' => ['type' => 'INT', 'unsigned' => true, 'null' => false, 'default' => 0],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', 'missing_persons');
    }
}
