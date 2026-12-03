<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Columnas de la app en users (servicio de emergencia y corporación); el resto de users es de Shield.
 */
class AlterUsersForOperations extends Migration
{
    public function up(): void
    {
        // Borrado lógico en las tablas de pertenencia de Shield (los usa la app).
        $this->db->query('ALTER TABLE auth_groups_users ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL');
        $this->db->query('ALTER TABLE auth_permissions_users ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL');
        $this->db->query(<<<'SQL'
ALTER TABLE users ADD COLUMN `emergency_service_id` int unsigned DEFAULT NULL,
            ADD COLUMN `corporation_id` int unsigned DEFAULT NULL,
            ADD CONSTRAINT `users_corporation_fk` FOREIGN KEY (`corporation_id`) REFERENCES `corporations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
            ADD CONSTRAINT `users_emergency_service_fk` FOREIGN KEY (`emergency_service_id`) REFERENCES `emergency_services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
SQL);
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE auth_groups_users DROP COLUMN deleted_at');
        $this->db->query('ALTER TABLE auth_permissions_users DROP COLUMN deleted_at');
        $this->db->query('ALTER TABLE users DROP FOREIGN KEY users_corporation_fk, DROP FOREIGN KEY users_emergency_service_fk');
        $this->db->query('ALTER TABLE users DROP COLUMN corporation_id, DROP COLUMN emergency_service_id');
    }
}
