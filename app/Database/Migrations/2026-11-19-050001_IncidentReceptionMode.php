<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Campo "Modo de recepción" del incidente (obligatorio al terminar la captura).
 */
class IncidentReceptionMode extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'reception_mode_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'priority'],
        ]);

        // RESTRICT: un modo de recepción usado por incidentes no se puede borrar.
        $this->db->query(
            'ALTER TABLE incidents ADD CONSTRAINT fk_incidents_reception_mode
             FOREIGN KEY (reception_mode_id) REFERENCES reception_modes (id)
             ON DELETE RESTRICT ON UPDATE RESTRICT',
        );
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE incidents DROP FOREIGN KEY fk_incidents_reception_mode');
        $this->forge->dropColumn('incidents', 'reception_mode_id');
    }
}
