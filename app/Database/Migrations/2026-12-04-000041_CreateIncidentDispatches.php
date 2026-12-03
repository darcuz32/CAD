<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla incident_dispatches (estado actual).
 */
class CreateIncidentDispatches extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `incident_dispatches` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `base_incident_id` int unsigned NOT NULL,
  `corporation_id` int unsigned NOT NULL,
  `folio` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `origin` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `service_id` int unsigned DEFAULT NULL,
  `zone_id` int unsigned DEFAULT NULL,
  `subzone_id` int unsigned DEFAULT NULL,
  `zc_id` int unsigned DEFAULT NULL,
  `patrol_flag` tinyint(1) NOT NULL DEFAULT '0',
  `corporation_notice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `notice_flag` tinyint(1) NOT NULL DEFAULT '0',
  `dl_flag` tinyint(1) NOT NULL DEFAULT '0',
  `cameras_flag` tinyint(1) NOT NULL DEFAULT '0',
  `assigned_to` int unsigned DEFAULT NULL,
  `assigned_at` datetime DEFAULT NULL,
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `cancel_reason_id` int unsigned DEFAULT NULL,
  `duplicate_of_id` int unsigned DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancelled_by` int unsigned DEFAULT NULL,
  `close_reason_id` int unsigned DEFAULT NULL,
  `closed_at` datetime DEFAULT NULL,
  `closed_by` int unsigned DEFAULT NULL,
  `pel_flag` tinyint(1) NOT NULL DEFAULT '0',
  `avper_flag` tinyint(1) NOT NULL DEFAULT '0',
  `avtel_flag` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `folio` (`folio`),
  UNIQUE KEY `base_incident_id_corporation_id` (`base_incident_id`,`corporation_id`),
  KEY `corporation_id_status` (`corporation_id`,`status`),
  KEY `dispatches_service_fk` (`service_id`),
  KEY `dispatches_zone_fk` (`zone_id`),
  KEY `dispatches_subzone_fk` (`subzone_id`),
  KEY `dispatches_zc_fk` (`zc_id`),
  KEY `dispatches_cancel_reason_fk` (`cancel_reason_id`),
  KEY `dispatches_close_reason_fk` (`close_reason_id`),
  KEY `incident_dispatches_duplicate_of_fk` (`duplicate_of_id`),
  CONSTRAINT `dispatches_base_fk` FOREIGN KEY (`base_incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `dispatches_cancel_reason_fk` FOREIGN KEY (`cancel_reason_id`) REFERENCES `cancel_reasons` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `dispatches_close_reason_fk` FOREIGN KEY (`close_reason_id`) REFERENCES `close_reasons` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `dispatches_corporation_fk` FOREIGN KEY (`corporation_id`) REFERENCES `corporations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `dispatches_service_fk` FOREIGN KEY (`service_id`) REFERENCES `incident_services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `dispatches_subzone_fk` FOREIGN KEY (`subzone_id`) REFERENCES `subzones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `dispatches_zc_fk` FOREIGN KEY (`zc_id`) REFERENCES `zc_codes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `dispatches_zone_fk` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incident_dispatches_duplicate_of_fk` FOREIGN KEY (`duplicate_of_id`) REFERENCES `incidents` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('incident_dispatches', true);
    }
}
