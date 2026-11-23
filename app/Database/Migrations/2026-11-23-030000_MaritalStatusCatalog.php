<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Estado civil pasa a ser un catálogo: detainees.marital_status (texto) se sustituye por marital_status_id.
 */
class MaritalStatusCatalog extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('marital_statuses', false, ['ENGINE' => 'InnoDB']);

        $this->forge->dropColumn('detainees', 'marital_status');
        $this->forge->addColumn('detainees', [
            'marital_status_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'birth_date'],
        ]);
        $this->db->query('ALTER TABLE detainees ADD CONSTRAINT detainees_marital_status_fk
            FOREIGN KEY (marital_status_id) REFERENCES marital_statuses (id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE detainees DROP FOREIGN KEY detainees_marital_status_fk');
        $this->forge->dropColumn('detainees', 'marital_status_id');
        $this->forge->addColumn('detainees', [
            'marital_status' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true, 'after' => 'birth_date'],
        ]);
        $this->forge->dropTable('marital_statuses', true);
    }
}
