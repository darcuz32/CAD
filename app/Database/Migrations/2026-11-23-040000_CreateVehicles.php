<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Vehículos ligados a un incidente: placa, estado que la emite y características físicas (texto).
 */
class CreateVehicles extends Migration
{
    public function up(): void
    {
        $text = static fn (int $size): array => ['type' => 'VARCHAR', 'constraint' => $size, 'null' => true];

        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id'         => ['type' => 'INT', 'unsigned' => true],
            'plate'               => $text(20),
            'plate_state'         => $text(120),
            'vehicle_type'        => $text(80),
            'brand'               => $text(80),
            'model'               => $text(80),
            'year'                => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'color'               => $text(60),
            'serial_number'       => $text(40),
            'physical_description' => ['type' => 'TEXT', 'null' => true],
            'created_by'          => ['type' => 'INT', 'unsigned' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['incident_id', 'created_at']);
        $this->forge->addForeignKey('incident_id', 'incidents', 'id', 'CASCADE', 'CASCADE');
        // InnoDB: MyISAM ignora las claves foráneas.
        $this->forge->createTable('vehicles', false, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('vehicles', true);
    }
}
