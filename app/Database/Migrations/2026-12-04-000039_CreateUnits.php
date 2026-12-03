<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla units (estado actual).
 */
class CreateUnits extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `units` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `corporation_id` int unsigned NOT NULL,
  `consecutive` int unsigned NOT NULL,
  `code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `corporation_id_consecutive` (`corporation_id`,`consecutive`),
  UNIQUE KEY `code` (`code`),
  CONSTRAINT `units_corporation_fk` FOREIGN KEY (`corporation_id`) REFERENCES `corporations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('units', true);
    }
}
