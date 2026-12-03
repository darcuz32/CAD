<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla aggressors (estado actual).
 */
class CreateAggressors extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `aggressors` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_id` int unsigned NOT NULL,
  `dispatch_id` int unsigned DEFAULT NULL,
  `first_name` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `second_name` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paternal_surname` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `maternal_surname` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sex` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `age` tinyint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aggressors_incident_idx` (`incident_id`),
  KEY `aggressors_dispatch_idx` (`dispatch_id`),
  CONSTRAINT `aggressors_dispatch_fk` FOREIGN KEY (`dispatch_id`) REFERENCES `incident_dispatches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `aggressors_incident_fk` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('aggressors', true);
    }
}
