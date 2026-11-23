<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Enlaza usuarios e incidentes con un servicio de emergencia.
 *
 * - users.emergency_service_id: servicio del usuario (obligatorio para el rol Operador; lo valida la aplicación).
 * - incidents.emergency_service_id: servicio del incidente, el del usuario que lo creó.
 *
 * Los incidentes existentes reciben el servicio actual de su creador, cuando lo tiene.
 * Las claves foráneas son RESTRICT: no se puede borrar un servicio que esté en uso.
 */
class EmergencyServiceLinks extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('users', [
            'emergency_service_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'id'],
        ]);
        $this->db->query('ALTER TABLE users ADD CONSTRAINT users_emergency_service_fk
            FOREIGN KEY (emergency_service_id) REFERENCES emergency_services (id) ON DELETE RESTRICT ON UPDATE CASCADE');

        $this->forge->addColumn('incidents', [
            'emergency_service_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->db->query('ALTER TABLE incidents ADD CONSTRAINT incidents_emergency_service_fk
            FOREIGN KEY (emergency_service_id) REFERENCES emergency_services (id) ON DELETE RESTRICT ON UPDATE CASCADE');

        $this->db->query('UPDATE incidents i
            JOIN users u ON u.id = i.created_by
            SET i.emergency_service_id = u.emergency_service_id
            WHERE u.emergency_service_id IS NOT NULL');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE incidents DROP FOREIGN KEY incidents_emergency_service_fk');
        $this->forge->dropColumn('incidents', 'emergency_service_id');

        $this->db->query('ALTER TABLE users DROP FOREIGN KEY users_emergency_service_fk');
        $this->forge->dropColumn('users', 'emergency_service_id');
    }
}
