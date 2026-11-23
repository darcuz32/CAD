<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Detenidos del incidente. Unidad, oficial, escolaridad, ocupación y país son claves foráneas RESTRICT.
 * El nombre y cargo del oficial se copian al registro (no cambian si el catálogo cambia).
 */
class CreateDetainees extends Migration
{
    public function up(): void
    {
        $text = static fn (int $size): array => ['type' => 'VARCHAR', 'constraint' => $size, 'null' => true];
        $ref  = ['type' => 'INT', 'unsigned' => true, 'null' => true];

        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id'          => ['type' => 'INT', 'unsigned' => true],
            'first_name'           => ['type' => 'VARCHAR', 'constraint' => 120],
            'paternal_surname'     => $text(120),
            'maternal_surname'     => $text(120),
            'unit_id'              => $ref,
            'officer_id'           => $ref,
            'officer_name'         => $text(255),
            'officer_charge'       => $text(120),
            'occurred_at'          => ['type' => 'DATETIME', 'null' => true],
            'sex'                  => $text(20),
            'birth_date'           => ['type' => 'DATE', 'null' => true],
            'age'                  => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
            'marital_status'       => $text(40),
            'phone'                => $text(20),
            'lgbt_flag'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'alias'                => $text(120),
            'schooling_id'         => $ref,
            'occupation_id'        => $ref,
            'ine'                  => $text(30),
            'curp'                 => $text(18),
            'tattoo_location'      => $text(120),
            'tattoo_description'   => ['type' => 'TEXT', 'null' => true],
            'scar_location'        => $text(120),
            'scar_description'     => ['type' => 'TEXT', 'null' => true],
            'detention_address'    => $text(255),
            'detention_place_info' => ['type' => 'TEXT', 'null' => true],
            'detention_colony'     => $text(120),
            'detention_municipality' => $text(120),
            'origin_country_id'    => $ref,
            'origin_state'         => $text(120),
            'origin_municipality'  => $text(120),
            'origin_city'          => $text(120),
            'origin_street'        => $text(120),
            'origin_ext_number'    => $text(20),
            'origin_int_number'    => $text(20),
            'contact_provided_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'contact_name'         => $text(160),
            'contact_phone'        => $text(20),
            'contact_relationship' => $text(80),
            'created_by'           => ['type' => 'INT', 'unsigned' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['incident_id', 'created_at']);
        $this->forge->createTable('detainees', false, ['ENGINE' => 'InnoDB']);

        $this->db->query('ALTER TABLE detainees
            ADD CONSTRAINT detainees_incident_fk FOREIGN KEY (incident_id) REFERENCES incidents (id) ON DELETE CASCADE ON UPDATE CASCADE,
            ADD CONSTRAINT detainees_unit_fk FOREIGN KEY (unit_id) REFERENCES units (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT detainees_officer_fk FOREIGN KEY (officer_id) REFERENCES officers (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT detainees_schooling_fk FOREIGN KEY (schooling_id) REFERENCES schooling_levels (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT detainees_occupation_fk FOREIGN KEY (occupation_id) REFERENCES occupations (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT detainees_country_fk FOREIGN KEY (origin_country_id) REFERENCES countries (id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down(): void
    {
        $this->forge->dropTable('detainees', true);
    }
}
