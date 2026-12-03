<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla injured (estado actual).
 */
class CreateInjured extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `injured` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_id` int unsigned NOT NULL,
  `cause_id` int unsigned DEFAULT NULL,
  `result_flag` tinyint(1) NOT NULL DEFAULT '0',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `unit` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `base` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `injured_first_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `injured_paternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `injured_maternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `injured_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doctor_first_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doctor_paternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doctor_maternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paramedic_first_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paramedic_paternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paramedic_maternal_surname` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `person_type_id` int unsigned DEFAULT NULL,
  `custody_id` int unsigned DEFAULT NULL,
  `weapon_id` int unsigned DEFAULT NULL,
  `age` tinyint unsigned DEFAULT NULL,
  `role_id` int unsigned DEFAULT NULL,
  `injury_id` int unsigned DEFAULT NULL,
  `death_flag` tinyint(1) NOT NULL DEFAULT '0',
  `illness_id` int unsigned DEFAULT NULL,
  `transfer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `report` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `drugs_flag` tinyint(1) NOT NULL DEFAULT '0',
  `alcohol_flag` tinyint(1) NOT NULL DEFAULT '0',
  `sex` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `transfer_started_at` datetime DEFAULT NULL,
  `hospital_arrival_at` datetime DEFAULT NULL,
  `transfer_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `dispatch_id` int unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incident_id_created_at` (`incident_id`,`created_at`),
  KEY `injured_cause_fk` (`cause_id`),
  KEY `injured_person_type_fk` (`person_type_id`),
  KEY `injured_custody_fk` (`custody_id`),
  KEY `injured_weapon_fk` (`weapon_id`),
  KEY `injured_role_fk` (`role_id`),
  KEY `injured_injury_fk` (`injury_id`),
  KEY `injured_illness_fk` (`illness_id`),
  KEY `injured_dispatch_fk` (`dispatch_id`),
  CONSTRAINT `injured_cause_fk` FOREIGN KEY (`cause_id`) REFERENCES `injury_causes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `injured_custody_fk` FOREIGN KEY (`custody_id`) REFERENCES `custodies` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `injured_dispatch_fk` FOREIGN KEY (`dispatch_id`) REFERENCES `incident_dispatches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `injured_illness_fk` FOREIGN KEY (`illness_id`) REFERENCES `illnesses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `injured_incident_fk` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `injured_injury_fk` FOREIGN KEY (`injury_id`) REFERENCES `injuries` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `injured_person_type_fk` FOREIGN KEY (`person_type_id`) REFERENCES `person_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `injured_role_fk` FOREIGN KEY (`role_id`) REFERENCES `injury_roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `injured_weapon_fk` FOREIGN KEY (`weapon_id`) REFERENCES `weapons` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('injured', true);
    }
}
