<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla detainees (estado actual).
 */
class CreateDetainees extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `detainees` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_id` int unsigned NOT NULL,
  `first_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `paternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `maternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `unit_id` int unsigned DEFAULT NULL,
  `officer_id` int unsigned DEFAULT NULL,
  `officer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `officer_charge` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `occurred_at` datetime DEFAULT NULL,
  `sex` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `marital_status_id` int unsigned DEFAULT NULL,
  `age` tinyint unsigned DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lgbt_flag` tinyint(1) NOT NULL DEFAULT '0',
  `alias` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `schooling_id` int unsigned DEFAULT NULL,
  `occupation_id` int unsigned DEFAULT NULL,
  `ine` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `curp` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tattoo_location` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tattoo_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `scar_location` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `scar_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `detention_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `detention_place_info` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `detention_colony` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `detention_municipality` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `origin_country_id` int unsigned DEFAULT NULL,
  `origin_state` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `origin_municipality` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `origin_city` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `origin_street` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `origin_ext_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `origin_int_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contact_provided_flag` tinyint(1) NOT NULL DEFAULT '0',
  `contact_name` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contact_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contact_relationship` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `dispatch_id` int unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incident_id_created_at` (`incident_id`,`created_at`),
  KEY `detainees_unit_fk` (`unit_id`),
  KEY `detainees_officer_fk` (`officer_id`),
  KEY `detainees_schooling_fk` (`schooling_id`),
  KEY `detainees_occupation_fk` (`occupation_id`),
  KEY `detainees_country_fk` (`origin_country_id`),
  KEY `detainees_marital_status_fk` (`marital_status_id`),
  KEY `detainees_dispatch_fk` (`dispatch_id`),
  CONSTRAINT `detainees_country_fk` FOREIGN KEY (`origin_country_id`) REFERENCES `countries` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detainees_dispatch_fk` FOREIGN KEY (`dispatch_id`) REFERENCES `incident_dispatches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `detainees_incident_fk` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `detainees_marital_status_fk` FOREIGN KEY (`marital_status_id`) REFERENCES `marital_statuses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detainees_occupation_fk` FOREIGN KEY (`occupation_id`) REFERENCES `occupations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detainees_officer_fk` FOREIGN KEY (`officer_id`) REFERENCES `officers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detainees_schooling_fk` FOREIGN KEY (`schooling_id`) REFERENCES `schooling_levels` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detainees_unit_fk` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('detainees', true);
    }
}
