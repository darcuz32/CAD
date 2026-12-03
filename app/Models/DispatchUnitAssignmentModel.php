<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Asignaciones de unidades a un hijo de despacho (tabla dispatch_unit_assignments).
 * Las escrituras (asignar, liberar) pasan por IncidentService, que valida los solapes.
 */
class DispatchUnitAssignmentModel extends Model
{
    protected $table          = 'dispatch_unit_assignments';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Asignaciones de un hijo, con la unidad (la unidad sigue apareciendo aunque ya esté liberada).
     *
     * @return list<array<string, mixed>>
     */
    public function listForDispatch(int $dispatchId): array
    {
        return $this->db->table('dispatch_unit_assignments a')
            ->select('a.id, a.started_at, a.ends_at, a.arrived_at, u.code, u.name', false)
            ->join('units u', 'u.id = a.unit_id')
            ->where('a.dispatch_id', $dispatchId)
            ->orderBy('a.started_at', 'ASC')
            ->orderBy('a.id', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Asignaciones que están ocupando una unidad en este momento: de un despacho Activo, ya iniciadas y sin fin
     * o con fin posterior a $nowUtc (formato UTC Y-m-d H:i:s).
     *
     * @return list<array<string, mixed>>
     */
    public function busyAt(string $nowUtc): array
    {
        return $this->db->table('dispatch_unit_assignments a')
            ->select('a.id AS assignment_id, a.unit_id, a.started_at, a.ends_at, a.arrived_at, d.id AS dispatch_id, d.folio AS dispatch_folio, d.corporation_id AS dispatch_corporation_id, dc.code AS dispatch_corporation_code', false)
            ->join('incident_dispatches d', 'd.id = a.dispatch_id')
            ->join('corporations dc', 'dc.id = d.corporation_id')
            ->where('d.status', IncidentModel::STATUS_ACTIVE)
            ->where('a.started_at <=', $nowUtc)
            ->groupStart()->where('a.ends_at', null)->orWhere('a.ends_at >', $nowUtc)->groupEnd()
            ->get()->getResultArray();
    }

    /**
     * Asignación de un despacho concreto, o null si no pertenece a ese despacho.
     *
     * @return array<string, mixed>|null
     */
    public function findForDispatch(int $assignmentId, int $dispatchId): ?array
    {
        return $this->db->table($this->table)
            ->where('id', $assignmentId)
            ->where('dispatch_id', $dispatchId)
            ->get()->getRowArray();
    }

    /**
     * Indica si la unidad ya tiene una asignación sin liberar que se cruce con el periodo
     * (sin fin = hasta liberarla). Fechas en UTC.
     */
    public function overlapping(int $unitId, string $startUtc, ?string $endUtc): bool
    {
        $query = $this->db->table($this->table)
            ->where('unit_id', $unitId)
            ->groupStart()->where('ends_at', null)->orWhere('ends_at >', $startUtc)->groupEnd();

        if ($endUtc !== null) {
            $query->where('started_at <', $endUtc);
        }

        return $query->countAllResults() > 0;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function insertAssignment(array $data): int
    {
        $this->db->table($this->table)->insert($data);

        return (int) $this->db->insertID();
    }

    /**
     * Fija el fin de una asignación (liberar la unidad).
     */
    public function endAssignment(int $id, string $endsAtUtc): void
    {
        $this->db->table($this->table)->where('id', $id)->update(['ends_at' => $endsAtUtc]);
    }

    /**
     * Marca el momento en que la unidad llegó al lugar.
     */
    public function markArrived(int $id, string $arrivedAtUtc): void
    {
        $this->db->table($this->table)->where('id', $id)->update(['arrived_at' => $arrivedAtUtc]);
    }

}
