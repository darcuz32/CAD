<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla stolen_vehicles (estado actual).
 */
class CreateStolenVehicles extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `stolen_vehicles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_id` int unsigned NOT NULL,
  `plate` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `plate_state_id` int unsigned DEFAULT NULL,
  `plate_state` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_type_id` int unsigned DEFAULT NULL,
  `vehicle_type` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `brand_id` int unsigned DEFAULT NULL,
  `brand` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `model_id` int unsigned DEFAULT NULL,
  `model` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `year` smallint unsigned DEFAULT NULL,
  `color` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `serial_number` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `physical_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `last_seen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stolen_with_violence` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `dispatch_id` int unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incident_id_created_at` (`incident_id`,`created_at`),
  KEY `vehicles_dispatch_fk` (`dispatch_id`),
  KEY `vehicles_model_fk` (`model_id`),
  KEY `stolen_vehicles_plate_state_fk` (`plate_state_id`),
  KEY `stolen_vehicles_vehicle_type_fk` (`vehicle_type_id`),
  KEY `stolen_vehicles_brand_fk` (`brand_id`),
  CONSTRAINT `stolen_vehicles_brand_fk` FOREIGN KEY (`brand_id`) REFERENCES `vehicle_brands` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `stolen_vehicles_dispatch_fk` FOREIGN KEY (`dispatch_id`) REFERENCES `incident_dispatches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stolen_vehicles_incident_fk` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stolen_vehicles_plate_state_fk` FOREIGN KEY (`plate_state_id`) REFERENCES `vehicle_plate_states` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `stolen_vehicles_vehicle_type_fk` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('stolen_vehicles', true);
    }
}
