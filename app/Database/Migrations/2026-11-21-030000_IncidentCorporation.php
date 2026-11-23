<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Sección "Corporación" del incidente: una corporación del catálogo (opcional).
 * RESTRICT: no se puede eliminar una corporación que esté asignada a algún incidente.
 */
class IncidentCorporation extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'corporation_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->db->query('ALTER TABLE incidents ADD CONSTRAINT incidents_corporation_fk
            FOREIGN KEY (corporation_id) REFERENCES corporations (id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE incidents DROP FOREIGN KEY incidents_corporation_fk');
        $this->forge->dropColumn('incidents', 'corporation_id');
    }
}
