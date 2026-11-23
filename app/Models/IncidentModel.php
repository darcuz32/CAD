<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Incidentes (tabla incidents).
 */
class IncidentModel extends Model
{
    public const STATUS_CAPTURING = 'capturando';
    public const STATUS_PENDING   = 'pendiente';
    public const STATUS_CANCELLED = 'cancelado';

    /** Etiquetas de los estados, para mostrarlos. */
    public const STATUSES = [
        self::STATUS_CAPTURING => 'Capturando',
        self::STATUS_PENDING   => 'Pendiente',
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
            ->where('i.status', self::STATUS_PENDING);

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
}
