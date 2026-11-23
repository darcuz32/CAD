<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Heridos: registros ligados a un incidente. Los campos de catálogo son claves foráneas RESTRICT.
 * Las fechas se guardan en UTC. Los booleanos empiezan en falso.
 */
class CreateInjured extends Migration
{
    public function up(): void
    {
        $text = static fn (int $size): array => ['type' => 'VARCHAR', 'constraint' => $size, 'null' => true];
        $ref  = ['type' => 'INT', 'unsigned' => true, 'null' => true];
        $flag = ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0];

        $this->forge->addField([
            'id'                       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id'              => ['type' => 'INT', 'unsigned' => true],
            'cause_id'                 => $ref,
            'result_flag'              => $flag,
            'description'              => ['type' => 'TEXT', 'null' => true],
            'unit'                     => $text(120),
            'base'                     => $text(120),
            'injured_first_name'       => $text(120),
            'injured_paternal_surname' => $text(120),
            'injured_maternal_surname' => $text(120),
            'injured_address'          => $text(255),
            'doctor_first_name'        => $text(120),
            'doctor_paternal_surname'  => $text(120),
            'doctor_maternal_surname'  => $text(120),
            'paramedic_first_name'        => $text(120),
            'paramedic_paternal_surname'  => $text(120),
            'paramedic_maternal_surname'  => $text(120),
            'person_type_id'           => $ref,
            'custody_id'               => $ref,
            'weapon_id'                => $ref,
            'age'                      => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
            'role_id'                  => $ref,
            'injury_id'                => $ref,
            'death_flag'               => $flag,
            'illness_id'               => $ref,
            'transfer'                 => $text(255),
            'report'                   => $text(255),
            'drugs_flag'               => $flag,
            'alcohol_flag'             => $flag,
            'sex'                      => $text(20),
            'transfer_started_at'      => ['type' => 'DATETIME', 'null' => true],
            'hospital_arrival_at'      => ['type' => 'DATETIME', 'null' => true],
            'transfer_reason'          => $text(255),
            'created_by'               => ['type' => 'INT', 'unsigned' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['incident_id', 'created_at']);
        $this->forge->createTable('injured', false, ['ENGINE' => 'InnoDB']);

        $this->db->query('ALTER TABLE injured
            ADD CONSTRAINT injured_incident_fk FOREIGN KEY (incident_id) REFERENCES incidents (id) ON DELETE CASCADE ON UPDATE CASCADE,
            ADD CONSTRAINT injured_cause_fk FOREIGN KEY (cause_id) REFERENCES injury_causes (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT injured_person_type_fk FOREIGN KEY (person_type_id) REFERENCES person_types (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT injured_custody_fk FOREIGN KEY (custody_id) REFERENCES custodies (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT injured_weapon_fk FOREIGN KEY (weapon_id) REFERENCES weapons (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT injured_role_fk FOREIGN KEY (role_id) REFERENCES injury_roles (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT injured_injury_fk FOREIGN KEY (injury_id) REFERENCES injuries (id) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT injured_illness_fk FOREIGN KEY (illness_id) REFERENCES illnesses (id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down(): void
    {
        $this->forge->dropTable('injured', true);
    }
}
