<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tiempo de captura: segundos entre la creación del incidente y "Terminar captura".
 * Lo calcula el servidor al terminar la captura.
 */
class IncidentCaptureSeconds extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'capture_seconds' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'status'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', 'capture_seconds');
    }
}
