<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla corporations (estado actual).
 */
class CreateCorporations extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `corporations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `service_id` int unsigned DEFAULT NULL,
  `zone_id` int unsigned DEFAULT NULL,
  `subzone_id` int unsigned DEFAULT NULL,
  `zc_id` int unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `corporations_service_fk` (`service_id`),
  KEY `corporations_zone_fk` (`zone_id`),
  KEY `corporations_subzone_fk` (`subzone_id`),
  KEY `corporations_zc_fk` (`zc_id`),
  CONSTRAINT `corporations_service_fk` FOREIGN KEY (`service_id`) REFERENCES `incident_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `corporations_subzone_fk` FOREIGN KEY (`subzone_id`) REFERENCES `subzones` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `corporations_zc_fk` FOREIGN KEY (`zc_id`) REFERENCES `zc_codes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `corporations_zone_fk` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('corporations', true);
    }
}
