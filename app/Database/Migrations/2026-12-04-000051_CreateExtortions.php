<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla extortions (estado actual).
 */
class CreateExtortions extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `extortions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_id` int unsigned NOT NULL,
  `occurred_at` datetime NOT NULL,
  `phone_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone_type_id` int unsigned DEFAULT NULL,
  `contact_means_id` int unsigned DEFAULT NULL,
  `contact_other` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `extortion_type_id` int unsigned DEFAULT NULL,
  `extortion_other` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `identity_id` int unsigned DEFAULT NULL,
  `identity_other` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `criminal_group` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `delivered_good_id` int unsigned DEFAULT NULL,
  `goods_value` decimal(14,2) DEFAULT NULL,
  `bank` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `account_number` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `complainant` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `age` tinyint unsigned DEFAULT NULL,
  `sex` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `state` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `municipality` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `narrative` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_by` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `dispatch_id` int unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incident_id_created_at` (`incident_id`,`created_at`),
  KEY `extortions_phone_type_fk` (`phone_type_id`),
  KEY `extortions_contact_means_fk` (`contact_means_id`),
  KEY `extortions_extortion_type_fk` (`extortion_type_id`),
  KEY `extortions_identity_fk` (`identity_id`),
  KEY `extortions_delivered_good_fk` (`delivered_good_id`),
  KEY `extortions_dispatch_fk` (`dispatch_id`),
  CONSTRAINT `extortions_contact_means_fk` FOREIGN KEY (`contact_means_id`) REFERENCES `contact_means` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `extortions_delivered_good_fk` FOREIGN KEY (`delivered_good_id`) REFERENCES `delivered_goods` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `extortions_dispatch_fk` FOREIGN KEY (`dispatch_id`) REFERENCES `incident_dispatches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `extortions_extortion_type_fk` FOREIGN KEY (`extortion_type_id`) REFERENCES `extortion_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `extortions_identity_fk` FOREIGN KEY (`identity_id`) REFERENCES `identities` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `extortions_incident_fk` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `extortions_phone_type_fk` FOREIGN KEY (`phone_type_id`) REFERENCES `phone_types` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('extortions', true);
    }
}
