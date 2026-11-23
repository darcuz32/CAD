<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Fecha y hora real del incidente (opcional), para cuando ocurrió en un momento distinto
 * al de la captura.
 */
class IncidentActualAt extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'actual_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'happening'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', 'actual_at');
    }
}
