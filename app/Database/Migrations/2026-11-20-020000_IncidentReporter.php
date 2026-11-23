<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Sección "Persona reportante" del incidente. Todos los campos son opcionales.
 */
class IncidentReporter extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('incidents', [
            'reporter_first_name'        => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'longitude'],
            'reporter_second_name'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'reporter_first_name'],
            'reporter_paternal_surname'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'reporter_second_name'],
            'reporter_maternal_surname'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'reporter_paternal_surname'],
            'reporter_sex'               => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'reporter_maternal_surname'],
            'reporter_age'               => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true, 'after' => 'reporter_sex'],
            'reporter_phone'             => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'reporter_age'],
            'reporter_contact_phone'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'reporter_phone'],
            'reporter_address'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'reporter_contact_phone'],
            'reporter_city'              => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'reporter_address'],
            'reporter_municipality'      => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'reporter_city'],
            'reporter_state'             => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'reporter_municipality'],
            'reporter_postal_code'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'reporter_state'],
            'reporter_country'           => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true, 'after' => 'reporter_postal_code'],
            'reporter_nationality'       => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true, 'after' => 'reporter_country'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('incidents', [
            'reporter_first_name', 'reporter_second_name', 'reporter_paternal_surname', 'reporter_maternal_surname',
            'reporter_sex', 'reporter_age', 'reporter_phone', 'reporter_contact_phone', 'reporter_address',
            'reporter_city', 'reporter_municipality', 'reporter_state', 'reporter_postal_code',
            'reporter_country', 'reporter_nationality',
        ]);
    }
}
