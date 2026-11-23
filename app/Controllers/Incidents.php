<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Models\IncidentModel;
use App\Models\IncidentSubtypeModel;
use App\Models\IncidentTypeModel;
use App\Models\ReceptionModeModel;
use App\Services\IncidentService;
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
     * Formulario de un incidente, como fragmento HTML para su pestaña (GET incidentes/(id)/pestana).
     */
    public function tab(int $id): string
    {
        $incident = $this->findIncident($id);

        // Editable solo para quien creó el incidente, mientras esté en Capturando. Si no, es de solo lectura.
        $editable = $incident['status'] === IncidentModel::STATUS_CAPTURING
            && (int) $incident['created_by'] === (int) auth()->id();

        return view('incidents/_tab', [
            'service'   => $incident['emergency_service_id'] ? model(\App\Models\EmergencyServiceModel::class)->find((int) $incident['emergency_service_id']) : null,
            'modes'     => model(ReceptionModeModel::class)->orderBy('code', 'ASC')->findAll(),
            'editable'  => $editable,
            'canCancel' => $editable && auth()->user()->can('incidents.cancel'),
            'corporations' => model(\App\Models\CorporationModel::class)->orderBy('code', 'ASC')->findAll(),
            'missingCount' => $this->missingCount($id),
            'canMissing'   => $incident['status'] !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.edit'),
            'attachmentCount' => $this->attachmentCount($id),
            'extortionCount'  => model(\App\Models\ExtortionModel::class)->where('incident_id', $id)->countAllResults(),
            'linkedCount'     => $this->linkedCount($id),
            'injuredCount'    => model(\App\Models\InjuredModel::class)->where('incident_id', $id)->countAllResults(),
            'detainedCount'   => model(\App\Models\DetainedModel::class)->where('incident_id', $id)->countAllResults(),
            'vehicleCount'    => model(\App\Models\VehicleModel::class)->where('incident_id', $id)->countAllResults(),
            'canVehicle'      => $incident['status'] !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.edit'),
            'canDetained'     => $incident['status'] !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.edit'),
            'canInjured'      => $incident['status'] !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.edit'),
            'canExtortion'    => $incident['status'] !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.edit'),
            'canAttach'       => $incident['status'] !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.edit'),
            'canNote'   => $incident['status'] !== IncidentModel::STATUS_CANCELLED && auth()->user()->can('incidents.edit'),
            'notes'     => db_connect()->table('incident_notes n')
                ->select('n.id, n.note, n.created_at, u.username')
                ->join('users u', 'u.id = n.created_by', 'left')
                ->where('n.incident_id', $id)
                ->orderBy('n.created_at', 'ASC')
                ->orderBy('n.id', 'ASC')
                ->get()->getResultArray(),
            'incident' => $incident,
            'type'     => $incident['incident_type_id'] ? model(IncidentTypeModel::class)->find((int) $incident['incident_type_id']) : null,
            'subtype'  => $incident['incident_subtype_id'] ? model(IncidentSubtypeModel::class)->find((int) $incident['incident_subtype_id']) : null,
            'statuses' => IncidentModel::STATUSES,
        ]);
    }

    /**
     * Guarda los datos de un incidente (POST incidentes/(id)).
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
            'notice_flag'         => $this->request->getPost('notice_flag') !== null,
            'dl_flag'             => $this->request->getPost('dl_flag') !== null,
            'cameras_flag'        => $this->request->getPost('cameras_flag') !== null,
            'corporation_id'      => (string) $this->request->getPost('corporation_id') === '' ? null : (int) $this->request->getPost('corporation_id'),
            'reporter'            => array_combine(self::REPORTER_FIELDS, array_map(
                fn (string $name): string => trim((string) $this->request->getPost($name)),
                self::REPORTER_FIELDS,
            )),
        ];

        try {
            service('incidentService')->save($id, $input, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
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
     * Cancela el folio con su motivo (POST incidentes/(id)/cancelar).
     */
    public function cancel(int $id): ResponseInterface
    {
        $this->findIncident($id);

        try {
            service('incidentService')->cancel($id, (string) $this->request->getPost('reason'), (int) auth()->id());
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
     * Liga este incidente con otro (POST incidentes/(id)/ligados, campo target_id).
     */
    public function linkIncident(int $id): ResponseInterface
    {
        $this->findIncident($id);

        try {
            $created = service('incidentService')->linkIncidents($id, (int) $this->request->getPost('target_id'), (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'created' => $created, 'count' => $this->linkedCount($id)]);
    }

    /**
     * Incidentes ligados con este (GET incidentes/(id)/ligados), para la tabla del modal.
     */
    public function linkedIncidents(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $links    = db_connect()->table('incident_links')->where('incident_a_id', $id)->orWhere('incident_b_id', $id)->get()->getResultArray();
        $otherIds = array_map(
            static fn (array $link): int => (int) $link['incident_a_id'] === $id ? (int) $link['incident_b_id'] : (int) $link['incident_a_id'],
            $links,
        );

        if ($otherIds === []) {
            return $this->response->setJSON([]);
        }

        $rows = db_connect()->table('incidents i')
            ->select('i.id, i.folio, i.status, i.created_at, i.location, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left')
            ->whereIn('i.id', $otherIds)
            ->orderBy('i.created_at', 'DESC')
            ->get()->getResultArray();

        return $this->response->setJSON(array_map(static fn (array $row): array => [
            'id'       => (int) $row['id'],
            'folio'    => $row['folio'],
            'status'   => IncidentModel::STATUSES[$row['status']] ?? $row['status'],
            'date'     => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
            'type'     => $row['type_code'] ? $row['type_code'] . ' · ' . $row['type_name'] : '—',
            'location' => $row['location'] ?: '—',
        ], $rows));
    }

    private function linkedCount(int $id): int
    {
        return db_connect()->table('incident_links')->where('incident_a_id', $id)->orWhere('incident_b_id', $id)->countAllResults();
    }

    /**
     * Sube un adjunto al incidente (POST incidentes/(id)/adjuntos). Responde con el contador y el adjunto.
     */
    public function addAttachment(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $file = $this->request->getFile('file');

        if ($file === null) {
            return $this->json(['ok' => false, 'error' => 'Selecciona un archivo.'], 422);
        }

        $clientName = $file->getClientName();

        try {
            $saved = service('incidentService')->addAttachment(
                $id,
                $file,
                (string) $this->request->getPost('description'),
                (int) auth()->id(),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'         => true,
            'count'      => $this->attachmentCount($id),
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
     * Adjuntos del incidente para la tabla del modal (GET incidentes/(id)/adjuntos).
     */
    public function listAttachments(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $rows = model(\App\Models\IncidentAttachmentModel::class)
            ->where('incident_id', $id)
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
     * Descarga un adjunto (GET incidentes/(id)/adjuntos/(adjunto)). Solo si pertenece a ese incidente.
     */
    public function downloadAttachment(int $id, int $attachmentId): ResponseInterface
    {
        $this->findIncident($id);

        $row = model(\App\Models\IncidentAttachmentModel::class)
            ->where('incident_id', $id)
            ->find($attachmentId) ?? throw PageNotFoundException::forPageNotFound();

        $path = WRITEPATH . 'uploads/incidents/' . $id . '/' . $row['stored_name'];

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

    private function attachmentCount(int $id): int
    {
        return model(\App\Models\IncidentAttachmentModel::class)->where('incident_id', $id)->countAllResults();
    }

    private function humanSize(int $bytes): string
    {
        return $bytes >= 1024 * 1024
            ? number_format($bytes / (1024 * 1024), 1) . ' MB'
            : number_format(max(1, $bytes / 1024), 0) . ' KB';
    }

    /**
     * Registra un desaparecido del incidente (POST incidentes/(id)/desaparecidos).
     * Responde con el nuevo contador y el registro, para añadirlo a la tabla.
     */
    public function addMissingPerson(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $input = array_combine(self::MISSING_FIELDS, array_map(
            fn (string $name): string => (string) $this->request->getPost($name),
            self::MISSING_FIELDS,
        ));

        try {
            $saved = service('incidentService')->addMissingPerson($id, $input, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json([
            'ok'     => true,
            'count'  => $this->missingCount($id),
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
     * Desaparecidos de un incidente, para la tabla del modal (GET incidentes/(id)/desaparecidos).
     */
    public function missingPersons(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $rows = model(\App\Models\MissingPersonModel::class)
            ->where('incident_id', $id)
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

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

    private function missingCount(int $id): int
    {
        return model(\App\Models\MissingPersonModel::class)->where('incident_id', $id)->countAllResults();
    }

    /**
     * Agrega una nota al incidente (POST incidentes/(id)/notas). Responde con la nota para añadirla a la tabla.
     */
    public function addNote(int $id): ResponseInterface
    {
        $this->findIncident($id);

        try {
            $saved = service('incidentService')->addNote($id, (string) $this->request->getPost('note'), (int) auth()->id());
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
     * Tablero de Inicio: incidentes Capturando y Pendientes (GET incidentes/tablero).
     */
    public function board(): ResponseInterface
    {
        $serviceId = $this->scopeServiceId();

        return $this->response->setJSON($serviceId === null
            ? ['capturing' => [], 'pending' => []]
            : $this->boardPayload($serviceId));
    }

    /**
     * Búsqueda de incidentes para el modal de Inicio (GET incidentes/buscar).
     * Filtros: folio, estado, tipo, rango de fechas (en la zona de la región) y texto libre.
     * Devuelve como máximo 100 resultados.
     */
    public function search(): ResponseInterface
    {
        $folio  = trim((string) $this->request->getGet('folio'));
        $status = trim((string) $this->request->getGet('status'));
        $typeId = (int) $this->request->getGet('type_id');
        $from   = trim((string) $this->request->getGet('from'));
        $to     = trim((string) $this->request->getGet('to'));
        $text   = trim((string) $this->request->getGet('q'));

        $builder = db_connect()->table('incidents i')
            ->select('i.id, i.folio, i.status, i.created_at, i.called_at, i.priority, i.location, i.municipality,
                i.reporter_first_name, i.reporter_paternal_surname, t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = i.incident_type_id', 'left');

        $serviceId = $this->scopeServiceId();

        if ($serviceId === null) {
            return $this->response->setJSON(['rows' => [], 'truncated' => false]);
        }

        $builder->where('i.emergency_service_id', $serviceId);

        if ($folio !== '') {
            $builder->like('i.folio', $folio);
        }

        if (array_key_exists($status, IncidentModel::STATUSES)) {
            $builder->where('i.status', $status);
        }

        if ($typeId > 0) {
            $builder->where('i.incident_type_id', $typeId);
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) === 1) {
            $builder->where('i.created_at >=', region_to_utc($from . ' 00:00:00'));
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) === 1) {
            $builder->where('i.created_at <=', region_to_utc($to . ' 23:59:59'));
        }

        if ($text !== '') {
            $builder->groupStart()
                ->like('i.location', $text)
                ->orLike('i.municipality', $text)
                ->orLike('i.reporter_first_name', $text)
                ->orLike('i.reporter_paternal_surname', $text)
                ->orLike('i.reporter_phone', $text)
                ->groupEnd();
        }

        // Una fila de más para saber si hay más resultados de los que se muestran.
        $rows = $builder->orderBy('i.created_at', 'DESC')->orderBy('i.id', 'DESC')->limit(101)->get()->getResultArray();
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
            'pending'   => array_map($format, $rows['pending']),
        ];
    }

    /**
     * Incidentes en estado Capturando, para abrir sus pestañas al cargar Inicio (GET incidentes/capturando).
     */
    public function capturing(): ResponseInterface
    {
        $serviceId = $this->scopeServiceId();

        if ($serviceId === null) {
            return $this->response->setJSON([]);
        }

        $rows = model(IncidentModel::class)
            ->select('id, folio, status')
            ->where('status', IncidentModel::STATUS_CAPTURING)
            ->where('emergency_service_id', $serviceId)
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return $this->response->setJSON($rows);
    }

    public function show(int $id): string
    {
        $incident = $this->findIncident($id);

        return view('incidents/show', [
            'missingCount' => $this->missingCount($id),
            'corporation' => $incident['corporation_id'] ? model(\App\Models\CorporationModel::class)->find((int) $incident['corporation_id']) : null,
            'service'  => $incident['emergency_service_id'] ? model(\App\Models\EmergencyServiceModel::class)->find((int) $incident['emergency_service_id']) : null,
            'incident' => $incident,
            'mode'     => $incident['reception_mode_id'] ? model(ReceptionModeModel::class)->find((int) $incident['reception_mode_id']) : null,
            'type'     => $incident['incident_type_id'] ? model(IncidentTypeModel::class)->find((int) $incident['incident_type_id']) : null,
            'subtype'  => $incident['incident_subtype_id'] ? model(IncidentSubtypeModel::class)->find((int) $incident['incident_subtype_id']) : null,
            'statuses' => IncidentModel::STATUSES,
        ]);
    }

    /**
     * Búsqueda en servidor para el selector de tipo (GET incidentes/opciones/tipos?q=).
     */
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
