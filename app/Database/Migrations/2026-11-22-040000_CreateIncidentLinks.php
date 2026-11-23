<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Incidentes ligados. Cada vínculo es una sola fila (incident_a_id < incident_b_id), así el vínculo es
 * bidireccional: ligar 3 con 1 hace que 1 vea a 3 y 3 vea a 1. No se repite el mismo par.
 */
class CreateIncidentLinks extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_a_id' => ['type' => 'INT', 'unsigned' => true],
            'incident_b_id' => ['type' => 'INT', 'unsigned' => true],
            'created_by'    => ['type' => 'INT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['incident_a_id', 'incident_b_id']);
        $this->forge->addKey('incident_b_id');
        $this->forge->createTable('incident_links', false, ['ENGINE' => 'InnoDB']);

        $this->db->query('ALTER TABLE incident_links
            ADD CONSTRAINT incident_links_a_fk FOREIGN KEY (incident_a_id) REFERENCES incidents (id) ON DELETE CASCADE ON UPDATE CASCADE,
            ADD CONSTRAINT incident_links_b_fk FOREIGN KEY (incident_b_id) REFERENCES incidents (id) ON DELETE CASCADE ON UPDATE CASCADE');
    }

    public function down(): void
    {
        $this->forge->dropTable('incident_links', true);
    }
}
