<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla incidents (estado actual).
 */
class CreateIncidents extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `incidents` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `folio` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `called_at` datetime DEFAULT NULL,
  `incident_type_id` int unsigned DEFAULT NULL,
  `incident_subtype_id` int unsigned DEFAULT NULL,
  `priority` tinyint unsigned DEFAULT NULL,
  `reception_mode_id` int unsigned DEFAULT NULL,
  `relevant` tinyint(1) NOT NULL DEFAULT '0',
  `reviewed` tinyint(1) NOT NULL DEFAULT '0',
  `happening` tinyint(1) DEFAULT '0',
  `actual_at` datetime DEFAULT NULL,
  `cancel_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancelled_by` int unsigned DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cross_streets` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `municipality` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `neighborhood` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `locality` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `state` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `reporter_first_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_second_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_paternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_maternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_sex` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_age` tinyint unsigned DEFAULT NULL,
  `reporter_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_contact_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_city` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_municipality` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_state` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_postal_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_country` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reporter_nationality` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'capturando',
  `capture_seconds` int unsigned DEFAULT NULL,
  `created_by` int unsigned DEFAULT NULL,
  `updated_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `emergency_service_id` int unsigned DEFAULT NULL,
  `corporation_id` int unsigned DEFAULT NULL,
  `notice_flag` tinyint(1) DEFAULT '0',
  `dl_flag` tinyint(1) DEFAULT '0',
  `cameras_flag` tinyint(1) DEFAULT '0',
  `service_id` int unsigned DEFAULT NULL,
  `zone_id` int unsigned DEFAULT NULL,
  `subzone_id` int unsigned DEFAULT NULL,
  `zc_id` int unsigned DEFAULT NULL,
  `patrol_flag` tinyint(1) DEFAULT '0',
  `corporation_notice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cancel_reason_id` int unsigned DEFAULT NULL,
  `duplicate_of_id` int unsigned DEFAULT NULL,
  `close_reason_id` int unsigned DEFAULT NULL,
  `assigned_to` int unsigned DEFAULT NULL,
  `assigned_at` datetime DEFAULT NULL,
  `pending_at` datetime DEFAULT NULL,
  `pel_flag` tinyint(1) NOT NULL DEFAULT '0',
  `avper_flag` tinyint(1) NOT NULL DEFAULT '0',
  `avtel_flag` tinyint(1) NOT NULL DEFAULT '0',
  `psychological_support` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `folio` (`folio`),
  KEY `incident_type_id` (`incident_type_id`),
  KEY `incident_subtype_id` (`incident_subtype_id`),
  KEY `fk_incidents_reception_mode` (`reception_mode_id`),
  KEY `incidents_emergency_service_fk` (`emergency_service_id`),
  KEY `incidents_corporation_fk` (`corporation_id`),
  KEY `incidents_service_fk` (`service_id`),
  KEY `incidents_zone_fk` (`zone_id`),
  KEY `incidents_subzone_fk` (`subzone_id`),
  KEY `incidents_zc_fk` (`zc_id`),
  KEY `incidents_cancel_reason_fk` (`cancel_reason_id`),
  KEY `incidents_close_reason_fk` (`close_reason_id`),
  KEY `incidents_duplicate_of_fk` (`duplicate_of_id`),
  CONSTRAINT `fk_incidents_reception_mode` FOREIGN KEY (`reception_mode_id`) REFERENCES `reception_modes` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `incidents_cancel_reason_fk` FOREIGN KEY (`cancel_reason_id`) REFERENCES `cancel_reasons` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_close_reason_fk` FOREIGN KEY (`close_reason_id`) REFERENCES `close_reasons` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_corporation_fk` FOREIGN KEY (`corporation_id`) REFERENCES `corporations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_duplicate_of_fk` FOREIGN KEY (`duplicate_of_id`) REFERENCES `incidents` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_emergency_service_fk` FOREIGN KEY (`emergency_service_id`) REFERENCES `emergency_services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_incident_subtype_id_foreign` FOREIGN KEY (`incident_subtype_id`) REFERENCES `incident_subtypes` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `incidents_incident_type_id_foreign` FOREIGN KEY (`incident_type_id`) REFERENCES `incident_types` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `incidents_service_fk` FOREIGN KEY (`service_id`) REFERENCES `incident_services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_subzone_fk` FOREIGN KEY (`subzone_id`) REFERENCES `subzones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_zc_fk` FOREIGN KEY (`zc_id`) REFERENCES `zc_codes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `incidents_zone_fk` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('incidents', true);
    }
}
