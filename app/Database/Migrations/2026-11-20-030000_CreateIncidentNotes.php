<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Notas de un incidente: cada incidente puede tener muchas notas.
 * Si se elimina el incidente, sus notas se eliminan con él.
 */
class CreateIncidentNotes extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id' => ['type' => 'INT', 'unsigned' => true],
            'note'        => ['type' => 'TEXT'],
            'created_by'  => ['type' => 'INT', 'unsigned' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['incident_id', 'created_at']);
        $this->forge->addForeignKey('incident_id', 'incidents', 'id', 'CASCADE', 'CASCADE');
        // InnoDB: MyISAM ignora las claves foráneas.
        $this->forge->createTable('incident_notes', false, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('incident_notes', true);
    }
}
