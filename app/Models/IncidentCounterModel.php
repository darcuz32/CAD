<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Consecutivo de folios por año (tabla incident_counters). Debe usarse dentro de una transacción.
 */
class IncidentCounterModel extends Model
{
    protected $table          = 'incident_counters';
    protected $primaryKey     = 'year_key';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Incrementa el consecutivo del año de forma atómica y devuelve el nuevo valor.
     */
    public function nextSequence(string $yearKey): int
    {
        // La fila del año debe existir; el UPDATE siempre fija LAST_INSERT_ID con el nuevo valor.
        $this->db->query('INSERT IGNORE INTO incident_counters (year_key, value) VALUES (?, 0)', [$yearKey]);

        $this->db->query('UPDATE incident_counters SET value = LAST_INSERT_ID(value + 1) WHERE year_key = ?', [$yearKey]);

        return (int) $this->db->query('SELECT LAST_INSERT_ID() AS v')->getRow()->v;
    }
}