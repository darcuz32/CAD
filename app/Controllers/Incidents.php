<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Libraries\IncidentRef;
use App\Models\IncidentModel;
use App\Models\IncidentSubtypeModel;
use App\Models\IncidentTypeModel;
use App\Models\ReceptionModeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

class Incidents extends BaseController
{
    private const LOCATION_FIELDS = [
        'location', 'municipality', 'neighborhood', 'cross_streets', 'locality', 'state', 'reference', 'latitude', 'longitude',
    ];

    private const MISSING_FIELDS = [
        'first_name', 'second_name', 'paternal_surname', 'maternal_surname', 'sex', 'age',
        'physical_description', 'clothing', 'last_seen', 'notes',
    ];

    private const AGGRESSOR_FIELDS = [
        'first_name', 'second_name', 'paternal_surname', 'maternal_surname', 'sex', 'age', 'notes',
    ];

    private const REPORTER_FIELDS = [
        'reporter_first_name', 'reporter_second_name', 'reporter_paternal_surname', 'reporter_maternal_surname',
        'reporter_sex', 'reporter_age', 'reporter_phone', 'reporter_contact_phone', 'reporter_address',
        'reporter_city', 'reporter_municipality', 'reporter_state', 'reporter_postal_code',
        'reporter_country', 'reporter_nationality',
    ];

    /**
     * Crea un incidente con solo su folio (POST incidentes/borrador).
     * Se llama desde el botón "Nuevo Incidente" de Inicio.
     */
    public function draft(): ResponseInterface
    {
        try {
            $incident = service('incidentService')->createDraft((int) auth()->id(), $this->scopeServiceId());
        } catch (RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }

        return $this->json(['ok' => true] + $incident);
    }

    /**
     * Formulario de un incidente o de su hijo de despacho, como fragmento HTML (GET incidentes/(ref)/tab).
     */
    public function tab(string $id): string
    {
        $ref      = IncidentRef::parse($id);
        $base     = $this->findIncident($ref['base']);
        $dispatch = $ref['dispatch'];
        $incident = $this->withDispatch($base, $ref['row']);
        $status   = $incident['status'];
        $userId   = (int) auth()->id();
        $baseId   = $ref['base'];

        if (! $this->canViewRecord($base, $ref['row'])) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Quien abre un incidente que no creó queda registrado (búsqueda, ligados, divididos o tablero).
        if ((int) $base['created_by'] !== $userId) {
            service('audit')->log(
                \App\Services\AuditService::ACTION_VIEW,
                'incidents',
                $baseId,
                null,
                [
                    'ref'        => $id,
                    'dispatch'   => $dispatch,
                    'source'     => mb_substr(preg_replace('/[^a-z_]/', '', (string) $this->request->getGet('source')) ?? '', 0, 60) ?: 'desconocido',
                    'created_by' => (int) $base['created_by'],
                    'status'     => $incident['status'],
                ],
            );
        }

        // Despachador asignado: el incidente está Activo y es suyo; puede modificar Corporación y Avisos.
        $dispatchEditable = $status === IncidentModel::STATUS_ACTIVE
            && (int) $incident['assigned_to'] === $userId
            && auth()->user()->can('incidents.dispatch');

        // Editable solo para quien creó el incidente, mientras esté en Capturando. Si no, es de solo lectura.
        $isSupervisor = auth()->user()->can('incidents.supervise');
        $editable = $status === IncidentModel::STATUS_CAPTURING && ((int) $incident['created_by'] === $userId || $isSupervisor) && auth()->user()->can('incidents.edit');

        // Supervisor: puede editar el incidente base en cualquier estado (no cancelado), salvo el tipo.
        // En Pendiente no se edita nada; en Activo el supervisor guarda al cambiar cada dato (sin botón).
        $supervisorEdit = $dispatch === null && ! $editable && ! in_array($status, [IncidentModel::STATUS_CANCELLED, IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE], true) && auth()->user()->can('incidents.supervise');

        // El supervisor también puede editar cualquier despacho (Corporación, Avisos y unidades).
        if (auth()->user()->can('incidents.supervise') && $dispatch !== null) {
            // Un hijo Pendiente no se edita (ni Rondín ni notificación) hasta que alguien lo toma.
            $dispatchEditable = ! in_array($status, [IncidentModel::STATUS_CANCELLED, IncidentModel::STATUS_PENDING], true);
        }

        // Incidente Activo asignado a quien consulta: sus datos base se editan y guardan al cambiar cada dato.
        $activeEditable = $dispatch === null && $status === IncidentModel::STATUS_ACTIVE
            && ((int) $incident['assigned_to'] === $userId || auth()->user()->can('incidents.supervise'));

        $notCancelled = $status !== IncidentModel::STATUS_CANCELLED;
        $canEdit      = $notCancelled && auth()->user()->can('incidents.edit');
        // Avisos: Pendiente nunca; captura, creador o supervisor; Activo, despachador asignado o supervisor.
        // Avisos: el operador que captura no los modifica. Los edita el supervisor (salvo Pendiente y cancelado)
        // y el despachador asignado de un incidente o despacho Activo.
        $closedView = ($dispatch === null ? $this->derivedBaseStatus($base) : $status) === IncidentModel::STATUS_CLOSED;
        $avisosAllowed = $notCancelled && $status !== IncidentModel::STATUS_PENDING && ($isSupervisor
            || ($status === IncidentModel::STATUS_ACTIVE && (int) $incident['assigned_to'] === $userId && auth()->user()->can('incidents.dispatch')));

        // Agregar corporaciones: solo mientras se captura (en Pendiente no se agrega nada).
        $canRequest   = $dispatch === null && $canEdit && $status === IncidentModel::STATUS_CAPTURING;

        $notes = model(\App\Models\IncidentNoteModel::class)->listVisible($baseId, $dispatch);

        $requests = $this->requestRows($baseId);

        // Tiempo en Pendiente: desde que el base terminó la captura, o desde que se creó el hijo de despacho.
        $pendingAt = null;

        if ($status === IncidentModel::STATUS_PENDING) {
            $pendingAt = $dispatch !== null
                ? (model(\App\Models\IncidentDispatchModel::class)->find($dispatch)['created_at'] ?? null)
                : ($base['pending_at'] ?? null);
        }

        // Corporaciones que se pueden agregar: no las de la matriz del tipo ni las ya agregadas.
        $matrixIds  = $base['incident_type_id'] ? model(\App\Models\AttentionMatrixModel::class)->corporationIdsFor((int) $base['incident_type_id']) : [];
        $addedIds   = array_map(static fn (array $row): int => (int) $row['corporation_id'], $requests);
        $requestable = array_values(array_filter(
            model(\App\Models\CorporationModel::class)->orderBy('code', 'ASC')->findAll(),
            static fn (array $corporation): bool => ! in_array((int) $corporation['id'], [...$matrixIds, ...$addedIds], true),
        ));

        return view('incidents/_tab', [
            'isDispatch'       => $dispatch !== null,
            'dispatchCorporationName' => $this->corporationLabel($incident['corporation_id'] ?? null),
            'service'          => $incident['emergency_service_id'] ? model(\App\Models\EmergencyServiceModel::class)->find((int) $incident['emergency_service_id']) : null,
            'modes'            => model(ReceptionModeModel::class)->orderBy('code', 'ASC')->findAll(),
            'editable'         => $editable || $supervisorEdit,
            'creatorEditable'  => $editable,
            'supervisorEdit'   => $supervisorEdit,
            // Cancelar: solo en Activo, para el despachador responsable, supervisor o superadmin.
            'canCancel'        => $dispatch === null && $status === IncidentModel::STATUS_ACTIVE
                && ($isSupervisor || (int) $incident['assigned_to'] === $userId) && auth()->user()->can('incidents.cancel'),
            'dispatchEditable' => $dispatchEditable,
            'pendingSince'     => $this->sinceEpoch($pendingAt),
            // Aviso de incidente tomado: lo ven el despachador que lo tomó, supervisor y superadmin.
            'takenBy'          => ($incident['assigned_to'] !== null && $status === IncidentModel::STATUS_ACTIVE
                && ((int) $incident['assigned_to'] === $userId || $isSupervisor))
                ? (string) (model(\App\Models\UserModel::class)->find((int) $incident['assigned_to'])?->username ?? '')
                : null,
            'activeEditable'   => $activeEditable,
            'corporations'     => $requestable,
            'matrix'           => $this->matrixNames((int) $base['incident_type_id']),
            'requests'         => $requests,
            'canRequest'       => $canRequest,
            'missingCount'     => $this->countScoped(\App\Models\MissingPersonModel::class, $baseId, $dispatch),
            'canMissing'       => $avisosAllowed,
            'aggressorCount'   => $this->countScoped(\App\Models\AggressorModel::class, $baseId, $dispatch),
            'canAggressor'     => $avisosAllowed,
            'attachmentCount'  => $this->countScoped(\App\Models\IncidentAttachmentModel::class, $baseId, $dispatch),
            'canAttach'        => $avisosAllowed,
            'extortionCount'   => $this->countScoped(\App\Models\ExtortionModel::class, $baseId, $dispatch),
            'canExtortion'     => $avisosAllowed,
            'linkedCount'      => $this->linkedCount($baseId),
            // En un hijo, Divididos muestra su incidente padre (una sola fila).
            'dividedCount'     => $dispatch === null ? model(\App\Models\IncidentDispatchModel::class)->countForBase($baseId) : 1,
            'injuredCount'     => $this->countScoped(\App\Models\InjuredModel::class, $baseId, $dispatch),
            'deceasedCount'    => $this->countScoped(\App\Models\InjuredModel::class, $baseId, $dispatch, ['death_flag' => 1]),
            'canInjured'       => $avisosAllowed,
            'detainedCount'    => $this->countScoped(\App\Models\DetainedModel::class, $baseId, $dispatch),
            'canDetained'      => $avisosAllowed,
            'vehicleCount'     => $this->countScoped(\App\Models\VehicleModel::class, $baseId, $dispatch),
            'canVehicle'       => $avisosAllowed,
            'stolenCount'      => $this->countScoped(\App\Models\StolenVehicleModel::class, $baseId, $dispatch),
            'canStolen'        => $avisosAllowed,
            'corpCatalog'      => $this->corporationCatalog($incident['corporation_id'] ?? null),
            'cancelReasonName' => $incident['cancel_reason_id'] ? (\App\Models\CatalogModel::forTable('cancel_reasons')->find((int) $incident['cancel_reason_id'])['name'] ?? null) : '',
            'closeReasonName'  => $incident['close_reason_id'] ? (\App\Models\CatalogModel::forTable('close_reasons')->find((int) $incident['close_reason_id'])['name'] ?? null) : '',
            // Notas: operador y supervisor en el incidente base (no cancelado); en un hijo, las mismas reglas del servidor.
            'creatorName'      => (string) (model(\App\Models\UserModel::class)->find((int) $incident['created_by'])?->username ?? ''),
            'assignedAt'       => $incident['assigned_at'] ? region_datetime((string) $incident['assigned_at'], 'd/m/Y H:i') : '',
            'assignedName'     => $incident['assigned_to'] !== null ? (string) (model(\App\Models\UserModel::class)->find((int) $incident['assigned_to'])?->username ?? '') : '',
            'duplicateOfFolio' => (string) (model(IncidentModel::class)->find((int) ($base['duplicate_of_id'] ?? 0))['folio'] ?? ''),
            'canViewLists'     => $editable || $dispatchEditable || $canRequest || ($dispatch === null
                ? IncidentModel::derivedStatus($incident['status'], model(\App\Models\IncidentDispatchModel::class)->statusesByBase([$baseId])[$baseId] ?? []) === IncidentModel::STATUS_CLOSED
                : $incident['status'] === IncidentModel::STATUS_CLOSED),
            'headerStatus'     => $dispatch === null ? IncidentModel::derivedStatus($incident['status'], model(\App\Models\IncidentDispatchModel::class)->statusesByBase([$baseId])[$baseId] ?? []) : $incident['status'],
            'canAudit'         => auth()->user()->inGroup('supervisor', 'superadmin'),
            'canFormats'       => $isSupervisor || ($incident['assigned_to'] !== null && (int) $incident['assigned_to'] === $userId),
            'canNote'          => $status !== IncidentModel::STATUS_CANCELLED && ! ($closedView && ! $isSupervisor) && ($status === IncidentModel::STATUS_PENDING
                ? $isSupervisor
                : ($dispatch === null
                    ? ($editable || $isSupervisor || auth()->user()->inGroup('operador', 'supervisor'))
                    : ($isSupervisor || $dispatchEditable))),
            'notes'            => $notes,
            'incident'         => $incident,
            'type'             => $base['incident_type_id'] ? model(IncidentTypeModel::class)->find((int) $base['incident_type_id']) : null,
            'subtype'          => $base['incident_subtype_id'] ? model(IncidentSubtypeModel::class)->find((int) $base['incident_subtype_id']) : null,
            'statuses'         => IncidentModel::STATUSES,
            // Cancelar o cerrar un despacho: solo para el hijo, con su motivo del catálogo.
            'isDispatchChild'  => $dispatch !== null,
            'dispatchCancelable' => $dispatch !== null && $status === IncidentModel::STATUS_ACTIVE
                && ($isSupervisor || (int) $incident['assigned_to'] === $userId) && auth()->user()->can('incidents.cancel'),
            'dispatchClosable' => $dispatchEditable,
            'cancelReasons'    => \App\Models\CatalogModel::forTable('cancel_reasons')->listOrdered(),
            'closeReasons'     => \App\Models\CatalogModel::forTable('close_reasons')->listOrdered(),
            // Unidades asignadas (solo en los hijos de despacho).
            'unitAssignments'  => $this->unitAssignmentsFor($dispatch),
            // Apoyo psicológico: texto del incidente base; lo edita solo operador o supervisor (no en Pendiente).
            'supportText'      => (string) ($base['psychological_support'] ?? ''),
            'canEditSupport'   => auth()->user()->inGroup('operador', 'supervisor') && $base['status'] !== IncidentModel::STATUS_PENDING && ! ($closedView && ! $isSupervisor),
            // Un hijo de despacho solo recibe unidades de su corporación.
            'units'            => $this->unitOptionsFor($dispatch),
            'canAssignUnits'   => $dispatchEditable,
        ]);
    }

    /**
     * Guarda los datos de un incidente base (POST incidentes/(id)).
     */
    public function update(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $calledTime = trim((string) $this->request->getPost('called_time'));
        $subtype    = (string) $this->request->getPost('incident_subtype_id');
        $type       = (string) $this->request->getPost('incident_type_id');
        $priority   = (string) $this->request->getPost('priority');

        $input = [
            'called_time'         => $calledTime === '' ? null : $calledTime,
            'incident_type_id'    => $type === '' ? null : (int) $type,
            'incident_subtype_id' => $subtype === '' ? null : (int) $subtype,
            'priority'            => $priority === '' ? null : (int) $priority,
            'reception_mode_id'  => (string) $this->request->getPost('reception_mode_id') === '' ? null : (int) $this->request->getPost('reception_mode_id'),
            'relevant'            => $this->request->getPost('relevant') !== null,
            'reviewed'            => $this->request->getPost('reviewed') !== null,
            'happening'           => $this->request->getPost('happening') !== null,
            'actual_at'           => $this->parseActualAt((string) $this->request->getPost('actual_at')),
            'location'            => array_combine(self::LOCATION_FIELDS, array_map(
                fn (string $name): string => in_array($name, ['latitude', 'longitude'], true)
                    ? str_replace(',', '.', trim((string) $this->request->getPost($name)))
                    : (string) $this->request->getPost($name),
                self::LOCATION_FIELDS,
            )),
            'patrol_flag'         => $this->request->getPost('patrol_flag') !== null,
            'corporation_notice'  => (string) $this->request->getPost('corporation_notice'),
            'notice_flag'         => $this->request->getPost('notice_flag') !== null,
            'dl_flag'             => $this->request->getPost('dl_flag') !== null,
            'cameras_flag'        => $this->request->getPost('cameras_flag') !== null,
            'pel_flag'        => $this->request->getPost('pel_flag') !== null,
            'avper_flag'        => $this->request->getPost('avper_flag') !== null,
            'avtel_flag'        => $this->request->getPost('avtel_flag') !== null,
            'corporation_id'      => (string) $this->request->getPost('corporation_id') === '' ? null : (int) $this->request->getPost('corporation_id'),
            'reporter'            => array_combine(self::REPORTER_FIELDS, array_map(
                fn (string $name): string => trim((string) $this->request->getPost($name)),
                self::REPORTER_FIELDS,
            )),
        ];

        // Quien no captura el incidente (y tiene el permiso supervisor) lo edita con el camino de supervisión.
        $userId           = (int) auth()->id();
        $current          = model(IncidentModel::class)->find($id);
        $creatorCapturing = $current !== null && $current['status'] === IncidentModel::STATUS_CAPTURING
            && ((int) $current['created_by'] === $userId || auth()->user()->can('incidents.supervise'));
        $supervising     = ! $creatorCapturing && auth()->user()->can('incidents.supervise');

        $activeBase = $current !== null && $current['status'] === IncidentModel::STATUS_ACTIVE && (int) $current['assigned_to'] === $userId;

        try {
            if ($supervising) {
                service('incidentService')->superviseSave($id, $input, $userId);
            } elseif ($activeBase) {
                service('incidentService')->saveActiveBase($id, $input, $userId);
            } else {
                service('incidentService')->save($id, $input, $userId);
            }
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        if ($supervising || $activeBase) {
            return $this->json(['ok' => true, 'message' => 'Cambios guardados.']);
        }

        $saved = model(IncidentModel::class)->find($id);

        return $this->json([
            'ok'           => true,
            'message'      => 'Captura terminada: el incidente queda Pendiente.',
            'status'       => IncidentModel::STATUS_PENDING,
            'statusLabel'  => IncidentModel::STATUSES[IncidentModel::STATUS_PENDING],
            'captureLabel' => $this->formatDuration((int) $saved['capture_seconds']),
        ]);
    }

    /**
     * Cancela el folio con su motivo (POST incidentes/(id)/cancelar). Solo el incidente base se cancela.
     */
    public function cancel(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        // Un hijo de despacho se cancela con su motivo del catálogo; solo cambia ese hijo.
        if ($ref['dispatch'] !== null) {
            try {
                $duplicate = (string) $this->request->getPost('duplicate_of');
                service('incidentService')->cancelDispatch(
                    $ref['dispatch'],
                    (int) $this->request->getPost('reason_id'),
                    (int) auth()->id(),
                    $duplicate === '' ? null : (int) $duplicate,
                );
            } catch (InvalidArgumentException | RuntimeException $e) {
                return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
            }

            return $this->json(['ok' => true, 'message' => 'Despacho cancelado.', 'status' => IncidentModel::STATUS_CANCELLED, 'statusLabel' => IncidentModel::STATUSES[IncidentModel::STATUS_CANCELLED]]);
        }

        try {
            $duplicate = (string) $this->request->getPost('duplicate_of');
            service('incidentService')->cancel(
                $ref['base'],
                (int) $this->request->getPost('reason_id'),
                $duplicate === '' ? null : (int) $duplicate,
                (int) auth()->id(),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'          => true,
            'message'     => 'Folio cancelado.',
            'status'      => IncidentModel::STATUS_CANCELLED,
            'statusLabel' => IncidentModel::STATUSES[IncidentModel::STATUS_CANCELLED],
        ]);
    }

    /**
     * Toma la asignación de un incidente Pendiente o de un hijo de despacho (POST incidentes/(ref)/tomar).
     */
    public function take(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            if ($ref['dispatch'] !== null) {
                service('incidentService')->takeDispatch($ref['dispatch'], (int) auth()->id());
            } else {
                service('incidentService')->takeAssignment($ref['base'], (int) auth()->id());
            }
        } catch (RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Asignación tomada: queda Activo.']);
    }

    /**
     * Guarda Corporación y Avisos del despachador asignado (POST incidentes/(ref)/despacho).
     */
    public function dispatchSave(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $input = [
            'corporation_id'     => (string) $this->request->getPost('corporation_id'),
            'corporation_notice' => (string) $this->request->getPost('corporation_notice'),
            'patrol_flag'        => $this->request->getPost('patrol_flag') !== null,
            'notice_flag'        => $this->request->getPost('notice_flag') !== null,
            'dl_flag'            => $this->request->getPost('dl_flag') !== null,
            'cameras_flag'       => $this->request->getPost('cameras_flag') !== null,
            'pel_flag'       => $this->request->getPost('pel_flag') !== null,
            'avper_flag'       => $this->request->getPost('avper_flag') !== null,
            'avtel_flag'       => $this->request->getPost('avtel_flag') !== null,
        ];

        try {
            if ($ref['dispatch'] !== null) {
                service('incidentService')->saveDispatchChild($ref['dispatch'], $input, (int) auth()->id());
            } else {
                service('incidentService')->saveDispatch($ref['base'], $input, (int) auth()->id());
            }
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Corporación y avisos guardados.']);
    }

    /**
     * Agrega una corporación adicional al incidente base (POST incidentes/(id)/corporaciones, campo corporation_id).
     * En Pendiente, solo un administrador la agrega y crea el hijo al momento; en Capturando queda como borrador.
     */
    public function addCorporation(int $id): ResponseInterface
    {
        $this->findIncident($id);

        try {
            $result = service('incidentService')->addCorporation(
                $id,
                (int) $this->request->getPost('corporation_id'),
                (int) auth()->id(),
                auth()->user()->can('incidents.assign_corporation'),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'         => true,
            'message'    => $result['dispatched'] ? 'Corporación agregada: su hijo de despacho ya fue creado.' : 'Corporación agregada como borrador.',
            'dispatched' => $result['dispatched'],
        ]);
    }

    /**
     * Quita una corporación adicional de borrador (POST incidentes/(id)/corporaciones/(id)/quitar).
     */
    public function removeCorporation(int $id, int $requestId): ResponseInterface
    {
        $this->findIncident($id);

        try {
            service('incidentService')->removeCorporation($id, $requestId, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Corporación quitada del incidente.']);
    }

    /**
     * Guarda el apoyo psicológico del incidente (POST incidentes/(ref)/apoyo).
     */
    public function saveSupport(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->saveSupport($ref['base'], (string) $this->request->getPost('support'), (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Apoyo psicológico guardado.']);
    }

    /**
     * Asigna una unidad a un hijo de despacho (POST incidentes/(ref)/unidades): unit_id. Inicio = ahora; fin = al terminarla.
     */
    public function assignUnit(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        if ($ref['dispatch'] === null) {
            return $this->json(['ok' => false, 'error' => 'Las unidades se asignan a un despacho por corporación.'], 422);
        }

        try {
            service('incidentService')->assignUnit(
                $ref['dispatch'],
                (int) $this->request->getPost('unit_id'),
                null,
                '',
                (int) auth()->id(),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Unidad asignada.']);
    }

    /**
     * Libera una unidad asignada (POST incidentes/(ref)/unidades/(asignación)/liberar).
     */
    public function releaseUnit(string $id, int $assignmentId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->releaseUnit((int) $ref['dispatch'], $assignmentId, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Unidad liberada. Su registro se conserva.']);
    }

    /**
     * Marca que la unidad llegó al lugar (POST incidentes/(ref)/unidades/(asignación)/llegada).
     */
    public function arriveUnit(string $id, int $assignmentId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->markUnitArrived((int) $ref['dispatch'], $assignmentId, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Unidad marcada como llegada al lugar.']);
    }

    /**
     * Agrega una nota a una asignación de unidad (POST incidentes/(ref)/unidades/(asignación)/notas).
     */
    public function noteUnit(string $id, int $assignmentId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->addUnitAssignmentNote((int) $ref['dispatch'], $assignmentId, (string) $this->request->getPost('note'), (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Nota guardada en la asignación.']);
    }

    /**
     * Coordinador: todas las unidades agrupadas por corporación, con su estado en este momento.
     * Una unidad está ocupada si tiene una asignación de un despacho Activo que ya empezó y que no ha terminado
     * (sin fin, o con fin posterior a ahora). Se consulta por sondeo desde el modal de Inicio.
     */
    public function unitStatus(): ResponseInterface
    {
        $now = gmdate('Y-m-d H:i:s');

        $busy = [];

        foreach (model(\App\Models\DispatchUnitAssignmentModel::class)->busyAt($now) as $row) {
            $busy[(int) $row['unit_id']] = $row;
        }

        $units = [];

        foreach (model(\App\Models\UnitModel::class)->allOrdered() as $unit) {
            $assignment = $busy[(int) $unit['id']] ?? null;

            $units[(int) $unit['corporation_id']][] = [
                'id'       => (int) $unit['id'],
                'code'     => $unit['code'],
                'name'     => $unit['name'],
                'busy'     => $assignment !== null,
                'incident' => $assignment === null ? null : [
                    // Se abre la pestaña del despacho (hijo) que tiene la unidad.
                    'id'          => 'd' . $assignment['dispatch_id'],
                    'folio'       => $assignment['dispatch_folio'],
                    'corporation' => $assignment['dispatch_corporation_code'],
                    'since'       => region_datetime((string) $assignment['started_at'], 'd/m/Y H:i'),
                    'until'       => $assignment['ends_at'] === null ? null : region_datetime((string) $assignment['ends_at'], 'd/m/Y H:i'),
                    // Tiempo en el estado actual: desde la asignación, o desde que llegó al lugar.
                    'statusSince' => strtotime(($assignment['arrived_at'] ?? $assignment['started_at']) . ' UTC'),
                ],
            ];
        }

        $corporations = array_map(static fn (array $corporation): array => [
            'id'    => (int) $corporation['id'],
            'code'  => $corporation['code'],
            'name'  => $corporation['name'],
            'units' => $units[(int) $corporation['id']] ?? [],
        ], model(\App\Models\CorporationModel::class)->listForSelect());

        return $this->response->setJSON(['generatedAt' => region_datetime($now, 'H:i:s'), 'corporations' => $corporations]);
    }

    /**
     * Unidades que se pueden asignar: las de la corporación del hijo (o todas, si es el incidente base).
     *
     * @return list<array<string, mixed>>
     */
    private function unitOptionsFor(?int $dispatch): array
    {
        if ($dispatch === null) {
            return model(\App\Models\UnitModel::class)->forCorporation(null);
        }

        $corporationId = model(\App\Models\IncidentDispatchModel::class)->corporationIdOf($dispatch);

        return model(\App\Models\UnitModel::class)->forCorporation((int) $corporationId);
    }

    /**
     * Todas las unidades de una corporación con su estado (GET incidentes/unidades-corporacion?dispatch=d7).
     * Despachador: la corporación de su usuario. Superadmin: la corporación del despacho que tiene abierto.
     */
    public function unitsForCorporation(): ResponseInterface
    {
        $user = auth()->user();

        if (! $user->inGroup('superadmin', 'despachador')) {
            return $this->json(['ok' => false, 'error' => 'Solo superadmin y despachador pueden ver esta asignación.'], 403);
        }

        if ($user->inGroup('superadmin')) {
            $dispatchRef = (string) $this->request->getGet('dispatch');
            $dispatchId  = $dispatchRef === '' ? null : IncidentRef::parse($dispatchRef)['dispatch'];

            if ($dispatchId === null) {
                return $this->json(['ok' => false, 'error' => 'Abre un despacho de corporación para ver sus unidades.'], 422);
            }

            $corporationId = model(\App\Models\IncidentDispatchModel::class)->corporationIdOf($dispatchId);
        } else {
            $corporationId = IncidentRef::userCorporationId();

            if ($corporationId === null) {
                return $this->json(['ok' => false, 'error' => 'Tu usuario no tiene una corporación asignada.'], 422);
            }
        }

        $corporation = model(\App\Models\CorporationModel::class)->find($corporationId)
            ?? throw PageNotFoundException::forPageNotFound();

        $now  = gmdate('Y-m-d H:i:s');
        $busy = [];

        foreach (model(\App\Models\DispatchUnitAssignmentModel::class)->busyAt($now) as $row) {
            $busy[(int) $row['unit_id']] = $row;
        }

        $userId   = (int) auth()->id();
        $services = service('incidentService');

        // Destino de "Asignar": el despacho activo que el usuario puede manejar, de la misma corporación.
        $target  = null;
        $request = (string) $this->request->getGet('dispatch');

        if (preg_match('/^d\d+$/', $request) === 1) {
            try {
                $targetId  = IncidentRef::parse($request)['dispatch'];
                $targetRow = $targetId !== null ? model(\App\Models\IncidentDispatchModel::class)->find($targetId) : null;

                if ($targetRow !== null && (int) $targetRow['corporation_id'] === (int) $corporationId
                    && $targetRow['status'] === IncidentModel::STATUS_ACTIVE && $services->canManageUnits($targetId, $userId)) {
                    $target = ['ref' => 'd' . $targetId, 'folio' => $targetRow['folio']];
                }
            } catch (\Throwable $e) {
                $target = null;
            }
        }

        $units = array_map(static function (array $unit) use ($busy, $now, $userId, $services, $target): array {
            $label      = $unit['code'];
            $assignment = $busy[(int) $unit['id']] ?? null;

            if ($assignment === null) {
                return [
                    'id'           => (int) $unit['id'],
                    'label'        => $label,
                    'busy'         => false,
                    'status'       => 'Disponible',
                    'statusKey'    => null,
                    'folio'        => '',
                    'ref'          => null,
                    'assignmentId' => null,
                    'assigned'     => '',
                    'arrived'      => '',
                    'finished'     => '',
                    'since'        => null,
                    'canArrive'    => false,
                    'canFinish'    => false,
                    'canAssign'    => $target !== null,
                    'targetRef'    => $target['ref'] ?? null,
                ];
            }

            $status = self::unitStatusOf($assignment, $now);
            $manage = $services->canManageUnits((int) $assignment['dispatch_id'], $userId);

            return [
                'id'           => (int) $unit['id'],
                'label'        => $label,
                'busy'         => true,
                'status'       => $status['label'],
                'statusKey'    => $status['key'],
                'folio'        => $assignment['dispatch_folio'],
                'ref'          => 'd' . $assignment['dispatch_id'],
                'assignmentId' => (int) $assignment['assignment_id'],
                'assigned'     => $status['assigned'],
                'arrived'      => $status['arrived'] ?? '',
                'finished'     => $status['finished'] ?? '',
                'since'        => $status['since'],
                'canArrive'    => $manage && $status['key'] === 'asignada',
                'canFinish'    => $manage && $status['key'] !== 'terminada',
                'canAssign'    => false,
                'targetRef'    => null,
            ];
        }, model(\App\Models\UnitModel::class)->forCorporation((int) $corporationId));

        return $this->response->setJSON([
            'ok'          => true,
            'generatedAt' => region_datetime($now, 'H:i:s'),
            'corporation' => ['code' => $corporation['code'], 'name' => $corporation['name']],
            'units'       => $units,
            'target'      => $target,
        ]);
    }

    /**
     * Estado actual de una asignación de unidad y sus fechas. Solo "Asignada" y "Llegó al lugar" tienen tiempo en estado.
     *
     * @param array<string, mixed> $row
     *
     * @return array{key: string, label: string, since: ?int, assigned: string, arrived: ?string, finished: ?string}
     */
    private static function unitStatusOf(array $row, string $now): array
    {
        $at       = static fn (?string $utc): ?string => $utc === null ? null : region_datetime($utc, 'd/m/Y H:i');
        $arrived  = $row['arrived_at'] ?? null;
        $finished = $row['ends_at'] !== null && $row['ends_at'] <= $now;

        if ($finished) {
            $key   = 'terminada';
            $label = 'Terminada';
            $since = null;
        } elseif ($arrived !== null) {
            $key   = 'llegada';
            $label = 'Llegó al lugar';
            $since = strtotime($arrived . ' UTC');
        } else {
            $key   = 'asignada';
            $label = 'Asignada';
            $since = strtotime($row['started_at'] . ' UTC');
        }

        // Terminada: tiempo total entre la asignación y la terminación (HH:MM:SS).
        $duration = null;

        if ($finished) {
            $seconds  = max(0, strtotime($row['ends_at'] . ' UTC') - strtotime($row['started_at'] . ' UTC'));
            $duration = sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
        }

        return [
            'key'      => $key,
            'label'    => $label,
            'since'    => $since,
            'assigned' => (string) $at($row['started_at']),
            'arrived'  => $at($arrived),
            'finished' => $finished ? $at($row['ends_at']) : null,
            'duration' => $duration,
        ];
    }

    /**
     * Puede generar formatos: supervisor, o el despachador responsable del incidente o del despacho.
     *
     * @param array<string, mixed> $ref
     * @param array<string, mixed> $base
     */
    private function canGenerateFormats(array $ref, array $base): bool
    {
        if (auth()->user()->can('incidents.supervise')) {
            return true;
        }

        $owner = $ref['dispatch'] !== null ? $ref['row']['assigned_to'] : $base['assigned_to'];

        return $owner !== null && (int) $owner === (int) auth()->id();
    }

    /**
     * Formatos disponibles para generar (GET incidentes/(ref)/formatos).
     */
    public function formatsList(string $id): ResponseInterface
    {
        $ref  = IncidentRef::parse($id);
        $base = $this->findIncident($ref['base']);

        if (! $this->canGenerateFormats($ref, $base)) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Sin permiso para generar formatos de este incidente.']);
        }

        $rows = model(\App\Models\CustomFormatModel::class)->orderBy('name', 'ASC')->findAll();

        return $this->response->setJSON(array_map(static fn (array $row): array => [
            'id'          => (int) $row['id'],
            'name'        => $row['name'],
            'description' => (string) ($row['description'] ?? ''),
        ], $rows));
    }

    /**
     * Genera el PDF de un formato con los datos del incidente o del despacho abierto (GET incidentes/(ref)/formatos/(formato)).
     */
    public function formatPdf(string $id, int $formatId): ResponseInterface
    {
        $ref  = IncidentRef::parse($id);
        $base = $this->findIncident($ref['base']);

        if (! $this->canGenerateFormats($ref, $base)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $format = model(\App\Models\CustomFormatModel::class)->find($formatId) ?? throw PageNotFoundException::forPageNotFound();

        $html = match ($format['code']) {
            'incident-sheet' => $this->incidentSheetHtml($ref, $base),
            default          => throw PageNotFoundException::forPageNotFound(),
        };

        $dompdf = new \Dompdf\Dompdf(['defaultFont' => 'DejaVu Sans', 'isRemoteEnabled' => false]);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();

        $file = preg_replace('/[^A-Za-z0-9_-]+/', '_', $format['name'] . '_' . $base['folio']) ?? 'formato';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $file . '.pdf"')
            ->setBody($dompdf->output());
    }

    /**
     * HTML de una hoja de prueba: una página con datos básicos y marca de agua con el nombre del usuario.
     *
     * @param array<string, mixed> $ref
     * @param array<string, mixed> $base
     */
    private function incidentSheetHtml(array $ref, array $base): string
    {
        $child    = $ref['row'];
        $user     = (string) (auth()->user()->username ?? '');
        $received = region_datetime((string) ($base['called_at'] ?: $base['created_at']), 'd/m/Y H:i');
        $typeName = $base['incident_type_id'] ? (model(\App\Models\IncidentTypeModel::class)->find((int) $base['incident_type_id'])['name'] ?? '') : '';

        $lines = [
            'Folio: ' . $base['folio'] . ($child !== null ? ' (despacho ' . $child['folio'] . ')' : ''),
            'Fecha y hora de recepción: ' . $received,
            'Tipo: ' . $typeName,
            'Prioridad: ' . ($base['priority'] ?? '—'),
            'Ubicación: ' . (($base['location'] ?? '') !== '' ? $base['location'] : '—'),
            'Reportante: ' . (trim(($base['reporter_first_name'] ?? '') . ' ' . ($base['reporter_paternal_surname'] ?? '')) ?: '—'),
        ];

        $body = '';

        foreach ($lines as $line) {
            $body .= '<p>' . esc($line) . '</p>';
        }

        return '<html><head><meta charset="utf-8"><style>
            @page { margin: 60px 50px; }
            body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #1d1e1e; }
            h1 { font-size: 20px; margin: 0 0 16px 0; }
            p { margin: 0 0 8px 0; }
            .watermark { position: fixed; top: 38%; left: 0; width: 100%; text-align: center; font-size: 54px; color: #e3e3e3; transform: rotate(-35deg); }
        </style></head><body>
            <div class="watermark">' . esc($user) . '</div>
            <h1>Formato de prueba</h1>' . $body . '
        </body></html>';
    }

    /**
     * Asignaciones de unidades de un hijo, con sus notas (la unidad sigue apareciendo aunque ya esté liberada).
     *
     * @return list<array<string, mixed>>
     */
    private function unitAssignmentsFor(?int $dispatch): array
    {
        if ($dispatch === null) {
            return [];
        }

        $rows = model(\App\Models\DispatchUnitAssignmentModel::class)->listForDispatch($dispatch);

        if ($rows === []) {
            return [];
        }

        $notes = model(\App\Models\DispatchUnitAssignmentNoteModel::class)->listForAssignments(array_column($rows, 'id'));

        $now = gmdate('Y-m-d H:i:s');

        return array_map(static function (array $row) use ($notes, $now): array {
            $status = self::unitStatusOf($row, $now);
            $own    = array_values(array_filter($notes, static fn (array $note): bool => (int) $note['assignment_id'] === (int) $row['id']));

            return [
                'id'        => (int) $row['id'],
                'unit'      => $row['code'] . ' · ' . $row['name'],
                'status'    => $status['label'],
                'statusKey' => $status['key'],
                'since'     => $status['since'],
                'assigned'  => $status['assigned'],
                'arrived'   => $status['arrived'],
                'finished'  => $status['finished'],
                'duration'  => $status['duration'],
                'released'  => $status['key'] === 'terminada',
                'notes'     => $own,
                'note'      => $own[0]['note'] ?? '',
            ];
        }, $rows);
    }

    /**
     * Cierra un hijo de despacho con su motivo de cierre (POST incidentes/(ref)/cerrar, campo reason_id).
     */
    public function closeDispatch(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        if ($ref['dispatch'] === null) {
            return $this->json(['ok' => false, 'error' => 'Solo un despacho por corporación se cierra.'], 422);
        }

        try {
            $duplicate = (string) $this->request->getPost('duplicate_of');
            service('incidentService')->closeDispatch(
                $ref['dispatch'],
                (int) $this->request->getPost('reason_id'),
                (int) auth()->id(),
                $duplicate === '' ? null : (int) $duplicate,
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'message' => 'Despacho cerrado.', 'status' => IncidentModel::STATUS_CLOSED, 'statusLabel' => IncidentModel::STATUSES[IncidentModel::STATUS_CLOSED]]);
    }

    /**
     * Liga este incidente con otro (POST incidentes/(ref)/ligados, campo target_id). Los vínculos son entre bases.
     */
    public function linkIncident(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            $created = service('incidentService')->linkIncidents($ref['base'], (int) $this->request->getPost('target_id'), (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'created' => $created, 'count' => $this->linkedCount($ref['base'])]);
    }

    /**
     * Desliga un incidente ligado (POST incidentes/(id)/ligados/(otro)/desligar).
     */
    public function unlinkIncident(string $id, int $otherId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->unlinkIncidents($ref['base'], $otherId, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->linkedCount($ref['base'])]);
    }

    /**
     * Incidentes ligados (GET incidentes/(ref)/ligados), para la tabla del modal.
     */
    public function linkedIncidents(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $otherIds = model(\App\Models\IncidentLinkModel::class)->linkedIds($ref['base']);

        if ($otherIds === []) {
            return $this->response->setJSON([]);
        }

        $rows = model(IncidentModel::class)->summariesByIds($otherIds);

        return $this->response->setJSON(array_map(static fn (array $row): array => [
            'id'       => (int) $row['id'],
            'folio'    => $row['folio'],
            'status'   => IncidentModel::STATUSES[$row['status']] ?? $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'location' => $row['location'] ?: '—',
        ], $rows));
    }

    /**
     * Divididos del incidente: todos sus hijos de despacho, para la tabla del modal (GET incidentes/(id)/divididos).
     */
    public function divided(string $id): ResponseInterface
    {
        // Desde un hijo ("d7"): se muestra su incidente padre.
        if (str_starts_with($id, 'd')) {
            $dispatch = model(\App\Models\IncidentDispatchModel::class)->find((int) substr($id, 1));
            $parent   = $dispatch ? model(IncidentModel::class)->find((int) $dispatch['base_incident_id']) : null;

            $parentStatus = $parent === null ? '' : IncidentModel::derivedStatus(
                $parent['status'],
                model(\App\Models\IncidentDispatchModel::class)->statusesByBase([(int) $parent['id']])[(int) $parent['id']] ?? [],
            );

            return $this->response->setJSON($parent === null ? [] : [[
                'id'          => (int) $parent['id'],
                'folio'       => $parent['folio'],
                'corporation' => '—',
                'origin'      => '—',
                'status'      => IncidentModel::STATUSES[$parentStatus] ?? $parentStatus,
                'date'        => region_datetime((string) $parent['created_at'], 'd/m/Y H:i'),
            ]]);
        }

        $rows = model(\App\Models\IncidentDispatchModel::class)->listForBase((int) $id);

        return $this->response->setJSON(array_map(static fn (array $row): array => [
            'id'          => 'd' . $row['id'],
            'folio'       => $row['folio'],
            'corporation' => $row['corp_code'] . ' · ' . $row['corp_name'],
            'origin'      => $row['origin'] === 'matrix' ? 'Matriz' : 'Manual',
            'status'      => IncidentModel::STATUSES[$row['status']] ?? $row['status'],
            'date'        => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
        ], $rows));
    }

    /**
     * Valores de un desaparecido para editarlo (GET incidentes/(id)/<sección>/(registro)).
     */
    public function showMissing(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $row    = service('incidentService')->visibleRecord(\App\Models\MissingPersonModel::class, $recordId, $ref['base'], $ref['dispatch']);
        $values = array_intersect_key($row, array_flip(self::MISSING_FIELDS));


        return $this->response->setJSON($values);
    }

    /**
     * Cambia un desaparecido (POST incidentes/(id)/<sección>/(registro)/editar).
     */
    public function updateMissing(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->updateMissingPerson($recordId, $ref['base'], array_combine(self::MISSING_FIELDS, array_map(
                fn (string $name): string => (string) $this->request->getPost($name),
                self::MISSING_FIELDS,
            )), (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->countScoped(\App\Models\MissingPersonModel::class, $ref['base'], $ref['dispatch'])]);
    }

    /**
     * Elimina un desaparecido (POST incidentes/(id)/<sección>/(registro)/eliminar).
     */
    public function deleteMissing(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->deleteMissingPerson($recordId, $ref['base'], (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->countScoped(\App\Models\MissingPersonModel::class, $ref['base'], $ref['dispatch'])]);
    }

    /**
     * Elimina un adjunto y su archivo (POST incidentes/(id)/adjuntos/(registro)/eliminar).
     */
    public function deleteAttachment(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->deleteAttachment($recordId, $ref['base'], (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->countScoped(\App\Models\IncidentAttachmentModel::class, $ref['base'], $ref['dispatch'])]);
    }

    /**
     * Sube un adjunto al incidente o al hijo (POST incidentes/(ref)/adjuntos).
     */
    public function addAttachment(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $file = $this->request->getFile('file');

        if ($file === null) {
            return $this->json(['ok' => false, 'error' => 'Selecciona un archivo.'], 422);
        }

        $clientName = $file->getClientName();

        try {
            $saved = service('incidentService')->addAttachment(
                $ref['base'],
                $file,
                (string) $this->request->getPost('description'),
                (int) auth()->id(),
                $ref['dispatch'],
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'         => true,
            'count'      => $this->countScoped(\App\Models\IncidentAttachmentModel::class, $ref['base'], $ref['dispatch']),
            'attachment' => [
                'id'          => $saved['id'],
                'name'        => $clientName,
                'description' => trim((string) $this->request->getPost('description')),
                'size'        => $this->humanSize((int) $file->getSize()),
                'date'        => region_datetime($saved['created_at'], 'd/m/Y H:i'),
            ],
        ]);
    }

    /**
     * Adjuntos visibles para el incidente o el hijo (GET incidentes/(ref)/adjuntos).
     */
    public function listAttachments(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $builder = model(\App\Models\IncidentAttachmentModel::class)->where('incident_id', $ref['base']);
        $rows    = $builder->groupStart()->where('dispatch_id', null)->orWhere('dispatch_id', $ref['dispatch'])->groupEnd()
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return $this->response->setJSON(array_map(fn (array $row): array => [
            'id'          => (int) $row['id'],
            'name'        => $row['original_name'],
            'description' => $row['description'],
            'size'        => $this->humanSize((int) $row['size_bytes']),
            'date'        => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
            'url'         => site_url("incidents/{$id}/adjuntos/{$row['id']}"),
            'image'       => str_starts_with((string) $row['mime_type'], 'image/'),
        ], $rows));
    }

    /**
     * Descarga un adjunto (GET incidentes/(ref)/adjuntos/(adjunto)). Solo si es visible para ese incidente o hijo.
     */
    public function downloadAttachment(string $id, int $attachmentId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $row = model(\App\Models\IncidentAttachmentModel::class)
            ->where('incident_id', $ref['base'])
            ->groupStart()->where('dispatch_id', null)->orWhere('dispatch_id', $ref['dispatch'])->groupEnd()
            ->find($attachmentId) ?? throw PageNotFoundException::forPageNotFound();

        $path = WRITEPATH . 'uploads/incidents/' . $ref['base'] . '/' . $row['stored_name'];

        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $name = str_replace(['"', "\r", "\n"], '', (string) $row['original_name']);

        return $this->response
            ->setHeader('Content-Type', (string) $row['mime_type'])
            ->setHeader('Content-Disposition', 'attachment; filename="' . $name . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($path));
    }

    /**
     * Registra un desaparecido del incidente o del hijo (POST incidentes/(ref)/desaparecidos).
     */
    public function addMissingPerson(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $input = array_combine(self::MISSING_FIELDS, array_map(
            fn (string $name): string => (string) $this->request->getPost($name),
            self::MISSING_FIELDS,
        ));

        try {
            $saved = service('incidentService')->addMissingPerson($ref['base'], $input, (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'     => true,
            'count'  => $this->countScoped(\App\Models\MissingPersonModel::class, $ref['base'], $ref['dispatch']),
            'person' => [
                'id'   => $saved['id'],
                'name' => $this->fullName($input),
                'sex'  => $input['sex'] !== '' ? $input['sex'] : '—',
                'age'  => $input['age'] !== '' ? (int) $input['age'] : '—',
                'date' => region_datetime($saved['created_at'], 'd/m/Y H:i'),
            ],
        ]);
    }

    /**
     * Desaparecidos visibles para el incidente o el hijo (GET incidentes/(ref)/desaparecidos).
     */
    public function missingPersons(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $rows = model(\App\Models\MissingPersonModel::class)->listVisible($ref['base'], $ref['dispatch']);

        return $this->response->setJSON(array_map(fn (array $row): array => [
            'id'          => (int) $row['id'],
            'name'        => $this->fullName($row),
            'sex'         => $row['sex'] ?? '—',
            'age'         => $row['age'] !== null ? (int) $row['age'] : '—',
            'last_seen'   => $row['last_seen'] ?? '—',
            'description' => $row['physical_description'] ?? '—',
            'date'        => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
        ], $rows));
    }

    /**
     * Agrega una nota al incidente o al hijo (POST incidentes/(ref)/notas).
     */
    public function addNote(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            $saved = service('incidentService')->addNote($ref['base'], (string) $this->request->getPost('note'), (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'   => true,
            'note' => [
                'date' => region_datetime($saved['created_at'], 'd/m/Y H:i'),
                'user' => auth()->user()->username,
                'text' => trim((string) $this->request->getPost('note')),
            ],
        ]);
    }

    /**
     * Tablero de Inicio: incidentes Capturando, y Pendientes (incidentes sin hijos y los hijos de despacho).
     */
    public function board(): ResponseInterface
    {
        $serviceId = $this->scopeServiceId();

        return $this->response->setJSON($serviceId === null && ! $this->seesAllIncidents()
            ? ['capturing' => [], 'pending' => []]
            : $this->boardPayload($serviceId));
    }

    /**
     * Incidentes base para la búsqueda. El estado del padre sigue a sus hijos: si alguno está Activo, el padre queda
     * Activo; si todos están Cerrados o Cancelados, el padre queda Cerrado; si no, conserva su estado.
     *
     * @param array<string, mixed> $filters
     *
     * @return list<array<string, mixed>>
     */
    private function searchBaseIncidents(array $filters, ?int $serviceId): array
    {
        $rows = model(IncidentModel::class)->search($filters, $serviceId);

        $childStatuses = model(\App\Models\IncidentDispatchModel::class)->statusesByBase(array_map(static fn (array $row): int => (int) $row['id'], $rows));

        foreach ($rows as $index => $row) {
            $rows[$index]['status'] = IncidentModel::derivedStatus($row['status'], $childStatuses[(int) $row['id']] ?? []);
        }

        // Operador: solo Pendiente y Activo según el estado que se muestra, y sus propias capturas.
        if (isset($filters['visibleStatuses'])) {
            $rows = array_values(array_filter($rows, static fn (array $row): bool => in_array($row['status'], $filters['visibleStatuses'], true)
                || $row['status'] === IncidentModel::STATUS_CAPTURING));
        }

        return $rows;
    }

    /**
     * Ve todos los incidentes (supervisor, superadmin y administrador de solo lectura).
     */
    private function seesAllIncidents(): bool
    {
        $user = auth()->user();

        return $user->can('incidents.supervise') || $user->inGroup('admin');
    }

    /**
     * Despachador sin supervisión: solo sus despachos (hijos) de su corporación en Pendiente o Activo.
     */
    private function isDespachadorRole(): bool
    {
        return ! $this->seesAllIncidents() && auth()->user()->inGroup('despachador');
    }

    /**
     * Operador: incidentes padre en Pendiente o Activo, y sus propias capturas.
     *
     * @param array<string, mixed> $base
     */
    private function operatorSeesBase(array $base): bool
    {
        $status = $this->derivedBaseStatus($base);

        return in_array($status, [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE, IncidentModel::STATUS_CLOSED], true)
            || ($base['status'] === IncidentModel::STATUS_CAPTURING && (int) $base['created_by'] === (int) auth()->id());
    }

    /**
     * Estado que se muestra del incidente base (según sus despachos).
     *
     * @param array<string, mixed> $base
     */
    private function derivedBaseStatus(array $base): string
    {
        $id = (int) $base['id'];

        return IncidentModel::derivedStatus($base['status'], model(\App\Models\IncidentDispatchModel::class)->statusesByBase([$id])[$id] ?? []);
    }

    /**
     * Si el usuario puede ver este incidente base o despacho (según su rol).
     *
     * @param array<string, mixed> $base
     * @param array<string, mixed>|null $dispatch
     */
    private function canViewRecord(array $base, ?array $dispatch): bool
    {
        if ($this->seesAllIncidents()) {
            return true;
        }

        if ($this->isDespachadorRole()) {
            $corporation = IncidentRef::userCorporationId();

            return $dispatch !== null
                && $corporation !== null
                && (int) $dispatch['corporation_id'] === $corporation
                && in_array($dispatch['status'], [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE, IncidentModel::STATUS_CLOSED], true);
        }

        if (! auth()->user()->inGroup('operador') || ! $this->operatorSeesBase($base)) {
            return false;
        }

        // Un despacho (hijo) también debe estar en Pendiente o Activo.
        return $dispatch === null || in_array($dispatch['status'], [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE, IncidentModel::STATUS_CLOSED], true);
    }

    /**
     * Registros de auditoría del incidente y de todo lo que cuelga de él (despachos, asignaciones y registros de Avisos).
     * Solo supervisor y superadmin (GET incidentes/(id)/auditoria).
     */
    public function auditRecords(string $id): ResponseInterface
    {
        if (! auth()->user()->inGroup('supervisor', 'superadmin')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Solo supervisor o superadmin pueden ver la auditoría.']);
        }

        $ref    = IncidentRef::parse($id);
        $baseId = $ref['base'];
        $this->findIncident($baseId);

        $db = \Config\Database::connect();

        $dispatchIds = array_map(static fn (array $row): int => (int) $row['id'],
            $db->table('incident_dispatches')->select('id')->where('base_incident_id', $baseId)->get()->getResultArray());

        $targets = [
            'incidents'           => [$baseId],
            'incident_dispatches' => $dispatchIds,
        ];

        // Registros de Avisos y del incidente que guardan incident_id
        foreach (['missing_persons', 'aggressors', 'extortions', 'detainees', 'vehicles', 'stolen_vehicles', 'injured',
                  'incident_attachments', 'incident_notes', 'incident_corporation_requests'] as $table) {
            $targets[$table] = array_map(static fn (array $row): int => (int) $row['id'],
                $db->table($table)->select('id')->where('incident_id', $baseId)->get()->getResultArray());
        }

        // Ligados: el incidente puede ser A o B.
        $targets['incident_links'] = array_map(static fn (array $row): int => (int) $row['id'],
            $db->table('incident_links')->select('id')->groupStart()->where('incident_a_id', $baseId)->orWhere('incident_b_id', $baseId)->groupEnd()->get()->getResultArray());

        if ($dispatchIds !== []) {
            $assignmentIds = array_map(static fn (array $row): int => (int) $row['id'],
                $db->table('dispatch_unit_assignments')->select('id')->whereIn('dispatch_id', $dispatchIds)->get()->getResultArray());
            $targets['dispatch_unit_assignments'] = $assignmentIds;
            $targets['dispatch_unit_assignment_notes'] = $assignmentIds === [] ? [] : array_map(static fn (array $row): int => (int) $row['id'],
                $db->table('dispatch_unit_assignment_notes')->select('id')->whereIn('assignment_id', $assignmentIds)->get()->getResultArray());
        }

        $builder = $db->table('audit_logs a')
            ->select('a.id, a.created_at, a.action, a.entity, a.entity_id, a.old_values, a.new_values, a.ip_address, u.username', false)
            ->join('users u', 'u.id = a.user_id', 'left')
            ->groupStart();

        $first = true;

        foreach ($targets as $entity => $ids) {
            if ($ids === []) {
                continue;
            }

            $method = $first ? 'orGroupStart' : 'orGroupStart';
            $builder->{$method}()->where('a.entity', $entity)->whereIn('a.entity_id', $ids)->groupEnd();
            $first = false;
        }

        $rows = $builder->groupEnd()->orderBy('a.created_at', 'DESC')->orderBy('a.id', 'DESC')->limit(1000)->get()->getResultArray();

        return $this->response->setJSON(array_map(static function (array $row): array {
            $pretty = static function (?string $json): string {
                if ($json === null || $json === '') {
                    return '';
                }

                $decoded = json_decode($json, true);

                return mb_substr(is_array($decoded) ? json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : $json, 0, 3000);
            };

            return [
                'id'     => (int) $row['id'],
                'date'   => region_datetime((string) $row['created_at'], 'd/m/Y H:i:s'),
                'user'   => $row['username'] ?? '—',
                'action' => ['create' => 'Crear', 'update' => 'Editar', 'delete' => 'Eliminar', 'restore' => 'Restaurar',
                    'view' => 'Consulta', 'login' => 'Ingreso', 'logout' => 'Salida', 'login_failed' => 'Ingreso fallido',
                    'export' => 'Exportar'][$row['action']] ?? $row['action'],
                'record' => $row['entity_id'],
                'before' => $pretty($row['old_values']),
                'after'  => $pretty($row['new_values']),
                'ip'     => $row['ip_address'] ?? '',
            ];
        }, $rows));
    }

    /**
     * Despachador sin supervisión: no ve incidentes en captura (tablero, búsqueda, pestañas).
     */
    private function hidesCapturing(): bool
    {
        $user = auth()->user();

        return $user->inGroup('despachador') && ! $user->can('incidents.supervise');
    }

    /**
     * Búsqueda de incidentes base para el modal de Inicio (GET incidentes/buscar).
     */
    public function search(): ResponseInterface
    {
        $serviceId = $this->scopeServiceId();

        if ($serviceId === null && ! $this->seesAllIncidents()) {
            return $this->response->setJSON(['rows' => [], 'truncated' => false]);
        }

        // Despachador sin supervisión: busca sus hijos (despachos) de su corporación. Los demás, incidentes base.
        $user         = auth()->user();
        $searchChildren = ! $user->can('incidents.supervise') && $user->inGroup('despachador');

        $filters = [
            'folio'   => trim((string) $this->request->getGet('folio')),
            'status'  => trim((string) $this->request->getGet('status')),
            'type_id' => (int) $this->request->getGet('type_id'),
            'from'    => trim((string) $this->request->getGet('from')),
            'to'      => trim((string) $this->request->getGet('to')),
            'text'    => trim((string) $this->request->getGet('q')),
            'phone'   => trim((string) $this->request->getGet('phone')),
            'plate'   => trim((string) $this->request->getGet('plate')),
            'detainee' => trim((string) $this->request->getGet('detainee')),
        ];

        if (! $searchChildren && ! $this->seesAllIncidents() && auth()->user()->inGroup('operador')) {
            $filters['visibleStatuses'] = [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE, IncidentModel::STATUS_CLOSED];
            $filters['capturingBy']     = (int) auth()->id();
        }

        if ($searchChildren) {
            $corporation = IncidentRef::userCorporationId();
            $rows        = $corporation === null ? [] : model(\App\Models\IncidentDispatchModel::class)->searchForCorporation($filters, $serviceId, $corporation);
        } else {
            $rows = $this->searchBaseIncidents($filters, $serviceId);
        }



        $truncated = count($rows) > 100;

        $results = array_map(static fn (array $row): array => [
            'id'       => $searchChildren ? 'd' . $row['id'] : (int) $row['id'],
            'folio'    => $row['folio'],
            'status'   => IncidentModel::STATUSES[$row['status']] ?? $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y'),
            'time'     => region_datetime((string) ($row['called_at'] ?: $row['created_at']), 'H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'location' => $row['location'] ?: ($row['municipality'] ?: '—'),
            'reporter' => trim(($row['reporter_first_name'] ?? '') . ' ' . ($row['reporter_paternal_surname'] ?? '')) ?: '—',
            'priority' => $row['priority'] !== null ? (int) $row['priority'] : null,
        ], array_slice($rows, 0, 100));

        return $this->response->setJSON(['rows' => $results, 'truncated' => $truncated]);
    }

    /**
     * @return array{capturing: list<array<string, mixed>>, pending: list<array<string, mixed>>}
     */
    private function boardPayload(?int $serviceId): array
    {
        $rows = model(IncidentModel::class)->board(200, $serviceId);

        if ($this->hidesCapturing()) {
            $rows['capturing'] = [];
        }

        if (! $this->seesAllIncidents() && auth()->user()->inGroup('operador')) {
            $rows['capturing'] = array_values(array_filter($rows['capturing'], static fn (array $row): bool => (int) $row['created_by'] === (int) auth()->id()));

            // Operador: los Pendiente con hijos también cuentan como Pendiente mientras su estado sea Pendiente.
            $withChildren = $serviceId === null ? [] : model(IncidentModel::class)->pendingWithChildren($serviceId);
            $childStatuses = model(\App\Models\IncidentDispatchModel::class)->statusesByBase(array_map(static fn (array $row): int => (int) $row['id'], $withChildren));
            $rows['pending'] = [...$rows['pending'], ...array_values(array_filter($withChildren, static fn (array $row): bool => IncidentModel::derivedStatus($row['status'], $childStatuses[(int) $row['id']] ?? []) === IncidentModel::STATUS_PENDING))];
        }

        $format = fn (array $row): array => [
            'id'       => (int) $row['id'],
            'folio'    => $row['folio'],
            'status'   => $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y'),
            'time'     => region_datetime((string) ($row['called_at'] ?: $row['created_at']), 'H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'priority' => $row['priority'] !== null ? (int) $row['priority'] : null,
            'since'    => $this->sinceEpoch($row['pending_at'] ?? null),
        ];

        return [
            'now'       => time(),
            'active'    => $this->activeRows($serviceId),
            'capturing' => array_map(fn (array $row): array => array_merge($format($row), ['since' => $this->sinceEpoch((string) $row['created_at'])]), $rows['capturing']),
            'pending'   => [...array_map($format, $rows['pending']), ...$this->pendingChildren($serviceId)],
        ];
    }

    /**
     * Momento (UTC, en la base) convertido a segundos Unix; null si no hay momento.
     */
    private function sinceEpoch(?string $utc): ?int
    {
        return $utc ? strtotime($utc . ' UTC') : null;
    }

    /**
     * Hijos de despacho Pendientes. El despachador ve solo los de su corporación.
     *
     * @return list<array<string, mixed>>
     */
    /**
     * Incidentes Activos para el tablero: despachos Activos (despachador y supervisión) o incidentes padre Activos (operador).
     *
     * @return list<array<string, mixed>>
     */
    private function activeRows(?int $serviceId): array
    {
        $format = fn (array $row, string $id): array => [
            'id'       => $id,
            'folio'    => $row['folio'],
            'status'   => $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y'),
            'time'     => region_datetime((string) ($row['called_at'] ?: $row['created_at']), 'H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'priority' => $row['priority'] !== null ? (int) $row['priority'] : null,
            'since'    => $this->sinceEpoch($row['taken_at'] ?? null),
        ];

        if ($this->isDespachadorRole()) {
            $corporation = IncidentRef::userCorporationId();
            $rows        = $corporation === null ? [] : model(\App\Models\IncidentDispatchModel::class)->activeForService($serviceId, $corporation);

            return array_map(fn (array $row): array => $format($row, 'd' . $row['id']), $rows);
        }

        if (! $this->seesAllIncidents() && auth()->user()->inGroup('operador')) {
            if ($serviceId === null) {
                return [];
            }

            $candidates   = model(IncidentModel::class)->activeCandidates($serviceId);
            $childStatuses = model(\App\Models\IncidentDispatchModel::class)->statusesByBase(array_map(static fn (array $row): int => (int) $row['id'], $candidates));
            $rows = [];

            foreach ($candidates as $row) {
                $row['status'] = IncidentModel::derivedStatus($row['status'], $childStatuses[(int) $row['id']] ?? []);

                if ($row['status'] === IncidentModel::STATUS_ACTIVE) {
                    $rows[] = $format($row, (string) (int) $row['id']);
                }
            }

            return $rows;
        }

        $rows = model(\App\Models\IncidentDispatchModel::class)->activeForService($serviceId, null);

        return array_map(fn (array $row): array => $format($row, 'd' . $row['id']), $rows);
    }

    private function pendingChildren(?int $serviceId): array
    {
        // El operador no ve despachos (hijos); el despachador y la supervisión sí.
        if (! $this->seesAllIncidents() && ! $this->isDespachadorRole()) {
            return [];
        }

        $corporation = IncidentRef::userCorporationId();
        $supervisor  = auth()->user()?->can('incidents.supervise') ?? false;

        // El despachador ve solo los hijos de su corporación; el supervisor, todos.
        $rows = model(\App\Models\IncidentDispatchModel::class)->pendingForService(
            $serviceId,
            $corporation !== null && ! $supervisor ? $corporation : null,
        );

        return array_map(fn (array $row): array => [
            'id'       => 'd' . $row['id'],
            'folio'    => $row['folio'],
            'status'   => $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y'),
            'time'     => region_datetime((string) ($row['called_at'] ?: $row['created_at']), 'H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'priority' => $row['priority'] !== null ? (int) $row['priority'] : null,
            'since'    => $this->sinceEpoch($row['pending_at'] ?? null),
        ], $rows);
    }

    /**
     * Incidentes Capturando (y los hijos activos asignados al usuario), para abrir sus pestañas al cargar Inicio.
     */
    public function capturing(): ResponseInterface
    {
        $serviceId = $this->scopeServiceId();

        if ($serviceId === null && ! $this->seesAllIncidents()) {
            return $this->response->setJSON([]);
        }

        // Al cargar la página se reabren solo las capturas propias; supervisor y superadmin ven todas las del servicio.
        $createdBy = auth()->user()->can('incidents.supervise') ? null : (int) auth()->id();
        $rows      = $this->hidesCapturing() ? [] : model(IncidentModel::class)->capturingForService($serviceId, $createdBy);

        foreach (model(\App\Models\IncidentDispatchModel::class)->assignedActiveTo($serviceId, (int) auth()->id()) as $row) {
            $rows[] = ['id' => 'd' . $row['id'], 'folio' => $row['folio'], 'status' => $row['status']];
        }

        return $this->response->setJSON($rows);
    }

    public function show(int $id): string
    {
        $incident = $this->findIncident($id);

        return view('incidents/show', [
            'missingCount' => $this->countScoped(\App\Models\MissingPersonModel::class, $id, null),
            'corporation'  => $incident['corporation_id'] ? model(\App\Models\CorporationModel::class)->find((int) $incident['corporation_id']) : null,
            'service'      => $incident['emergency_service_id'] ? model(\App\Models\EmergencyServiceModel::class)->find((int) $incident['emergency_service_id']) : null,
            'incident'     => $incident,
            'mode'         => $incident['reception_mode_id'] ? model(ReceptionModeModel::class)->find((int) $incident['reception_mode_id']) : null,
            'type'         => $incident['incident_type_id'] ? model(IncidentTypeModel::class)->find((int) $incident['incident_type_id']) : null,
            'subtype'      => $incident['incident_subtype_id'] ? model(IncidentSubtypeModel::class)->find((int) $incident['incident_subtype_id']) : null,
            'statuses'     => IncidentModel::STATUSES,
        ]);
    }

    /**
     * Búsqueda en servidor para el selector de tipo (GET incidentes/opciones/tipos?q=).
     */
    /**
     * Corporaciones de la matriz de un tipo, para mostrarlas al elegir el tipo (GET incidentes/opciones/matriz?type_id=).
     */
    public function optionsMatrix(): ResponseInterface
    {
        $typeId = (int) $this->request->getGet('type_id');

        return $this->response->setJSON($typeId > 0 ? $this->matrixNames($typeId) : []);
    }

    public function optionsTypes(): ResponseInterface
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = model(IncidentTypeModel::class)->select('id, code, name')->orderBy('code', 'ASC');

        if ($q !== '') {
            $builder->groupStart()->like('code', $q)->orLike('name', $q)->groupEnd();
        }

        return $this->response->setJSON($this->toOptions($builder->findAll(20)));
    }

    /**
     * Subtipos del tipo elegido (GET incidentes/opciones/subtipos?type_id=&q=).
     */
    public function optionsSubtypes(): ResponseInterface
    {
        $typeId = (int) $this->request->getGet('type_id');
        $q      = trim((string) $this->request->getGet('q'));

        if ($typeId <= 0) {
            return $this->response->setJSON([]);
        }

        $builder = model(IncidentSubtypeModel::class)
            ->select('id, code, name')
            ->where('incident_type_id', $typeId)
            ->orderBy('code', 'ASC');

        if ($q !== '') {
            $builder->groupStart()->like('code', $q)->orLike('name', $q)->groupEnd();
        }

        return $this->response->setJSON($this->toOptions($builder->findAll(20)));
    }

    /**
     * Un hijo de despacho muestra los datos compartidos del base y sus propios datos de corporación y avisos.
     *
     * @param array<string, mixed>      $base
     * @param array<string, mixed>|null $row
     *
     * @return array<string, mixed>
     */
    private function withDispatch(array $base, ?array $row): array
    {
        if ($row === null) {
            return $base;
        }

        return array_merge($base, [
            'id'                 => 'd' . $row['id'],
            'folio'              => $row['folio'],
            'status'             => $row['status'],
            'assigned_to'        => $row['assigned_to'],
            'assigned_at'        => $row['assigned_at'],
            'corporation_id'     => $row['corporation_id'],
            'service_id'         => $row['service_id'],
            'zone_id'            => $row['zone_id'],
            'subzone_id'         => $row['subzone_id'],
            'zc_id'              => $row['zc_id'],
            'patrol_flag'        => $row['patrol_flag'],
            'corporation_notice' => $row['corporation_notice'],
            'notice_flag'        => $row['notice_flag'],
            'dl_flag'            => $row['dl_flag'],
            'cameras_flag'       => $row['cameras_flag'],
            'pel_flag'       => $row['pel_flag'],
            'avper_flag'       => $row['avper_flag'],
            'avtel_flag'       => $row['avtel_flag'],
        ]);
    }

    /**
     * Cuenta los registros visibles para el base o el hijo (base: solo los suyos; hijo: los del base y los propios).
     *
     * @param array<string, mixed> $where
     */
    private function countScoped(string $modelClass, int $base, ?int $dispatch, array $where = []): int
    {
        return model($modelClass)->countVisible($base, $dispatch, $where);
    }

    /**
     * Servicio, zona, subzona y ZC de la corporación (solo lectura en el incidente: los define el catálogo de corporaciones).
     *
     * @return array<string, array{label: string, name: string}>
     */
    private function corporationCatalog(mixed $corporationId): array
    {
        $fields = [
            'service_id' => ['incident_services', 'Servicio'],
            'zone_id'    => ['zones', 'Zona'],
            'subzone_id' => ['subzones', 'Subzona'],
            'zc_id'      => ['zc_codes', 'ZC'],
        ];

        $corporation = $corporationId ? model(\App\Models\CorporationModel::class)->find((int) $corporationId) : null;
        $result      = [];

        foreach ($fields as $field => [$table, $label]) {
            $id   = $corporation[$field] ?? null;
            $name = $id !== null ? (\App\Models\CatalogModel::forTable($table)->find((int) $id)['name'] ?? '') : '';

            $result[$field] = ['label' => $label, 'name' => $name];
        }

        return $result;
    }

    /**
     * Código y nombre de una corporación, para mostrarla en el despacho.
     */
    private function corporationLabel(mixed $corporationId): string
    {
        if ($corporationId === null || (int) $corporationId <= 0) {
            return '';
        }

        $row = model(\App\Models\CorporationModel::class)->find((int) $corporationId);

        return $row === null ? '' : $row['code'] . ' · ' . $row['name'];
    }

    /**
     * Corporaciones de la matriz de atención del tipo de incidente (solo informativas).
     *
     * @return list<string>
     */
    private function matrixNames(int $typeId): array
    {
        if ($typeId <= 0) {
            return [];
        }

        $rows = model(\App\Models\AttentionMatrixModel::class)->namesForType($typeId);

        return array_map(static fn (array $row): string => $row['code'] . ' · ' . $row['name'], $rows);
    }

    /**
     * Corporaciones adicionales del incidente, con su estado (borrador o despachada).
     *
     * @return list<array<string, mixed>>
     */
    private function requestRows(int $baseId): array
    {
        return model(\App\Models\IncidentCorporationRequestModel::class)->listForIncident($baseId);
    }

    private function linkedCount(int $id): int
    {
        return model(\App\Models\IncidentLinkModel::class)->countFor($id);
    }

    private function humanSize(int $bytes): string
    {
        return $bytes >= 1024 * 1024
            ? number_format($bytes / (1024 * 1024), 1) . ' MB'
            : number_format(max(1, $bytes / 1024), 0) . ' KB';
    }

    /**
     * @param array<string, mixed> $person
     */
    private function fullName(array $person): string
    {
        return trim(implode(' ', array_filter([
            $person['first_name'] ?? '',
            $person['second_name'] ?? '',
            $person['paternal_surname'] ?? '',
            $person['maternal_surname'] ?? '',
        ]))) ?: '—';
    }

    /**
     * Respuesta JSON con el token CSRF nuevo: el token cambia en cada POST,
     * y así todas las pestañas abiertas pueden seguir enviando formularios.
     *
     * @param array<string, mixed> $data
     */
    private function json(array $data, int $status = 200): ResponseInterface
    {
        $data['csrf'] = ['name' => csrf_token(), 'hash' => csrf_hash()];

        return $this->response->setStatusCode($status)->setJSON($data);
    }

    /**
     * Convierte la fecha y hora real del formulario (datetime-local) a datetime de base de datos.
     * Vacío = sin fecha real.
     */
    private function parseActualAt(string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        return str_replace('T', ' ', $value) . (strlen($value) === 16 ? ':00' : '');
    }

    /**
     * Duración en formato HH:MM:SS (las horas pueden pasar de 24).
     */
    private function formatDuration(int $seconds): string
    {
        return sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
    }

    /**
     * @return array<string, mixed>
     */
    private function findIncident(int $id): array
    {
        $incident = model(IncidentModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        // Quien tiene servicio de emergencia solo accede a los incidentes de su servicio.
        $ownService = EmergencyScope::ownServiceId();

        if ($ownService !== null && (int) $incident['emergency_service_id'] !== $ownService) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $incident;
    }

    /**
     * Servicio cuyos incidentes se consultan: el del usuario, o el elegido con ?service= si no tiene servicio.
     */
    private function scopeServiceId(): ?int
    {
        $ownService = EmergencyScope::ownServiceId();

        if ($ownService !== null) {
            return $ownService;
        }

        // Sin servicio propio, solo quien ve todo puede elegir uno (?service=).
        $user = auth()->user();

        if (! $user->can('incidents.supervise') && ! $user->inGroup('admin')) {
            return null;
        }

        $requested = (int) $this->request->getGet('service');

        return $requested > 0 ? $requested : null;
    }

    /**
     * @param list<array<string, mixed>> $rows
     *
     * @return list<array{value: string, text: string}>
     */
    private function toOptions(array $rows): array
    {
        return array_map(
            static fn (array $row): array => ['value' => (string) $row['id'], 'text' => $row['code'] . ' · ' . $row['name']],
            $rows,
        );
    }
    /**
     * Valores de un agresor para editarlo (GET incidentes/(id)/<sección>/(registro)).
     */
    public function showAggressor(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $row    = service('incidentService')->visibleRecord(\App\Models\AggressorModel::class, $recordId, $ref['base'], $ref['dispatch']);
        $values = array_intersect_key($row, array_flip(self::AGGRESSOR_FIELDS));


        return $this->response->setJSON($values);
    }

    /**
     * Cambia un agresor (POST incidentes/(id)/<sección>/(registro)/editar).
     */
    public function updateAggressor(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->updateAggressor($recordId, $ref['base'], array_combine(self::AGGRESSOR_FIELDS, array_map(
                fn (string $name): string => (string) $this->request->getPost($name),
                self::AGGRESSOR_FIELDS,
            )), (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->countScoped(\App\Models\AggressorModel::class, $ref['base'], $ref['dispatch'])]);
    }

    /**
     * Elimina un agresor (POST incidentes/(id)/<sección>/(registro)/eliminar).
     */
    public function deleteAggressor(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->deleteAggressor($recordId, $ref['base'], (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->countScoped(\App\Models\AggressorModel::class, $ref['base'], $ref['dispatch'])]);
    }

    /**
     * Registra un agresor del incidente o del hijo (POST incidentes/(ref)/agresores).
     */
    public function addAggressor(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $input = array_combine(self::AGGRESSOR_FIELDS, array_map(
            fn (string $name): string => (string) $this->request->getPost($name),
            self::AGGRESSOR_FIELDS,
        ));

        try {
            $saved = service('incidentService')->addAggressor($ref['base'], $input, (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'     => true,
            'count'  => $this->countScoped(\App\Models\AggressorModel::class, $ref['base'], $ref['dispatch']),
            'person' => [
                'id'   => $saved['id'],
                'name' => $this->fullName($input),
                'sex'  => $input['sex'] !== '' ? $input['sex'] : '—',
                'age'  => $input['age'] !== '' ? (int) $input['age'] : '—',
                'date' => region_datetime($saved['created_at'], 'd/m/Y H:i'),
            ],
        ]);
    }

    /**
     * Agresores visibles para el incidente o el hijo (GET incidentes/(ref)/agresores).
     */
    public function aggressors(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $rows = model(\App\Models\AggressorModel::class)->listVisible($ref['base'], $ref['dispatch']);

        return $this->response->setJSON(array_map(fn (array $row): array => [
            'id'          => (int) $row['id'],
            'name'        => $this->fullName($row),
            'sex'         => $row['sex'] ?? '—',
            'age'         => $row['age'] !== null ? (int) $row['age'] : '—',
            'date'        => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
        ], $rows));
    }

}
