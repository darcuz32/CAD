<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Hijos de despacho de un incidente base (tabla incident_dispatches). Las escrituras pasan por IncidentService.
 */
class IncidentDispatchModel extends Model
{
    protected $table          = 'incident_dispatches';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [];
    protected $useTimestamps  = false;

    /**
     * Hijos Pendientes de un servicio. Con corporación, solo los de esa corporación (despachador).
     *
     * @return list<array<string, mixed>>
     */
    public function pendingForService(int $serviceId, ?int $corporationId): array
    {
        $builder = $this->db->table('incident_dispatches d')
            ->select('d.id, d.folio, d.status, b.created_at, b.called_at, b.priority, t.code AS type_code, t.name AS type_name', false)
            ->join('incidents b', 'b.id = d.base_incident_id')
            ->join('incident_types t', 't.id = b.incident_type_id', 'left')
            ->where('d.status', IncidentModel::STATUS_PENDING)
            ->where('b.emergency_service_id', $serviceId);

        if ($corporationId !== null) {
            $builder->where('d.corporation_id', $corporationId);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Hijos Activos asignados a un despachador, de un servicio.
     *
     * @return list<array<string, mixed>>
     */
    public function assignedActiveTo(int $serviceId, int $userId): array
    {
        return $this->db->table('incident_dispatches d')
            ->select('d.id, d.folio, d.status')
            ->join('incidents b', 'b.id = d.base_incident_id')
            ->where('b.emergency_service_id', $serviceId)
            ->where('d.status', IncidentModel::STATUS_ACTIVE)
            ->where('d.assigned_to', $userId)
            ->get()->getResultArray();
    }

    /**
     * Corporación de un hijo de despacho, o null si no existe.
     */
    public function corporationIdOf(int $id): ?int
    {
        $value = $this->db->table($this->table)->select('corporation_id')->where('id', $id)->get()->getRow('corporation_id');

        return $value === null ? null : (int) $value;
    }

    /**
     * Indica si el incidente base ya tiene hijos de despacho.
     */
    public function existsForBase(int $baseId): bool
    {
        return $this->db->table($this->table)->where('base_incident_id', $baseId)->countAllResults() > 0;
    }

    /**
     * Indica si el incidente base ya tiene un hijo para esa corporación.
     */
    public function existsForBaseCorporation(int $baseId, int $corporationId): bool
    {
        return $this->db->table($this->table)
            ->where('base_incident_id', $baseId)
            ->where('corporation_id', $corporationId)
            ->countAllResults() > 0;
    }

    /**
     * Crea un hijo de despacho y devuelve su id.
     *
     * @param array<string, mixed> $data
     */
    public function createChild(array $data): int
    {
        $this->db->table($this->table)->insert($data);

        return (int) $this->db->insertID();
    }

    /**
     * Actualiza un hijo de despacho por id.
     *
     * @param array<string, mixed> $data
     */
    public function updateById(int $id, array $data): void
    {
        $this->db->table($this->table)->where('id', $id)->update($data);
    }

    /**
     * Toma el hijo solo si sigue Pendiente (condición atómica). Devuelve las filas cambiadas.
     *
     * @param array<string, mixed> $data
     */
    public function claimPending(int $id, array $data): int
    {
        $this->db->table($this->table)->where('id', $id)->where('status', IncidentModel::STATUS_PENDING)->update($data);

        return $this->db->affectedRows();
    }

    /**
     * Todos los hijos de un incidente base (divididos), con la corporación, en orden de creación.
     *
     * @return list<array<string, mixed>>
     */
    public function listForBase(int $baseId): array
    {
        return $this->db->table('incident_dispatches d')
            ->select('d.id, d.folio, d.status, d.origin, d.created_at, c.code AS corp_code, c.name AS corp_name', false)
            ->join('corporations c', 'c.id = d.corporation_id')
            ->where('d.base_incident_id', $baseId)
            ->orderBy('d.created_at', 'ASC')
            ->orderBy('d.id', 'ASC')
            ->get()->getResultArray();
    }

    public function countForBase(int $baseId): int
    {
        return $this->db->table($this->table)->where('base_incident_id', $baseId)->countAllResults();
    }
}
