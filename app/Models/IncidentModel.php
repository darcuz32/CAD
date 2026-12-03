<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;
use App\Models\Concerns\Transactional;

/**
 * Incidentes (tabla incidents).
 */
class IncidentModel extends Model
{
    use Transactional;

    /**
     * Estado que se muestra del incidente base según sus hijos: si alguno está Activo, Activo; si todos están
     * Cerrados o Cancelados, Cerrado; si no, su propio estado.
     *
     * @param list<string> $childStatuses
     */
    public static function derivedStatus(string $status, array $childStatuses): string
    {
        if (in_array(self::STATUS_ACTIVE, $childStatuses, true)) {
            return self::STATUS_ACTIVE;
        }

        if ($childStatuses !== [] && array_diff($childStatuses, [self::STATUS_CLOSED, self::STATUS_CANCELLED]) === []) {
            return self::STATUS_CLOSED;
        }

        return $status;
    }

    public const STATUS_CAPTURING = 'capturando';
    public const STATUS_PENDING   = 'pendiente';
    public const STATUS_CANCELLED = 'cancelado';
    public const STATUS_ACTIVE    = 'activo';
    public const STATUS_CLOSED    = 'cerrado';

    /** Etiquetas de los estados, para mostrarlos. */
    public const STATUSES = [
        self::STATUS_CAPTURING => 'Capturando',
        self::STATUS_PENDING   => 'Pendiente',
        self::STATUS_ACTIVE    => 'Activo',
        self::STATUS_CLOSED    => 'Cerrado',
        self::STATUS_CANCELLED => 'Cancelado',
    ];

    protected $table          = 'incidents';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'folio', 'status', 'capture_seconds', 'called_at', 'incident_type_id', 'incident_subtype_id', 'priority', 'reception_mode_id',
        'relevant', 'reviewed', 'happening', 'actual_at', 'cancel_reason', 'cancelled_at', 'cancelled_by', 'created_by', 'updated_by',
        'location', 'cross_streets', 'municipality', 'neighborhood', 'locality', 'state', 'reference', 'latitude', 'longitude',
        'emergency_service_id', 'corporation_id', 'notice_flag', 'dl_flag', 'cameras_flag',
        'pending_at', 'psychological_support', 'cancel_reason_id', 'duplicate_of_id', 'service_id', 'zone_id', 'subzone_id', 'zc_id', 'patrol_flag', 'corporation_notice', 'cancel_reason_id', 'close_reason_id',
        'assigned_to', 'assigned_at',
        'reporter_first_name', 'reporter_second_name', 'reporter_paternal_surname', 'reporter_maternal_surname',
        'reporter_sex', 'reporter_age', 'reporter_phone', 'reporter_contact_phone', 'reporter_address',
        'reporter_city', 'reporter_municipality', 'reporter_state', 'reporter_postal_code',
        'reporter_country', 'reporter_nationality',
    ];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    /**
     * Incidentes Capturando y Pendientes para el tablero de Inicio (los más recientes primero, máx. $limit c/u).
     *
     * @return array{capturing: list<array<string, mixed>>, pending: list<array<string, mixed>>}
     */
    /**
     * Incidentes Capturando y Pendientes. Con $serviceId, solo los de ese servicio de emergencia.
     *
     * @return array{capturing: list<array<string, mixed>>, pending: list<array<string, mixed>>}
     */
    /**
     * Pendientes del servicio que ya tienen hijos de despacho (para el operador, que no ve los hijos).
     *
     * @return list<array<string, mixed>>
     */
    public function pendingWithChildren(int $serviceId, int $limit = 200): array
    {
        return $this->db->table('incidents i')
            ->select('i.id, i.folio, i.status, i.created_by, i.created_at, i.called_at, i.pending_at, i.priority, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left')
            ->where('i.status', self::STATUS_PENDING)
            ->where('i.emergency_service_id', $serviceId)
            ->where('EXISTS (SELECT 1 FROM incident_dispatches d WHERE d.base_incident_id = i.id)', null, false)
            ->orderBy('i.updated_at', 'DESC')
            ->orderBy('i.id', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    public function board(int $limit = 200, ?int $serviceId = null): array
    {
        $select = 'i.id, i.folio, i.status, i.created_by, i.created_at, i.called_at, i.pending_at, i.priority, t.code AS type_code, t.name AS type_name';

        $capturingBuilder = $this->db->table('incidents i')
            ->select($select, false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left')
            ->where('i.status', self::STATUS_CAPTURING);

        $pendingBuilder = $this->db->table('incidents i')
            ->select($select, false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left')
            ->where('i.status', self::STATUS_PENDING)
            // Un incidente con hijos de despacho no aparece aquí: aparecen sus hijos.
            ->where('NOT EXISTS (SELECT 1 FROM incident_dispatches d WHERE d.base_incident_id = i.id)', null, false);

        if ($serviceId !== null) {
            $capturingBuilder->where('i.emergency_service_id', $serviceId);
            $pendingBuilder->where('i.emergency_service_id', $serviceId);
        }

        $capturing = $capturingBuilder
            ->orderBy('i.created_at', 'ASC')
            ->orderBy('i.id', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();

        $pending = $pendingBuilder
            ->orderBy('i.updated_at', 'DESC')
            ->orderBy('i.id', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();

        return ['capturing' => $capturing, 'pending' => $pending];
    }

    /**
     * Búsqueda de incidentes base de un servicio para el modal de Inicio. Devuelve hasta 101 filas
     * (una de más, para saber si hay más resultados). Filtros: folio, status, type_id, from, to, text.
     *
     * @param array<string, mixed> $filters
     *
     * @return list<array<string, mixed>>
     */
    public function search(array $filters, ?int $serviceId): array
    {
        $builder = $this->db->table('incidents i')
            ->select('i.id, i.folio, i.status, i.created_at, i.called_at, i.priority, i.location, i.municipality,
                i.reporter_first_name, i.reporter_paternal_surname, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left');

        if ($serviceId !== null) {
            $builder->where('i.emergency_service_id', $serviceId);
        }

        $folio = (string) ($filters['folio'] ?? '');

        if ($folio !== '') {
            $builder->like('i.folio', $folio);
        }

        $status = (string) ($filters['status'] ?? '');

        if (array_key_exists($status, self::STATUSES)) {
            $builder->where('i.status', $status);
        }

        $typeId = (int) ($filters['type_id'] ?? 0);

        if ($typeId > 0) {
            $builder->where('i.incident_type_id', $typeId);
        }

        $from = (string) ($filters['from'] ?? '');

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) === 1) {
            $builder->where('i.created_at >=', region_to_utc($from . ' 00:00:00'));
        }

        $to = (string) ($filters['to'] ?? '');

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) === 1) {
            $builder->where('i.created_at <=', region_to_utc($to . ' 23:59:59'));
        }

        $phone = trim((string) ($filters['phone'] ?? ''));

        if ($phone !== '') {
            $builder->like('i.reporter_phone', $phone);
        }

        // Incidentes con un vehículo cuya placa coincide (vehículos no eliminados).
        $plate = trim((string) ($filters['plate'] ?? ''));

        if ($plate !== '') {
            $vehicles = $this->db->table('vehicles v')
                ->select('v.incident_id')
                ->where('v.deleted_at', null)
                ->like('v.plate', $plate)
                ->getCompiledSelect();

            $builder->where("i.id IN ({$vehicles})", null, false);
        }

        // Detenido: nombre completo de un detenido no eliminado del incidente.
        $detainee = trim((string) ($filters['detainee'] ?? ''));

        if ($detainee !== '') {
            $pattern = $this->db->escape('%' . $this->db->escapeLikeString($detainee) . '%');
            $detainees = $this->db->table('detainees d')
                ->select('d.incident_id')
                ->where('d.deleted_at', null)
                ->getCompiledSelect();

            $builder->where("i.id IN ({$detainees} AND CONCAT_WS(' ', d.first_name, d.paternal_surname, d.maternal_surname) LIKE {$pattern})", null, false);
        }

        // Visibilidad por rol (operador): padres Pendiente o Activo, y sus propias capturas.
        if (isset($filters['visibleStatuses']) && is_array($filters['visibleStatuses'])) {
            $builder->groupStart()
                ->whereIn('i.status', $filters['visibleStatuses'])
                ->orGroupStart()
                    ->where('i.status', self::STATUS_CAPTURING)
                    ->where('i.created_by', (int) ($filters['capturingBy'] ?? 0))
                ->groupEnd()
            ->groupEnd();
        }

        $text = (string) ($filters['text'] ?? '');

        if ($text !== '') {
            $builder->groupStart()
                ->like('i.location', $text)
                ->orLike('i.municipality', $text)
                ->orLike('i.reporter_first_name', $text)
                ->orLike('i.reporter_paternal_surname', $text)
                ->groupEnd();
        }

        return $builder->orderBy('i.created_at', 'DESC')->orderBy('i.id', 'DESC')->limit(101)->get()->getResultArray();
    }

    /**
     * Incidentes por id con su tipo, para mostrar los ligados.
     *
     * @param list<int> $ids
     *
     * @return list<array<string, mixed>>
     */
    public function summariesByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        return $this->db->table('incidents i')
            ->select('i.id, i.folio, i.status, i.created_at, i.location, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left')
            ->whereIn('i.id', $ids)
            ->orderBy('i.created_at', 'DESC')
            ->get()->getResultArray();
    }

    /**
     * Incidentes en Capturando de un servicio, los más antiguos primero.
     *
     * @return list<array<string, mixed>>
     */
    public function capturingForService(?int $serviceId, ?int $createdBy = null): array
    {
        $builder = $this->select('id, folio, status')
            ->where('status', self::STATUS_CAPTURING);

        if ($serviceId !== null) {
            $builder->where('emergency_service_id', $serviceId);
        }

        if ($createdBy !== null) {
            $builder->where('created_by', $createdBy);
        }

        return $builder->orderBy('created_at', 'ASC')->orderBy('id', 'ASC')->findAll();
    }

    /**
     * Actualiza el incidente solo si sigue en el estado indicado (condición atómica para tomarlo).
     * Devuelve las filas cambiadas: 0 significa que ya cambió de estado.
     *
     * @param array<string, mixed> $data
     */
    public function updateIfStatus(int $id, string $status, array $data): int
    {
        $this->db->table($this->table)->where('id', $id)->where('status', $status)->update($data);

        return $this->db->affectedRows();
    }


    /**
     * Incidentes base Activos o con despachos (candidatos al estado Activo del operador).
     *
     * @return list<array<string, mixed>>
     */
    public function activeCandidates(int $serviceId, int $limit = 200): array
    {
        return $this->db->table('incidents i')
            ->select('i.id, i.folio, i.status, i.created_by, i.created_at, i.called_at, i.pending_at, i.assigned_at AS taken_at, i.priority, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left')
            ->where('i.emergency_service_id', $serviceId)
            ->groupStart()
                ->where('i.status', self::STATUS_ACTIVE)
                ->orWhere('EXISTS (SELECT 1 FROM incident_dispatches d WHERE d.base_incident_id = i.id)', null, false)
            ->groupEnd()
            ->orderBy('i.created_at', 'ASC')
            ->orderBy('i.id', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();
    }

}
