<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Sección "Avisos": tres indicadores de sí/no del incidente (todos apagados por defecto).
 */
class IncidentAvisoFlags extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'notice_flag'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'dl_flag'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'cameras_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', ['notice_flag', 'dl_flag', 'cameras_flag']);
    }
}
