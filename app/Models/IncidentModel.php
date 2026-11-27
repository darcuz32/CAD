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
        'service_id', 'zone_id', 'subzone_id', 'zc_id', 'patrol_flag', 'corporation_notice', 'cancel_reason_id', 'close_reason_id',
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
    public function board(int $limit = 200, ?int $serviceId = null): array
    {
        $select = 'i.id, i.folio, i.status, i.created_at, i.called_at, i.priority, t.code AS type_code, t.name AS type_name';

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
    public function search(array $filters, int $serviceId): array
    {
        $builder = $this->db->table('incidents i')
            ->select('i.id, i.folio, i.status, i.created_at, i.called_at, i.priority, i.location, i.municipality,
                i.reporter_first_name, i.reporter_paternal_surname, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left')
            ->where('i.emergency_service_id', $serviceId);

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

        $text = (string) ($filters['text'] ?? '');

        if ($text !== '') {
            $builder->groupStart()
                ->like('i.location', $text)
                ->orLike('i.municipality', $text)
                ->orLike('i.reporter_first_name', $text)
                ->orLike('i.reporter_paternal_surname', $text)
                ->orLike('i.reporter_phone', $text)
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
    public function capturingForService(int $serviceId): array
    {
        return $this->select('id, folio, status')
            ->where('emergency_service_id', $serviceId)
            ->where('status', self::STATUS_CAPTURING)
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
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

}
