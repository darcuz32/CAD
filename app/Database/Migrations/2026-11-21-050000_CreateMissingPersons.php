<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Desaparecidos: cada incidente puede tener muchos registros de personas desaparecidas.
 * El contador de la sección Avisos pasa a contar estos registros, por eso se quita la columna anterior.
 */
class CreateMissingPersons extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id'          => ['type' => 'INT', 'unsigned' => true],
            'first_name'           => ['type' => 'VARCHAR', 'constraint' => 120],
            'second_name'          => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'paternal_surname'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'maternal_surname'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'sex'                  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'age'                  => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
            'physical_description' => ['type' => 'TEXT', 'null' => true],
            'clothing'             => ['type' => 'TEXT', 'null' => true],
            'last_seen'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'notes'                => ['type' => 'TEXT', 'null' => true],
            'created_by'           => ['type' => 'INT', 'unsigned' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['incident_id', 'created_at']);
        $this->forge->addForeignKey('incident_id', 'incidents', 'id', 'CASCADE', 'CASCADE');
        // InnoDB: MyISAM ignora las claves foráneas.
        $this->forge->createTable('missing_persons', false, ['ENGINE' => 'InnoDB']);

        $this->forge->dropColumn('incidents', 'missing_persons');
    }

    public function down(): void
    {
        $this->forge->addColumn('incidents', [
            'missing_persons' => ['type' => 'INT', 'unsigned' => true, 'null' => false, 'default' => 0],
        ]);
        $this->forge->dropTable('missing_persons', true);
    }
}
