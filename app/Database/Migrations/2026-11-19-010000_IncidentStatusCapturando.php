<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * El estado inicial de un incidente pasa de "pendiente" a "capturando".
 * Los incidentes que ya tenían "pendiente" pasan a "capturando".
 */
class IncidentStatusCapturando extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('incidents', [
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'capturando'],
        ]);

        $this->db->table('incidents')->where('status', 'pendiente')->update(['status' => 'capturando']);
    }

    public function down(): void
    {
        $this->db->table('incidents')->where('status', 'capturando')->update(['status' => 'pendiente']);

        $this->forge->modifyColumn('incidents', [
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pendiente'],
        ]);
    }
}
