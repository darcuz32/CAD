<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla vehicles (estructura actual).
 */
class CreateVehicles extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `vehicles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_id` int unsigned NOT NULL,
  `plate` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `plate_state` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_type` varchar(80) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `brand` varchar(80) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `model` varchar(80) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `year` smallint unsigned DEFAULT NULL,
  `color` varchar(60) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `serial_number` varchar(40) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `physical_description` text COLLATE utf8mb4_general_ci,
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `dispatch_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incident_id_created_at` (`incident_id`,`created_at`),
  KEY `vehicles_dispatch_fk` (`dispatch_id`),
  CONSTRAINT `vehicles_dispatch_fk` FOREIGN KEY (`dispatch_id`) REFERENCES `incident_dispatches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `vehicles_incident_id_foreign` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('vehicles', true);
    }
}
