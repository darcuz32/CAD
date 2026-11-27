<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Columnas de la app en users (la tabla la crea Shield): servicio de emergencia y corporación.
 */
class AlterUsersForOperations extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('users', [
            'emergency_service_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'id'],
            'corporation_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->db->query('ALTER TABLE users ADD CONSTRAINT users_emergency_service_fk FOREIGN KEY (emergency_service_id) REFERENCES emergency_services (id) ON DELETE RESTRICT ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE users ADD CONSTRAINT users_corporation_fk FOREIGN KEY (corporation_id) REFERENCES corporations (id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE users DROP FOREIGN KEY users_corporation_fk');
        $this->db->query('ALTER TABLE users DROP FOREIGN KEY users_emergency_service_fk');
        $this->forge->dropColumn('users', ['corporation_id', 'emergency_service_id']);
    }
}