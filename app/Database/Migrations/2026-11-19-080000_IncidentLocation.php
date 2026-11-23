<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Sección "Ubicación" del incidente. Todos los campos son opcionales.
 */
class IncidentLocation extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'location'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'cancelled_by'],
            'cross_streets' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'location'],
            'municipality'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'cross_streets'],
            'neighborhood'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'municipality'],
            'locality'      => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'neighborhood'],
            'state'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'locality'],
            'reference'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'state'],
            'latitude'      => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true, 'after' => 'reference'],
            'longitude'     => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true, 'after' => 'latitude'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', [
            'location', 'cross_streets', 'municipality', 'neighborhood', 'locality', 'state', 'reference', 'latitude', 'longitude',
        ]);
    }
}
