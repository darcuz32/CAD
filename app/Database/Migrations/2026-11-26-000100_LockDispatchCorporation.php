<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * La corporación de un hijo de despacho se fija al crearlo y nunca cambia: la base de datos lo impide.
 */
class LockDispatchCorporation extends Migration
{
    public function up(): void
    {
        $this->db->query('DROP TRIGGER IF EXISTS incident_dispatches_lock_corporation');
        $this->db->query("CREATE TRIGGER incident_dispatches_lock_corporation
            BEFORE UPDATE ON incident_dispatches FOR EACH ROW
            BEGIN
                IF NEW.corporation_id <> OLD.corporation_id THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La corporación de un despacho no puede cambiar.';
                END IF;
            END");
    }

    public function down(): void
    {
        $this->db->query('DROP TRIGGER IF EXISTS incident_dispatches_lock_corporation');
    }
}
