<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Catálogos de la entidad Heridos: causa, tipo de persona, custodia, arma, rol, lesión y enfermedad.
 * Todos tienen solo nombre.
 */
class CreateInjuredCatalogs extends Migration
{
    private const TABLES = ['injury_causes', 'person_types', 'custodies', 'weapons', 'injury_roles', 'injuries', 'illnesses'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable($table, false, ['ENGINE' => 'InnoDB']);
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
