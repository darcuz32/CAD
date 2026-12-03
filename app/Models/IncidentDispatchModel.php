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
    public function pendingForService(?int $serviceId, ?int $corporationId): array
    {
        $builder = $this->db->table('incident_dispatches d')
            ->select('d.id, d.folio, d.status, d.created_at AS pending_at, b.created_at, b.called_at, b.priority, t.code AS type_code, t.name AS type_name', false)
            ->join('incidents b', 'b.id = d.base_incident_id')
            ->join('incident_types t', 't.id = b.incident_type_id', 'left')
            ->where('d.status', IncidentModel::STATUS_PENDING);

        if ($serviceId !== null) {
            $builder->where('b.emergency_service_id', $serviceId);
        }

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
    /**
     * Despachos (hijos) de una corporación para la búsqueda: folio y estado del hijo; tipo, fechas, ubicación y
     * reportante del incidente base.
     *
     * @param array<string, mixed> $filters
     *
     * @return list<array<string, mixed>>
     */
    public function searchForCorporation(array $filters, int $serviceId, int $corporationId): array
    {
        $builder = $this->db->table('incident_dispatches d')
            ->select('d.id, d.folio, d.status, b.id AS base_id, b.created_at, b.called_at, b.priority, b.location, b.municipality,
                b.reporter_first_name, b.reporter_paternal_surname, t.code AS type_code, t.name AS type_name', false)
            ->join('incidents b', 'b.id = d.base_incident_id')
            ->join('incident_types t', 't.id = b.incident_type_id', 'left')
            ->where('b.emergency_service_id', $serviceId)
            ->where('d.corporation_id', $corporationId)
            ->whereIn('d.status', [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE, IncidentModel::STATUS_CLOSED]);

        $folio = trim((string) ($filters['folio'] ?? ''));

        if ($folio !== '') {
            $builder->like('d.folio', $folio);
        }

        $status = (string) ($filters['status'] ?? '');

        if ($status !== '' && in_array($status, [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE, IncidentModel::STATUS_CLOSED, IncidentModel::STATUS_CANCELLED], true)) {
            $builder->where('d.status', $status);
        }

        $typeId = (int) ($filters['type_id'] ?? 0);

        if ($typeId > 0) {
            $builder->where('b.incident_type_id', $typeId);
        }

        $from = (string) ($filters['from'] ?? '');

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) === 1) {
            $builder->where('b.created_at >=', region_to_utc($from . ' 00:00:00'));
        }

        $to = (string) ($filters['to'] ?? '');

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) === 1) {
            $builder->where('b.created_at <=', region_to_utc($to . ' 23:59:59'));
        }

        $text = (string) ($filters['text'] ?? '');

        if ($text !== '') {
            $builder->groupStart()
                ->like('b.location', $text)
                ->orLike('b.municipality', $text)
                ->orLike('b.reporter_first_name', $text)
                ->orLike('b.reporter_paternal_surname', $text)
                ->groupEnd();
        }

        $phone = trim((string) ($filters['phone'] ?? ''));

        if ($phone !== '') {
            $builder->like('b.reporter_phone', $phone);
        }

        $plate = trim((string) ($filters['plate'] ?? ''));

        if ($plate !== '') {
            $vehicles = $this->db->table('vehicles vh')
                ->select('vh.incident_id')
                ->where('vh.deleted_at', null)
                ->like('vh.plate', $plate)
                ->getCompiledSelect();

            $builder->where("b.id IN ({$vehicles})", null, false);
        }

        $detainee = trim((string) ($filters['detainee'] ?? ''));

        if ($detainee !== '') {
            $pattern   = $this->db->escape('%' . $this->db->escapeLikeString($detainee) . '%');
            $detainees = $this->db->table('detainees dt')
                ->select('dt.incident_id')
                ->where('dt.deleted_at', null)
                ->getCompiledSelect();

            $builder->where("b.id IN ({$detainees} AND CONCAT_WS(' ', dt.first_name, dt.paternal_surname, dt.maternal_surname) LIKE {$pattern})", null, false);
        }

        return $builder->orderBy('b.created_at', 'DESC')->orderBy('d.id', 'DESC')->limit(101)->get()->getResultArray();
    }

    /**
     * Estados de los despachos (hijos) de cada incidente base: base_id => [estado, ...].
     *
     * @param list<int> $baseIds
     *
     * @return array<int, list<string>>
     */
    public function statusesByBase(array $baseIds): array
    {
        if ($baseIds === []) {
            return [];
        }

        $rows = $this->db->table($this->table)
            ->select('base_incident_id, status')
            ->whereIn('base_incident_id', $baseIds)
            ->get()->getResultArray();

        $map = [];

        foreach ($rows as $row) {
            $map[(int) $row['base_incident_id']][] = $row['status'];
        }

        return $map;
    }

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

    /**
     * Despachos (hijos) Activos del servicio, opcionalmente de una corporación (para el tablero).
     *
     * @return list<array<string, mixed>>
     */
    public function activeForService(?int $serviceId, ?int $corporationId): array
    {
        $builder = $this->db->table('incident_dispatches d')
            ->select('d.id, d.folio, d.status, d.assigned_at AS taken_at, b.created_at, b.called_at, b.priority, t.code AS type_code, t.name AS type_name', false)
            ->join('incidents b', 'b.id = d.base_incident_id')
            ->join('incident_types t', 't.id = b.incident_type_id', 'left')
            ->where('d.status', IncidentModel::STATUS_ACTIVE);

        if ($serviceId !== null) {
            $builder->where('b.emergency_service_id', $serviceId);
        }

        if ($corporationId !== null) {
            $builder->where('d.corporation_id', $corporationId);
        }

        return $builder->orderBy('b.created_at', 'ASC')->orderBy('d.id', 'ASC')->limit(200)->get()->getResultArray();
    }

}
