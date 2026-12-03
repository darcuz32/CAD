<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla incident_links (estado actual).
 */
class CreateIncidentLinks extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `incident_links` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_a_id` int unsigned NOT NULL,
  `incident_b_id` int unsigned NOT NULL,
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `incident_a_id_incident_b_id` (`incident_a_id`,`incident_b_id`),
  KEY `incident_b_id` (`incident_b_id`),
  CONSTRAINT `incident_links_a_fk` FOREIGN KEY (`incident_a_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `incident_links_b_fk` FOREIGN KEY (`incident_b_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('incident_links', true);
    }
}
