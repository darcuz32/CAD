<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adjuntos del incidente: archivo y descripción. Los archivos se guardan en writable/uploads (fuera de la web).
 * Si se elimina el incidente, sus adjuntos se eliminan con él (la tabla).
 */
class CreateIncidentAttachments extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id'   => ['type' => 'INT', 'unsigned' => true],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'stored_name'   => ['type' => 'VARCHAR', 'constraint' => 80],
            'mime_type'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'size_bytes'    => ['type' => 'INT', 'unsigned' => true],
            'description'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_by'    => ['type' => 'INT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['incident_id', 'created_at']);
        $this->forge->addForeignKey('incident_id', 'incidents', 'id', 'CASCADE', 'CASCADE');
        // InnoDB: MyISAM ignora las claves foráneas.
        $this->forge->createTable('incident_attachments', false, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('incident_attachments', true);
    }
}
