<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Corporaciones adicionales de un incidente base (tabla incident_corporation_requests).
 */
class IncidentCorporationRequestModel extends Model
{
    protected $table          = 'incident_corporation_requests';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Corporaciones adicionales del incidente con su estado (borrador o despachada).
     *
     * @return list<array<string, mixed>>
     */
    public function listForIncident(int $baseId): array
    {
        return $this->db->table('incident_corporation_requests r')->where('r.deleted_at', null)
            ->select('r.id, r.corporation_id, r.status, c.code, c.name, d.folio AS dispatch_folio', false)
            ->join('corporations c', 'c.id = r.corporation_id')
            ->join('incident_dispatches d', 'd.id = r.dispatch_id', 'left')
            ->where('r.incident_id', $baseId)
            ->orderBy('c.code', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Borradores de corporaciones adicionales de un incidente (pendientes de despachar).
     *
     * @return list<array<string, mixed>>
     */
    public function draftsForBase(int $baseId): array
    {
        return $this->db->table($this->table)
            ->where('deleted_at', null)
            ->where('incident_id', $baseId)
            ->where('status', 'draft')
            ->get()->getResultArray();
    }

    public function existsFor(int $incidentId, int $corporationId): bool
    {
        return $this->db->table($this->table)
            ->where('deleted_at', null)
            ->where('incident_id', $incidentId)
            ->where('corporation_id', $corporationId)
            ->countAllResults() > 0;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function insertRequest(array $data): void
    {
        // Si la corporación se quitó antes (borrado lógico), se vuelve a activar la misma fila: el par es único.
        $previous = $this->db->table($this->table)->where('incident_id', $data['incident_id'])->where('corporation_id', $data['corporation_id'])->get()->getRowArray();

        if ($previous !== null) {
            $this->db->table($this->table)->where('id', (int) $previous['id'])->update($data + ['deleted_at' => null]);

            return;
        }

        $this->db->table($this->table)->insert($data);
    }

    /**
     * Marca el borrador de esa corporación como despachado, con el hijo creado.
     */
    public function markDispatched(int $baseId, int $corporationId, int $dispatchId): void
    {
        $this->db->table($this->table)
            ->where('deleted_at', null)
            ->where('incident_id', $baseId)
            ->where('corporation_id', $corporationId)
            ->update(['status' => 'dispatched', 'dispatch_id' => $dispatchId]);
    }

    /**
     * Una corporación adicional de este incidente (o null si no es de este incidente).
     *
     * @return array<string, mixed>|null
     */
    public function findForIncident(int $requestId, int $incidentId): ?array
    {
        return $this->db->table($this->table)->where('deleted_at', null)->where('id', $requestId)->where('incident_id', $incidentId)->get()->getRowArray();
    }

    public function deleteRequest(int $requestId): void
    {
        $this->db->table($this->table)->where('id', $requestId)->update(['deleted_at' => date('Y-m-d H:i:s')]);
    }
}
