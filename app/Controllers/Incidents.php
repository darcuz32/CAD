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

        // Despachador asignado: el incidente está Activo y es suyo; puede modificar Corporación y Avisos.
        $dispatchEditable = $status === IncidentModel::STATUS_ACTIVE
            && (int) $incident['assigned_to'] === $userId
            && auth()->user()->can('incidents.dispatch');

        // Editable solo para quien creó el incidente, mientras esté en Capturando. Si no, es de solo lectura.
        $editable = $status === IncidentModel::STATUS_CAPTURING && (int) $incident['created_by'] === $userId;

        // Supervisor: puede editar el incidente base en cualquier estado (no cancelado), salvo el tipo.
        $supervisorEdit = $dispatch === null && ! $editable && $status !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.supervise');

        // El supervisor también puede editar cualquier despacho (Corporación, Avisos y unidades).
        if (auth()->user()->can('incidents.supervise') && $dispatch !== null) {
            $dispatchEditable = $status !== IncidentModel::STATUS_CANCELLED;
        }

        $notCancelled = $status !== IncidentModel::STATUS_CANCELLED;
        $canEdit      = $notCancelled && auth()->user()->can('incidents.edit');
        $canRequest   = $dispatch === null && $canEdit && ($status === IncidentModel::STATUS_CAPTURING
            || ($status === IncidentModel::STATUS_PENDING && auth()->user()->can('incidents.assign_corporation')));

        $notes = model(\App\Models\IncidentNoteModel::class)->listVisible($baseId, $dispatch);

        $requests = $this->requestRows($baseId);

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
            'canCancel'        => $editable && auth()->user()->can('incidents.cancel'),
            'dispatchEditable' => $dispatchEditable,
            'corporations'     => $requestable,
            'matrix'           => $this->matrixNames((int) $base['incident_type_id']),
            'requests'         => $requests,
            'canRequest'       => $canRequest,
            'missingCount'     => $this->countScoped(\App\Models\MissingPersonModel::class, $baseId, $dispatch),
            'canMissing'       => $canEdit,
            'attachmentCount'  => $this->countScoped(\App\Models\IncidentAttachmentModel::class, $baseId, $dispatch),
            'canAttach'        => $canEdit,
            'extortionCount'   => $this->countScoped(\App\Models\ExtortionModel::class, $baseId, $dispatch),
            'canExtortion'     => $canEdit,
            'linkedCount'      => $this->linkedCount($baseId),
            // En un hijo, Divididos muestra su incidente padre (una sola fila).
            'dividedCount'     => $dispatch === null ? model(\App\Models\IncidentDispatchModel::class)->countForBase($baseId) : 1,
            'injuredCount'     => $this->countScoped(\App\Models\InjuredModel::class, $baseId, $dispatch),
            'deceasedCount'    => $this->countScoped(\App\Models\InjuredModel::class, $baseId, $dispatch, ['death_flag' => 1]),
            'canInjured'       => $canEdit,
            'detainedCount'    => $this->countScoped(\App\Models\DetainedModel::class, $baseId, $dispatch),
            'canDetained'      => $canEdit,
            'vehicleCount'     => $this->countScoped(\App\Models\VehicleModel::class, $baseId, $dispatch),
            'canVehicle'       => $canEdit,
            'corpLists'        => [
                'service_id' => \App\Models\CatalogModel::forTable('incident_services')->listOrdered(),
                'zone_id'    => \App\Models\CatalogModel::forTable('zones')->listOrdered(),
                'subzone_id' => \App\Models\CatalogModel::forTable('subzones')->listOrdered(),
                'zc_id'      => \App\Models\CatalogModel::forTable('zc_codes')->listOrdered(),
            ],
            'cancelReasonName' => $incident['cancel_reason_id'] ? (\App\Models\CatalogModel::forTable('cancel_reasons')->find((int) $incident['cancel_reason_id'])['name'] ?? null) : '',
            'closeReasonName'  => $incident['close_reason_id'] ? (\App\Models\CatalogModel::forTable('close_reasons')->find((int) $incident['close_reason_id'])['name'] ?? null) : '',
            'canNote'          => $canEdit,
            'notes'            => $notes,
            'incident'         => $incident,
            'type'             => $base['incident_type_id'] ? model(IncidentTypeModel::class)->find((int) $base['incident_type_id']) : null,
            'subtype'          => $base['incident_subtype_id'] ? model(IncidentSubtypeModel::class)->find((int) $base['incident_subtype_id']) : null,
            'statuses'         => IncidentModel::STATUSES,
            // Cancelar o cerrar un despacho: solo para el hijo, con su motivo del catálogo.
            'isDispatchChild'  => $dispatch !== null,
            'dispatchCancelable' => $dispatch !== null && in_array($status, [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE], true)
                && auth()->user()->can('incidents.cancel'),
            'dispatchClosable' => $dispatchEditable,
            'cancelReasons'    => \App\Models\CatalogModel::forTable('cancel_reasons')->listOrdered(),
            'closeReasons'     => \App\Models\CatalogModel::forTable('close_reasons')->listOrdered(),
            // Unidades asignadas (solo en los hijos de despacho).
            'unitAssignments'  => $this->unitAssignmentsFor($dispatch),
            // Un hijo de despacho solo recibe unidades de su corporación.
            'units'            => $this->unitOptionsFor($dispatch),
            'defaultStart'     => region_datetime(gmdate('Y-m-d H:i:s'), 'Y-m-d\TH:i'),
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
            'service_id'          => (string) $this->request->getPost('service_id') === '' ? null : (int) $this->request->getPost('service_id'),
            'zone_id'             => (string) $this->request->getPost('zone_id') === '' ? null : (int) $this->request->getPost('zone_id'),
            'subzone_id'          => (string) $this->request->getPost('subzone_id') === '' ? null : (int) $this->request->getPost('subzone_id'),
            'zc_id'               => (string) $this->request->getPost('zc_id') === '' ? null : (int) $this->request->getPost('zc_id'),
            'patrol_flag'         => $this->request->getPost('patrol_flag') !== null,
            'corporation_notice'  => (string) $this->request->getPost('corporation_notice'),
            'notice_flag'         => $this->request->getPost('notice_flag') !== null,
            'dl_flag'             => $this->request->getPost('dl_flag') !== null,
            'cameras_flag'        => $this->request->getPost('cameras_flag') !== null,
            'corporation_id'      => (string) $this->request->getPost('corporation_id') === '' ? null : (int) $this->request->getPost('corporation_id'),
            'reporter'            => array_combine(self::REPORTER_FIELDS, array_map(
                fn (string $name): string => trim((string) $this->request->getPost($name)),
                self::REPORTER_FIELDS,
            )),
        ];

        // Quien no captura el incidente (y tiene el permiso supervisor) lo edita con el camino de supervisión.
        $userId           = (int) auth()->id();
        $current          = model(IncidentModel::class)->find($id);
        $creatorCapturing = $current !== null && $current['status'] === IncidentModel::STATUS_CAPTURING && (int) $current['created_by'] === $userId;
        $supervising     = ! $creatorCapturing && auth()->user()->can('incidents.supervise');

        try {
            if ($supervising) {
                service('incidentService')->superviseSave($id, $input, $userId);
            } else {
                service('incidentService')->save($id, $input, $userId);
            }
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        if ($supervising) {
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
                service('incidentService')->cancelDispatch($ref['dispatch'], (int) $this->request->getPost('reason_id'), (int) auth()->id());
            } catch (InvalidArgumentException | RuntimeException $e) {
                return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
            }

            return $this->json(['ok' => true, 'message' => 'Despacho cancelado.', 'status' => IncidentModel::STATUS_CANCELLED, 'statusLabel' => IncidentModel::STATUSES[IncidentModel::STATUS_CANCELLED]]);
        }

        try {
            service('incidentService')->cancel($ref['base'], (string) $this->request->getPost('reason'), (int) auth()->id());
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
            'service_id'         => (string) $this->request->getPost('service_id'),
            'zone_id'            => (string) $this->request->getPost('zone_id'),
            'subzone_id'         => (string) $this->request->getPost('subzone_id'),
            'zc_id'              => (string) $this->request->getPost('zc_id'),
            'corporation_notice' => (string) $this->request->getPost('corporation_notice'),
            'patrol_flag'        => $this->request->getPost('patrol_flag') !== null,
            'notice_flag'        => $this->request->getPost('notice_flag') !== null,
            'dl_flag'            => $this->request->getPost('dl_flag') !== null,
            'cameras_flag'       => $this->request->getPost('cameras_flag') !== null,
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
     * Asigna una unidad a un hijo de despacho (POST incidentes/(ref)/unidades): unit_id, starts_at, ends_at (opcional).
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
                (string) $this->request->getPost('starts_at'),
                (string) $this->request->getPost('ends_at'),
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

        return $this->json(['ok' => true, 'message' => 'Nota agregada a la asignación.']);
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
            $released = $row['ends_at'] !== null && $row['ends_at'] <= $now;

            return [
                'id'       => (int) $row['id'],
                'unit'     => $row['code'] . ' · ' . $row['name'],
                'start'    => region_datetime((string) $row['started_at'], 'd/m/Y H:i'),
                'end'      => $row['ends_at'] !== null ? region_datetime((string) $row['ends_at'], 'd/m/Y H:i') : null,
                'released' => $released,
                'notes'    => array_values(array_filter($notes, static fn (array $note): bool => (int) $note['assignment_id'] === (int) $row['id'])),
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
            service('incidentService')->closeDispatch($ref['dispatch'], (int) $this->request->getPost('reason_id'), (int) auth()->id());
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

            return $this->response->setJSON($parent === null ? [] : [[
                'id'          => (int) $parent['id'],
                'folio'       => $parent['folio'],
                'corporation' => '—',
                'origin'      => '—',
                'status'      => IncidentModel::STATUSES[$parent['status']] ?? $parent['status'],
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

        return $this->response->setJSON($serviceId === null
            ? ['capturing' => [], 'pending' => []]
            : $this->boardPayload($serviceId));
    }

    /**
     * Búsqueda de incidentes base para el modal de Inicio (GET incidentes/buscar).
     */
    public function search(): ResponseInterface
    {
        $serviceId = $this->scopeServiceId();

        if ($serviceId === null) {
            return $this->response->setJSON(['rows' => [], 'truncated' => false]);
        }

        // Una fila de más (101) para saber si hay más resultados de los que se muestran.
        $rows = model(IncidentModel::class)->search([
            'folio'   => trim((string) $this->request->getGet('folio')),
            'status'  => trim((string) $this->request->getGet('status')),
            'type_id' => (int) $this->request->getGet('type_id'),
            'from'    => trim((string) $this->request->getGet('from')),
            'to'      => trim((string) $this->request->getGet('to')),
            'text'    => trim((string) $this->request->getGet('q')),
        ], $serviceId);

        $truncated = count($rows) > 100;

        $results = array_map(static fn (array $row): array => [
            'id'       => (int) $row['id'],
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
    private function boardPayload(int $serviceId): array
    {
        $rows = model(IncidentModel::class)->board(200, $serviceId);

        $format = static fn (array $row): array => [
            'id'       => (int) $row['id'],
            'folio'    => $row['folio'],
            'status'   => $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y'),
            'time'     => region_datetime((string) ($row['called_at'] ?: $row['created_at']), 'H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'priority' => $row['priority'] !== null ? (int) $row['priority'] : null,
        ];

        return [
            'capturing' => array_map($format, $rows['capturing']),
            'pending'   => [...array_map($format, $rows['pending']), ...$this->pendingChildren($serviceId)],
        ];
    }

    /**
     * Hijos de despacho Pendientes. El despachador ve solo los de su corporación.
     *
     * @return list<array<string, mixed>>
     */
    private function pendingChildren(int $serviceId): array
    {
        $corporation = IncidentRef::userCorporationId();
        $supervisor  = auth()->user()?->can('incidents.supervise') ?? false;

        // El despachador ve solo los hijos de su corporación; el supervisor, todos.
        $rows = model(\App\Models\IncidentDispatchModel::class)->pendingForService(
            $serviceId,
            $corporation !== null && ! $supervisor ? $corporation : null,
        );

        return array_map(static fn (array $row): array => [
            'id'       => 'd' . $row['id'],
            'folio'    => $row['folio'],
            'status'   => $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y'),
            'time'     => region_datetime((string) ($row['called_at'] ?: $row['created_at']), 'H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'priority' => $row['priority'] !== null ? (int) $row['priority'] : null,
        ], $rows);
    }

    /**
     * Incidentes Capturando (y los hijos activos asignados al usuario), para abrir sus pestañas al cargar Inicio.
     */
    public function capturing(): ResponseInterface
    {
        $serviceId = $this->scopeServiceId();

        if ($serviceId === null) {
            return $this->response->setJSON([]);
        }

        $rows = model(IncidentModel::class)->capturingForService($serviceId);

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
}
