<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Extorsiones: registros ligados a un incidente. Los campos de catálogo son claves foráneas RESTRICT
 * (un valor de catálogo en uso no se elimina). Los campos "otro…" son texto libre.
 */
class CreateExtortions extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id'        => ['type' => 'INT', 'unsigned' => true],
            'occurred_at'        => ['type' => 'DATETIME'],
            'phone_number'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'phone_type_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'contact_means_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'contact_other'      => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'extortion_type_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'extortion_other'    => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'identity_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'identity_other'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'criminal_group'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'delivered_good_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'goods_value'        => ['type' => 'DECIMAL', 'constraint' => '14,2', 'null' => true],
            'bank'               => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'account_number'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'complainant'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'age'                => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
            'sex'                => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'state'              => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'municipality'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'narrative'          => ['type' => 'TEXT'],
            'created_by'         => ['type' => 'INT', 'unsigned' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['incident_id', 'created_at']);
        $this->forge->createTable('extortions', false, ['ENGINE' => 'InnoDB']);

        $this->db->query('ALTER TABLE extortions
            ADD CONSTRAINT extortions_incident_fk FOREIGN KEY (incident_id) REFERENCES incidents (id) ON DELETE CASCADE ON UPDATE CASCADE,
            ADD CONSTRAINT extortions_phone_type_fk FOREIGN KEY (phone_type_id) REFERENCES phone_types (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT extortions_contact_means_fk FOREIGN KEY (contact_means_id) REFERENCES contact_means (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT extortions_extortion_type_fk FOREIGN KEY (extortion_type_id) REFERENCES extortion_types (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT extortions_identity_fk FOREIGN KEY (identity_id) REFERENCES identities (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT extortions_delivered_good_fk FOREIGN KEY (delivered_good_id) REFERENCES delivered_goods (id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down(): void
    {
        $this->forge->dropTable('extortions', true);
    }
}
