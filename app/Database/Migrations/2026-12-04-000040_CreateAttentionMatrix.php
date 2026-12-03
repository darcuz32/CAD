<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabla attention_matrix (estado actual).
 */
class CreateAttentionMatrix extends Migration
{
    public function up(): void
    {
        $this->db->query(<<<'SQL'
CREATE TABLE `attention_matrix` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `incident_type_id` int unsigned NOT NULL,
  `corporation_id` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `incident_type_id_corporation_id` (`incident_type_id`,`corporation_id`),
  KEY `attention_matrix_corporation_id_foreign` (`corporation_id`),
  CONSTRAINT `attention_matrix_corporation_id_foreign` FOREIGN KEY (`corporation_id`) REFERENCES `corporations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `attention_matrix_incident_type_id_foreign` FOREIGN KEY (`incident_type_id`) REFERENCES `incident_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        $this->forge->dropTable('attention_matrix', true);
    }
}
