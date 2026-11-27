<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\IncidentModel;
use App\Models\ReceptionModeModel;
use App\Models\IncidentSubtypeModel;
use App\Models\IncidentTypeModel;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Incidentes: alta inmediata con folio y guardado de los datos completos.
 *
 * Folio = código de la región + últimos 2 dígitos del año + consecutivo de 7 dígitos.
 */
final class IncidentService
{
    /**
     * Crea el incidente solo con su folio, en estado Capturando.
     *
     * @return array{id: int, folio: string, status: string, created_at: string}
     *
     * @throws RuntimeException
     */
    public function createDraft(int $userId, ?int $pageServiceId = null): array
    {
        $year   = region_datetime(gmdate('Y-m-d H:i:s'), 'y');
        $region = config('Region')->code;

        // Con servicio propio, el incidente es de ese servicio. Sin él, es del servicio de la página desde la que se crea.
        $serviceId = model(\App\Models\UserModel::class)->serviceIdOf($userId) ?? $pageServiceId;

        if ($serviceId === null) {
            throw new RuntimeException('Elige un servicio de emergencia en el menú para crear el incidente.');
        }

        if (model(\App\Models\EmergencyServiceModel::class)->find($serviceId) === null) {
            throw new RuntimeException('El servicio de emergencia no existe.');
        }

        $model = model(IncidentModel::class);

        [$id, $folio] = $model->transaction(function () use ($model, $year, $region, $serviceId, $userId): array {
            $sequence = $this->nextSequence($year);
            $folio    = $region . $year . str_pad((string) $sequence, 7, '0', STR_PAD_LEFT);

            $model->insert([
                'folio'                => $folio,
                'emergency_service_id' => (int) $serviceId,
                'status'               => IncidentModel::STATUS_CAPTURING,
                'relevant'             => 0,
                'reviewed'             => 0,
                'happening'            => 0,
                'created_by'           => $userId,
                'updated_by'           => $userId,
            ]);

            return [(int) $model->getInsertID(), $folio];
        }, 'No se pudo crear el incidente. Inténtalo de nuevo.');

        $row = $model->find($id);

        service('audit')->created('incidents', $id, ['folio' => $folio, 'status' => IncidentModel::STATUS_CAPTURING]);

        return [
            'id'         => $id,
            'folio'      => $folio,
            'status'     => IncidentModel::STATUS_CAPTURING,
            'created_at' => (string) $row['created_at'],
        ];
    }

    /**
     * Termina la captura: guarda los datos y el incidente queda Pendiente.
     * Hora, tipo y prioridad son obligatorios.
     *
     * @param array{called_time: ?string, incident_type_id: ?int, incident_subtype_id: ?int, priority: ?int, relevant: bool, reviewed: bool} $input
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function save(int $id, array $input, int $userId): void
    {
        $model  = model(IncidentModel::class);
        $before = $model->find($id) ?? throw new RuntimeException('Incidente no encontrado.');

        // Solo se captura lo que está en Capturando: ya terminado o cancelado no se edita.
        if ($before['status'] !== IncidentModel::STATUS_CAPTURING) {
            throw new RuntimeException('Solo se puede terminar la captura de incidentes en estado Capturando.');
        }

        // Solo quien creó el incidente lo captura.
        if ((int) $before['created_by'] !== $userId) {
            throw new RuntimeException('Solo quien creó el incidente puede terminar su captura.');
        }

        $this->validate($input);

        // La hora de recepción se combina con la fecha de creación del incidente.
        // La hora de recepción es la de creación del incidente (no editable).
        $calledAt = (string) $before['created_at'];

        $data = [
            'status'             => IncidentModel::STATUS_PENDING,
            'called_at'          => $calledAt,
            'incident_type_id'   => $input['incident_type_id'],
            'incident_subtype_id'=> $input['incident_subtype_id'],
            'priority'           => $input['priority'],
            'reception_mode_id'  => $input['reception_mode_id'],
            'relevant'           => $input['relevant'] ? 1 : 0,
            'reviewed'           => $input['reviewed'] ? 1 : 0,
            'happening'          => $input['happening'] ? 1 : 0,
            'notice_flag'        => $input['notice_flag'] ? 1 : 0,
            'dl_flag'            => $input['dl_flag'] ? 1 : 0,
            'cameras_flag'       => $input['cameras_flag'] ? 1 : 0,
            'actual_at'          => ($input['actual_at'] ?? null) !== null ? region_to_utc((string) $input['actual_at']) : null,
            'updated_by'         => $userId,
        ];

        // Sección Ubicación (opcional).
        $data += $this->locationData(is_array($input['location'] ?? null) ? $input['location'] : []);

        // Sección Persona reportante (opcional).
        $data += $this->reporterData(is_array($input['reporter'] ?? null) ? $input['reporter'] : []);

        // Sección Corporación (opcional): debe ser una corporación del catálogo.
        $corporationId = $input['corporation_id'] ?? null;

        if ($corporationId !== null && model(\App\Models\CorporationModel::class)->find((int) $corporationId) === null) {
            throw new InvalidArgumentException('La corporación no existe.');
        }

        $data['corporation_id'] = $corporationId === null ? null : (int) $corporationId;

        // Corporación: catálogos opcionales (servicio, zona, subzona, ZC), rondín y notificación.
        // Los motivos de cancelación y de cierre no se editan aquí: no vienen en la actualización.
        $corporationCatalogs = [
            'service_id' => ['incident_services', 'Servicio'],
            'zone_id'    => ['zones', 'Zona'],
            'subzone_id' => ['subzones', 'Subzona'],
            'zc_id'      => ['zc_codes', 'ZC'],
        ];

        foreach ($corporationCatalogs as $field => [$table, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (! ctype_digit($value) || ! \App\Models\CatalogModel::forTable($table)->exists((int) $value)) {
                throw new InvalidArgumentException("{$label}: elige una opción del catálogo.");
            }

            $data[$field] = (int) $value;
        }

        $data['patrol_flag'] = ($input['patrol_flag'] ?? false) ? 1 : 0;

        $notice = trim((string) ($input['corporation_notice'] ?? ''));

        if (mb_strlen($notice) > 255) {
            throw new InvalidArgumentException('Notificación de servicio a corporación: máximo 255 caracteres.');
        }

        $data['corporation_notice'] = $notice === '' ? null : $notice;

        // Tiempo de captura: solo en el primer "Terminar captura", medido desde la creación.
        if ($before['status'] === IncidentModel::STATUS_CAPTURING) {
            $data['capture_seconds'] = max(0, time() - (int) strtotime((string) $before['created_at']));
        }

        $model->update($id, $data);

        service('audit')->updated('incidents', $id, $before, $data);

        // Al completar, se crean los hijos de despacho: uno por corporación de la matriz y los borradores adicionales.
        // Sin matriz ni borradores, el incidente se despacha por sí mismo, como antes.
        $this->createDispatchChildren($id, $userId);
    }

    /**
     * Cancela el folio: el incidente queda Cancelado (con motivo, fecha y usuario) y deja el tablero.
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    /**
     * Registra una persona desaparecida del incidente. No se puede en un folio cancelado.
     *
     * @param array<string, mixed> $person
     *
     * @return array{id: int, created_at: string}
     */
    public function addMissingPerson(int $incidentId, array $person, int $userId, ?int $dispatchId = null): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');
        $this->guardDispatchWrite($dispatchId, $userId);

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden registrar desaparecidos en un folio cancelado.');
        }

        // campo => [longitud máxima, etiqueta, obligatorio]
        $texts = [
            'first_name'           => [120, 'Nombre', true],
            'second_name'          => [120, 'Segundo nombre', false],
            'paternal_surname'     => [120, 'Apellido paterno', false],
            'maternal_surname'     => [120, 'Apellido materno', false],
            'physical_description' => [1000, 'Descripción física', false],
            'clothing'             => [1000, 'Vestimenta', false],
            'last_seen'            => [255, 'Último lugar y hora donde se vio', false],
            'notes'                => [1000, 'Notas', false],
        ];

        $data = [];

        foreach ($texts as $field => [$max, $label, $required]) {
            $value = trim((string) ($person[$field] ?? ''));

            if ($required && $value === '') {
                throw new InvalidArgumentException("{$label} es obligatorio.");
            }

            if (mb_strlen($value) > $max) {
                throw new InvalidArgumentException("{$label}: máximo {$max} caracteres.");
            }

            $data[$field] = $value === '' ? null : $value;
        }

        $sex = trim((string) ($person['sex'] ?? ''));

        if ($sex !== '' && ! in_array($sex, self::REPORTER_SEXES, true)) {
            throw new InvalidArgumentException('Sexo: elige una opción de la lista.');
        }

        $data['sex'] = $sex === '' ? null : $sex;

        $age = trim((string) ($person['age'] ?? ''));

        if ($age !== '' && (! ctype_digit($age) || (int) $age > 120)) {
            throw new InvalidArgumentException('Edad: debe ser un número entero entre 0 y 120.');
        }

        $data['age'] = $age === '' ? null : (int) $age;

        $createdAt = date('Y-m-d H:i:s');
        $data     += ['incident_id' => $incidentId, 'dispatch_id' => $dispatchId, 'created_by' => $userId, 'created_at' => $createdAt];

        $model = model(\App\Models\MissingPersonModel::class);
        $model->insert($data);
        $id = (int) $model->getInsertID();

        service('audit')->created('missing_persons', $id, ['incident_id' => $incidentId, 'first_name' => $data['first_name']]);

        return ['id' => $id, 'created_at' => $createdAt];
    }

    /**
     * Registra una extorsión del incidente. Los campos de catálogo deben existir en su catálogo;
     * la narración es obligatoria.
     *
     * @param array<string, mixed> $input
     *
     * @return array{id: int, created_at: string}
     */
    public function addExtortion(int $incidentId, array $input, int $userId, ?int $dispatchId = null): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');
        $this->guardDispatchWrite($dispatchId, $userId);

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden registrar extorsiones en un folio cancelado.');
        }

        // Fecha y hora: se escriben en la zona de la región y se guardan en UTC.
        $occurred = str_replace('T', ' ', trim((string) ($input['occurred_at'] ?? '')));

        if ($occurred === '') {
            throw new InvalidArgumentException('La fecha y hora son obligatorias.');
        }

        if (strlen($occurred) === 16) {
            $occurred .= ':00';
        }

        try {
            $occurredUtc = region_to_utc($occurred);
        } catch (\Exception $e) {
            throw new InvalidArgumentException('La fecha y hora no son válidas.');
        }

        $data = [];

        // Campos de catálogo: vacío, o un id que exista en su catálogo.
        $catalogs = [
            'phone_type_id'     => ['phone_types', 'Tipo de teléfono'],
            'contact_means_id'  => ['contact_means', 'Medio de contacto'],
            'extortion_type_id' => ['extortion_types', 'Tipo de extorsión'],
            'identity_id'       => ['identities', 'Identidad'],
            'delivered_good_id' => ['delivered_goods', 'Bien entregado'],
        ];

        foreach ($catalogs as $field => [$table, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (! ctype_digit($value) || ! \App\Models\CatalogModel::forTable($table)->exists((int) $value)) {
                throw new InvalidArgumentException("{$label}: elige una opción del catálogo.");
            }

            $data[$field] = (int) $value;
        }

        // Campos de texto: campo => [longitud máxima, etiqueta].
        $texts = [
            'contact_other'   => [120, 'Otro medio de contacto'],
            'extortion_other' => [120, 'Otro tipo de extorsión'],
            'identity_other'  => [120, 'Otra identidad'],
            'criminal_group'  => [120, 'Grupo delictivo'],
            'bank'            => [120, 'Banco'],
            'account_number'  => [40, 'Número de cuenta'],
            'complainant'     => [255, 'Denunciante'],
            'state'           => [120, 'Entidad'],
            'municipality'    => [120, 'Municipio'],
        ];

        foreach ($texts as $field => [$max, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if (mb_strlen($value) > $max) {
                throw new InvalidArgumentException("{$label}: máximo {$max} caracteres.");
            }

            $data[$field] = $value === '' ? null : $value;
        }

        $phone = trim((string) ($input['phone_number'] ?? ''));

        if ($phone !== '' && (mb_strlen($phone) > 20 || preg_match('/^[0-9+()\- ]+$/', $phone) !== 1)) {
            throw new InvalidArgumentException('Teléfono de extorsión: solo números, espacios, +, paréntesis y guiones (máximo 20).');
        }

        $data['phone_number'] = $phone === '' ? null : $phone;

        $value = trim((string) ($input['goods_value'] ?? ''));

        if ($value !== '' && (! is_numeric($value) || (float) $value < 0 || (float) $value >= 1e12)) {
            throw new InvalidArgumentException('Valor del bien: debe ser un número positivo.');
        }

        $data['goods_value'] = $value === '' ? null : number_format((float) $value, 2, '.', '');

        $age = trim((string) ($input['age'] ?? ''));

        if ($age !== '' && (! ctype_digit($age) || (int) $age > 120)) {
            throw new InvalidArgumentException('Edad: debe ser un número entero entre 0 y 120.');
        }

        $data['age'] = $age === '' ? null : (int) $age;

        $sex = trim((string) ($input['sex'] ?? ''));

        if ($sex !== '' && ! in_array($sex, self::REPORTER_SEXES, true)) {
            throw new InvalidArgumentException('Sexo: elige una opción de la lista.');
        }

        $data['sex'] = $sex === '' ? null : $sex;

        $narrative = trim((string) ($input['narrative'] ?? ''));

        if ($narrative === '' || mb_strlen($narrative) > 5000) {
            throw new InvalidArgumentException('La narración de hechos es obligatoria (máximo 5000 caracteres).');
        }

        $createdAt = date('Y-m-d H:i:s');
        $data      += [
            'incident_id' => $incidentId,
            'dispatch_id' => $dispatchId,
            'occurred_at' => $occurredUtc,
            'narrative'   => $narrative,
            'created_by'  => $userId,
            'created_at'  => $createdAt,
        ];

        $model = model(\App\Models\ExtortionModel::class);
        $model->insert($data);
        $id = (int) $model->getInsertID();

        service('audit')->created('extortions', $id, ['incident_id' => $incidentId, 'occurred_at' => $occurredUtc]);

        return ['id' => $id, 'created_at' => $createdAt];
    }

    /**
     * Liga dos incidentes (vínculo bidireccional). Devuelve false si ya estaban ligados.
     */
    public function linkIncidents(int $fromId, int $toId, int $userId): bool
    {
        if ($fromId === $toId) {
            throw new InvalidArgumentException('Un incidente no se puede ligar consigo mismo.');
        }

        foreach ([$fromId, $toId] as $id) {
            if (model(IncidentModel::class)->find($id) === null) {
                throw new RuntimeException('Incidente no encontrado.');
            }
        }

        [$a, $b] = $fromId < $toId ? [$fromId, $toId] : [$toId, $fromId];

        $links = model(\App\Models\IncidentLinkModel::class);

        if ($links->existsPair($a, $b)) {
            return false;
        }

        $id = $links->insertLink($a, $b, $userId);

        service('audit')->created('incident_links', $id, ['incident_a_id' => $a, 'incident_b_id' => $b]);

        return true;
    }

    /**
     * Registra un detenido del incidente. La edad se calcula con la fecha de nacimiento; el nombre y cargo del
     * oficial se copian al registro.
     *
     * @param array<string, mixed> $input
     *
     * @return array{id: int, created_at: string}
     */
    public function addDetainee(int $incidentId, array $input, int $userId, ?int $dispatchId = null): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');
        $this->guardDispatchWrite($dispatchId, $userId);

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden registrar detenidos en un folio cancelado.');
        }

        $data = [];

        // Textos: campo => [longitud máxima, etiqueta].
        $texts = [
            'first_name'            => [120, 'Nombre'],
            'paternal_surname'      => [120, 'Apellido paterno'],
            'maternal_surname'      => [120, 'Apellido materno'],
            'alias'                 => [120, 'Alias'],
            'ine'                   => [30, 'INE'],
            'tattoo_location'       => [120, 'Tatuaje: ubicación'],
            'tattoo_description'    => [1000, 'Tatuaje: descripción'],
            'scar_location'         => [120, 'Cicatriz: ubicación'],
            'scar_description'      => [1000, 'Cicatriz: descripción'],
            'detention_address'     => [255, 'Dirección de detención'],
            'detention_place_info'  => [1000, 'Información del lugar'],
            'detention_colony'      => [120, 'Colonia'],
            'detention_municipality' => [120, 'Municipio'],
            'origin_state'          => [120, 'Entidad de origen'],
            'origin_municipality'   => [120, 'Municipio de origen'],
            'origin_city'           => [120, 'Ciudad'],
            'origin_street'         => [120, 'Calle'],
            'origin_ext_number'     => [20, 'No. exterior'],
            'origin_int_number'     => [20, 'No. interior'],
            'contact_name'          => [160, 'Nombre del familiar'],
            'contact_relationship'  => [80, 'Parentesco'],
            'phone'                 => [20, 'Teléfono'],
            'contact_phone'         => [20, 'Teléfono de contacto'],
        ];

        foreach ($texts as $field => [$max, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if ($field === 'first_name' && $value === '') {
                throw new InvalidArgumentException('El nombre del detenido es obligatorio.');
            }

            if (mb_strlen($value) > $max) {
                throw new InvalidArgumentException("{$label}: máximo {$max} caracteres.");
            }

            $data[$field] = $value === '' ? null : $value;
        }

        foreach (['phone', 'contact_phone'] as $field) {
            if ($data[$field] !== null && preg_match('/^[0-9+()\- ]+$/', $data[$field]) !== 1) {
                throw new InvalidArgumentException('Teléfono: solo números, espacios, +, paréntesis y guiones.');
            }
        }

        $curp = strtoupper(trim((string) ($input['curp'] ?? '')));

        if ($curp !== '' && preg_match('/^[A-Z0-9]{18}$/', $curp) !== 1) {
            throw new InvalidArgumentException('CURP: debe tener 18 letras y números.');
        }

        $data['curp'] = $curp === '' ? null : $curp;

        // Catálogos: unit_id, schooling_id, occupation_id, origin_country_id.
        $catalogs = [
            'unit_id'           => ['units', 'Unidad'],
            'schooling_id'      => ['schooling_levels', 'Escolaridad'],
            'occupation_id'     => ['occupations', 'Ocupación'],
            'origin_country_id' => ['countries', 'País de origen'],
            'marital_status_id' => ['marital_statuses', 'Estado civil'],
        ];

        foreach ($catalogs as $field => [$table, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (! ctype_digit($value) || ! \App\Models\CatalogModel::forTable($table)->exists((int) $value)) {
                throw new InvalidArgumentException("{$label}: elige una opción del catálogo.");
            }

            $data[$field] = (int) $value;
        }

        // Oficial: se guardan su nombre y cargo en el registro.
        $officerValue = trim((string) ($input['officer_id'] ?? ''));
        $data['officer_id'] = null;
        $data['officer_name'] = null;
        $data['officer_charge'] = null;

        if ($officerValue !== '') {
            $officer = ctype_digit($officerValue) ? model(\App\Models\OfficerModel::class)->find((int) $officerValue) : null;

            if ($officer === null) {
                throw new InvalidArgumentException('Oficial: elige una opción del catálogo.');
            }

            $data['officer_id']     = (int) $officer['id'];
            $data['officer_name']   = trim(implode(' ', array_filter([$officer['first_name'], $officer['paternal_surname'], $officer['maternal_surname']])));
            $data['officer_charge'] = $officer['charge'];
        }

        // Booleanos (llegan como '1' cuando están marcados).
        $data['lgbt_flag']             = ($input['lgbt_flag'] ?? '') !== '' ? 1 : 0;
        $data['contact_provided_flag'] = ($input['contact_provided_flag'] ?? '') !== '' ? 1 : 0;

        $sex = trim((string) ($input['sex'] ?? ''));

        if ($sex !== '' && ! in_array($sex, self::REPORTER_SEXES, true)) {
            throw new InvalidArgumentException('Sexo: elige una opción de la lista.');
        }

        $data['sex'] = $sex === '' ? null : $sex;

        // Fecha de nacimiento y edad calculada (en la zona de la región).
        $tz       = config('Region')->timeZone();
        $birthStr = trim((string) ($input['birth_date'] ?? ''));
        $data['birth_date'] = null;
        $data['age']        = null;

        if ($birthStr !== '') {
            $birth = \DateTimeImmutable::createFromFormat('!Y-m-d', $birthStr, $tz);
            $today = new \DateTimeImmutable('today', $tz);

            if ($birth === false || $birth > $today) {
                throw new InvalidArgumentException('Fecha de nacimiento: no es válida o es futura.');
            }

            $data['birth_date'] = $birth->format('Y-m-d');
            $data['age']        = (int) $birth->diff($today)->y;
        }

        // Fecha y hora de la detención: obligatoria, en la zona de la región; se guarda en UTC.
        $occurred = str_replace('T', ' ', trim((string) ($input['occurred_at'] ?? '')));

        if ($occurred === '') {
            throw new InvalidArgumentException('La fecha y hora son obligatorias.');
        }

        if (strlen($occurred) === 16) {
            $occurred .= ':00';
        }

        try {
            $data['occurred_at'] = region_to_utc($occurred);
        } catch (\Exception $e) {
            throw new InvalidArgumentException('La fecha y hora no son válidas.');
        }

        $createdAt = date('Y-m-d H:i:s');
        $data     += ['incident_id' => $incidentId, 'dispatch_id' => $dispatchId, 'created_by' => $userId, 'created_at' => $createdAt];

        $model = model(\App\Models\DetainedModel::class);
        $model->insert($data);
        $id = (int) $model->getInsertID();

        service('audit')->created('detainees', $id, ['incident_id' => $incidentId, 'first_name' => $data['first_name']]);

        return ['id' => $id, 'created_at' => $createdAt];
    }

    /**
     * Registra un vehículo del incidente. Todos los campos son opcionales salvo la placa o alguna
     * característica: al menos uno debe llenarse.
     *
     * @param array<string, mixed> $input
     *
     * @return array{id: int, created_at: string}
     */
    public function addVehicle(int $incidentId, array $input, int $userId, ?int $dispatchId = null): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');
        $this->guardDispatchWrite($dispatchId, $userId);

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden registrar vehículos en un folio cancelado.');
        }

        // campo => [longitud máxima, etiqueta]
        $texts = [
            'plate'                => [20, 'Placa'],
            'plate_state'          => [120, 'Estado que emite la placa'],
            'vehicle_type'         => [80, 'Tipo'],
            'brand'                => [80, 'Marca'],
            'model'                => [80, 'Modelo'],
            'color'                => [60, 'Color'],
            'serial_number'        => [40, 'Número de serie'],
            'physical_description' => [1000, 'Características físicas'],
        ];

        $data = [];

        foreach ($texts as $field => [$max, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if (mb_strlen($value) > $max) {
                throw new InvalidArgumentException("{$label}: máximo {$max} caracteres.");
            }

            $data[$field] = $value === '' ? null : $value;
        }

        $year = trim((string) ($input['year'] ?? ''));

        if ($year !== '' && (! ctype_digit($year) || (int) $year < 1900 || (int) $year > (int) date('Y') + 1)) {
            throw new InvalidArgumentException('Año: debe ser un año válido.');
        }

        $data['year'] = $year === '' ? null : (int) $year;

        if (implode('', array_filter($data, static fn ($v) => $v !== null)) === '') {
            throw new InvalidArgumentException('Captura al menos la placa o una característica del vehículo.');
        }

        $createdAt = date('Y-m-d H:i:s');
        $data     += ['incident_id' => $incidentId, 'dispatch_id' => $dispatchId, 'created_by' => $userId, 'created_at' => $createdAt];

        $model = model(\App\Models\VehicleModel::class);
        $model->insert($data);
        $id = (int) $model->getInsertID();

        service('audit')->created('vehicles', $id, ['incident_id' => $incidentId, 'plate' => $data['plate']]);

        return ['id' => $id, 'created_at' => $createdAt];
    }

    /**
     * Registra un herido del incidente. Campos de catálogo deben existir; las fechas se guardan en UTC y la
     * llegada al hospital no puede ser anterior al inicio del traslado.
     *
     * @param array<string, mixed> $input
     *
     * @return array{id: int, created_at: string}
     */
    public function addInjured(int $incidentId, array $input, int $userId, ?int $dispatchId = null): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');
        $this->guardDispatchWrite($dispatchId, $userId);

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden registrar heridos en un folio cancelado.');
        }

        $data = [];

        // Catálogos: campo => [tabla, etiqueta]. Vacío, o un id que exista en el catálogo.
        $catalogs = [
            'cause_id'       => ['injury_causes', 'Causa'],
            'person_type_id' => ['person_types', 'Tipo de persona'],
            'custody_id'     => ['custodies', 'Custodia'],
            'weapon_id'      => ['weapons', 'Arma'],
            'role_id'        => ['injury_roles', 'Rol'],
            'injury_id'      => ['injuries', 'Lesión'],
            'illness_id'     => ['illnesses', 'Enfermedad'],
        ];

        foreach ($catalogs as $field => [$table, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (! ctype_digit($value) || ! \App\Models\CatalogModel::forTable($table)->exists((int) $value)) {
                throw new InvalidArgumentException("{$label}: elige una opción del catálogo.");
            }

            $data[$field] = (int) $value;
        }

        // Textos: campo => [longitud máxima, etiqueta].
        $texts = [
            'description'                => [2000, 'Descripción'],
            'unit'                       => [120, 'Unidad'],
            'base'                       => [120, 'Base'],
            'injured_first_name'         => [120, 'Nombre del lesionado'],
            'injured_paternal_surname'   => [120, 'Apellido paterno del lesionado'],
            'injured_maternal_surname'   => [120, 'Apellido materno del lesionado'],
            'injured_address'            => [255, 'Dirección del lesionado'],
            'doctor_first_name'          => [120, 'Nombre del doctor'],
            'doctor_paternal_surname'    => [120, 'Apellido paterno del doctor'],
            'doctor_maternal_surname'    => [120, 'Apellido materno del doctor'],
            'paramedic_first_name'       => [120, 'Nombre del paramédico'],
            'paramedic_paternal_surname' => [120, 'Apellido paterno del paramédico'],
            'paramedic_maternal_surname' => [120, 'Apellido materno del paramédico'],
            'transfer'                   => [255, 'Traslado'],
            'report'                     => [255, 'Reporte'],
            'transfer_reason'            => [255, 'Motivo del traslado'],
        ];

        foreach ($texts as $field => [$max, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if (mb_strlen($value) > $max) {
                throw new InvalidArgumentException("{$label}: máximo {$max} caracteres.");
            }

            $data[$field] = $value === '' ? null : $value;
        }

        // Booleanos: llegan como '1' cuando están marcados.
        foreach (['result_flag', 'death_flag', 'drugs_flag', 'alcohol_flag'] as $flag) {
            $data[$flag] = ($input[$flag] ?? '') !== '' ? 1 : 0;
        }

        $age = trim((string) ($input['age'] ?? ''));

        if ($age !== '' && (! ctype_digit($age) || (int) $age > 120)) {
            throw new InvalidArgumentException('Edad: debe ser un número entero entre 0 y 120.');
        }

        $data['age'] = $age === '' ? null : (int) $age;

        $sex = trim((string) ($input['sex'] ?? ''));

        if ($sex !== '' && ! in_array($sex, self::REPORTER_SEXES, true)) {
            throw new InvalidArgumentException('Sexo: elige una opción de la lista.');
        }

        $data['sex'] = $sex === '' ? null : $sex;

        // Fechas: escritas en la zona de la región, guardadas en UTC.
        $dates = [];

        foreach (['transfer_started_at' => 'Inicio del traslado', 'hospital_arrival_at' => 'Llegada al hospital'] as $field => $label) {
            $value = str_replace('T', ' ', trim((string) ($input[$field] ?? '')));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (strlen($value) === 16) {
                $value .= ':00';
            }

            try {
                $dates[$field] = new \DateTimeImmutable(region_to_utc($value));
            } catch (\Exception $e) {
                throw new InvalidArgumentException("{$label}: la fecha y hora no son válidas.");
            }

            $data[$field] = $dates[$field]->format('Y-m-d H:i:s');
        }

        if (isset($dates['transfer_started_at'], $dates['hospital_arrival_at']) && $dates['hospital_arrival_at'] < $dates['transfer_started_at']) {
            throw new InvalidArgumentException('La llegada al hospital no puede ser anterior al inicio del traslado.');
        }

        $createdAt = date('Y-m-d H:i:s');
        $data     += ['incident_id' => $incidentId, 'dispatch_id' => $dispatchId, 'created_by' => $userId, 'created_at' => $createdAt];

        $model = model(\App\Models\InjuredModel::class);
        $model->insert($data);
        $id = (int) $model->getInsertID();

        service('audit')->created('injured', $id, ['incident_id' => $incidentId, 'injured_first_name' => $data['injured_first_name']]);

        return ['id' => $id, 'created_at' => $createdAt];
    }

    /** Tamaño máximo de un adjunto: 5 MB. */
    public const MAX_ATTACHMENT_BYTES = 5 * 1024 * 1024;

    /** Extensiones permitidas para los adjuntos. */
    public const ATTACHMENT_EXTENSIONS = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx', 'txt'];

    /**
     * Guarda un adjunto del incidente en writable/uploads (fuera de la carpeta pública), con un nombre aleatorio.
     *
     * @return array{id: int, created_at: string}
     */
    public function addAttachment(int $incidentId, \CodeIgniter\HTTP\Files\UploadedFile $file, string $description, int $userId, ?int $dispatchId = null): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');
        $this->guardDispatchWrite($dispatchId, $userId);

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden agregar adjuntos a un folio cancelado.');
        }

        if (! $file->isValid() || $file->hasMoved()) {
            throw new InvalidArgumentException('El archivo no se recibió correctamente. Inténtalo de nuevo.');
        }

        $size = $file->getSize();

        if ($size > self::MAX_ATTACHMENT_BYTES) {
            throw new InvalidArgumentException('El archivo supera el límite de 5 MB.');
        }

        $extension = strtolower($file->getClientExtension());

        if (! in_array($extension, self::ATTACHMENT_EXTENSIONS, true)) {
            throw new InvalidArgumentException('Tipo de archivo no permitido. Usa: ' . implode(', ', self::ATTACHMENT_EXTENSIONS) . '.');
        }

        $description = trim($description);

        if ($description === '' || mb_strlen($description) > 255) {
            throw new InvalidArgumentException('La descripción es obligatoria (máximo 255 caracteres).');
        }

        $mime         = (string) $file->getMimeType();
        $originalName = mb_substr(basename($file->getClientName()), 0, 255);
        $storedName   = bin2hex(random_bytes(16)) . '.' . $extension;
        $directory    = WRITEPATH . 'uploads/incidents/' . $incidentId;

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $file->move($directory, $storedName);

        $now   = date('Y-m-d H:i:s');
        $model = model(\App\Models\IncidentAttachmentModel::class);
        $model->insert([
            'incident_id'   => $incidentId,
            'dispatch_id' => $dispatchId,
            'original_name' => $originalName,
            'stored_name'   => $storedName,
            'mime_type'     => $mime,
            'size_bytes'    => $size,
            'description'   => $description,
            'created_by'    => $userId,
            'created_at'    => $now,
        ]);

        $id = (int) $model->getInsertID();

        service('audit')->created('incident_attachments', $id, [
            'incident_id'   => $incidentId,
            'original_name' => $originalName,
            'size_bytes'    => $size,
        ]);

        return ['id' => $id, 'created_at' => $now];
    }

    /**
     * Folio nuevo, con el mismo consecutivo que los incidentes. Debe llamarse dentro de una transacción.
     */
    public function nextFolio(): string
    {
        $year = region_datetime(gmdate('Y-m-d H:i:s'), 'y');

        return config('Region')->code . $year . str_pad((string) $this->nextSequence($year), 7, '0', STR_PAD_LEFT);
    }

    /**
     * Crea un hijo de despacho por cada corporación de la matriz del tipo de incidente y por cada borrador de
     * corporación adicional. El incidente base no se despacha: solo sus hijos. Devuelve cuántos hijos creó.
     */
    public function createDispatchChildren(int $baseId, int $userId): int
    {
        $base = model(IncidentModel::class)->find($baseId) ?? throw new RuntimeException('Incidente no encontrado.');

        $origins = [];

        if ($base['incident_type_id'] !== null) {
            foreach (model(\App\Models\AttentionMatrixModel::class)->corporationIdsFor((int) $base['incident_type_id']) as $corporationId) {
                $origins[$corporationId] = 'matrix';
            }
        }

        foreach (model(\App\Models\IncidentCorporationRequestModel::class)->draftsForBase($baseId) as $row) {
            $corporationId = (int) $row['corporation_id'];
            $origins[$corporationId] ??= 'manual';
        }

        $dispatches = model(\App\Models\IncidentDispatchModel::class);

        return model(IncidentModel::class)->transaction(function () use ($base, $baseId, $origins, $userId, $dispatches): int {
            $created = 0;

            foreach ($origins as $corporationId => $origin) {
                if (! $dispatches->existsForBaseCorporation($baseId, $corporationId)) {
                    $this->insertDispatchChild($base, $corporationId, $origin, $userId);
                    $created++;
                }
            }

            return $created;
        }, 'No se pudieron crear los despachos por corporación.');
    }

    /**
     * Agrega una corporación adicional a un incidente. Si el incidente está Pendiente y quien la agrega puede
     * hacerlo (administrador), crea el hijo al momento. En otro estado queda como borrador hasta completar el incidente.
     *
     * @return array{dispatched: bool, dispatch_id: ?int}
     */
    public function addCorporation(int $incidentId, int $corporationId, int $userId, bool $canDispatchNow): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden agregar corporaciones a un folio cancelado.');
        }

        if (model(\App\Models\CorporationModel::class)->find($corporationId) === null) {
            throw new InvalidArgumentException('La corporación no existe.');
        }

        if ($incident['incident_type_id'] !== null
            && model(\App\Models\AttentionMatrixModel::class)->inMatrix((int) $incident['incident_type_id'], $corporationId)) {
            throw new InvalidArgumentException('Esa corporación ya está en la matriz de atención de este tipo de incidente.');
        }

        $requests = model(\App\Models\IncidentCorporationRequestModel::class);

        if ($requests->existsFor($incidentId, $corporationId)) {
            throw new InvalidArgumentException('Esa corporación ya está agregada a este incidente.');
        }

        $isPending = $incident['status'] === IncidentModel::STATUS_PENDING;

        if ($isPending && ! $canDispatchNow) {
            throw new RuntimeException('El incidente ya está Pendiente: solo un administrador puede agregar corporaciones.');
        }

        $requests->insertRequest([
            'incident_id'    => $incidentId,
            'corporation_id' => $corporationId,
            'status'         => 'draft',
            'created_by'     => $userId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        if (! $isPending) {
            return ['dispatched' => false, 'dispatch_id' => null];
        }

        $dispatchId = model(IncidentModel::class)->transaction(
            fn (): int => $this->insertDispatchChild($incident, $corporationId, 'manual', $userId),
            'No se pudo crear el despacho de la corporación.',
        );

        return ['dispatched' => true, 'dispatch_id' => $dispatchId];
    }

    /**
     * Inserta un hijo de despacho con su propio folio y marca el borrador correspondiente como despachado.
     *
     * @param array<string, mixed> $base
     */
    private function insertDispatchChild(array $base, int $corporationId, string $origin, int $userId): int
    {
        $now = date('Y-m-d H:i:s');

        $id = model(\App\Models\IncidentDispatchModel::class)->createChild([
            'base_incident_id' => (int) $base['id'],
            'corporation_id'   => $corporationId,
            'folio'            => $this->nextFolio(),
            'origin'           => $origin,
            'status'           => IncidentModel::STATUS_PENDING,
            'created_by'       => $userId,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);

        model(\App\Models\IncidentCorporationRequestModel::class)->markDispatched((int) $base['id'], $corporationId, $id);

        service('audit')->created('incident_dispatches', $id, [
            'base_incident_id' => (int) $base['id'],
            'corporation_id'   => $corporationId,
            'origin'           => $origin,
        ]);

        return $id;
    }

    /**
     * Quita una corporación adicional de borrador del incidente. Las que ya tienen hijo de despacho no se quitan
     * desde aquí: ese despacho se cancela en su propia pestaña.
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function removeCorporation(int $incidentId, int $requestId, int $userId): void
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden quitar corporaciones de un folio cancelado.');
        }

        $requests = model(\App\Models\IncidentCorporationRequestModel::class);
        $request  = $requests->findForIncident($requestId, $incidentId)
            ?? throw new RuntimeException('La corporación no está agregada a este incidente.');

        if ($request['status'] !== 'draft') {
            throw new RuntimeException('Esta corporación ya tiene su despacho creado: cancélalo desde su pestaña.');
        }

        $requests->deleteRequest($requestId);

        service('audit')->deleted('incident_corporation_requests', $requestId, [
            'incident_id'    => $incidentId,
            'corporation_id' => (int) $request['corporation_id'],
            'created_by'     => $userId,
        ]);
    }

    /**
     * Supervisor: quien tiene el permiso incidents.supervise puede editar cualquier incidente en cualquier estado.
     */
    private function canSupervise(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can('incidents.supervise');
    }

    /**
     * Supervisor: edita un incidente base en cualquier estado (no cancelado), sin cambiar el tipo, el estado,
     * la hora de captura ni los hijos de despacho. Los datos de la captura se guardan igual que al terminarla.
     *
     * @param array<string, mixed> $input
     */
    public function superviseSave(int $id, array $input, int $userId): void
    {
        $model  = model(IncidentModel::class);
        $before = $model->find($id) ?? throw new RuntimeException('Incidente no encontrado.');

        if ($before['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se edita un folio cancelado.');
        }

        // El tipo no cambia: se toma el del incidente.
        $input['incident_type_id'] = (int) $before['incident_type_id'];
        $this->validate($input);

        $data = [
            'incident_subtype_id' => $input['incident_subtype_id'],
            'priority'            => $input['priority'],
            'reception_mode_id'   => $input['reception_mode_id'],
            'relevant'            => $input['relevant'] ? 1 : 0,
            'reviewed'            => $input['reviewed'] ? 1 : 0,
            'happening'           => $input['happening'] ? 1 : 0,
            'actual_at'           => ($input['actual_at'] ?? null) !== null ? region_to_utc((string) $input['actual_at']) : null,
            'updated_by'          => $userId,
        ];

        $data += $this->locationData(is_array($input['location'] ?? null) ? $input['location'] : []);
        $data += $this->reporterData(is_array($input['reporter'] ?? null) ? $input['reporter'] : []);

        $model->update($id, $data);

        service('audit')->updated('incidents', $id, array_intersect_key($before, $data), $data);
    }

    /**
     * Un hijo de despacho solo recibe Avisos y Notas de su despachador asignado, mientras esté Activo.
     */
    private function guardDispatchWrite(?int $dispatchId, int $userId): void
    {
        if ($dispatchId === null || $this->canSupervise()) {
            return;
        }

        $row = model(\App\Models\IncidentDispatchModel::class)->find($dispatchId);

        if ($row === null || $row['status'] !== IncidentModel::STATUS_ACTIVE || (int) $row['assigned_to'] !== $userId) {
            throw new RuntimeException('Solo el despachador asignado puede agregar información a este despacho.');
        }
    }

    /**
     * Cancela un hijo de despacho (Pendiente o Activo) con su motivo de cancelación. Solo afecta a ese hijo.
     */
    public function cancelDispatch(int $dispatchId, int $reasonId, int $userId): void
    {
        $dispatches = model(\App\Models\IncidentDispatchModel::class);
        $row        = $dispatches->find($dispatchId) ?? throw new RuntimeException('Despacho no encontrado.');

        if (! in_array($row['status'], [IncidentModel::STATUS_PENDING, IncidentModel::STATUS_ACTIVE], true)) {
            throw new RuntimeException('Este despacho ya no se puede cancelar.');
        }

        if ($reasonId <= 0 || ! \App\Models\CatalogModel::forTable('cancel_reasons')->exists($reasonId)) {
            throw new InvalidArgumentException('Elige el motivo de cancelación.');
        }

        $now = date('Y-m-d H:i:s');
        $dispatches->updateById($dispatchId, [
            'status'           => IncidentModel::STATUS_CANCELLED,
            'cancel_reason_id' => $reasonId,
            'cancelled_at'     => $now,
            'cancelled_by'     => $userId,
            'updated_at'       => $now,
        ]);

        service('audit')->updated('incident_dispatches', $dispatchId, ['status' => $row['status']], [
            'status'           => IncidentModel::STATUS_CANCELLED,
            'cancel_reason_id' => $reasonId,
        ]);
    }

    /**
     * Cierra un hijo de despacho Activo con su motivo de cierre. Solo lo hace su despachador asignado.
     */
    public function closeDispatch(int $dispatchId, int $reasonId, int $userId): void
    {
        $dispatches = model(\App\Models\IncidentDispatchModel::class);
        $row        = $dispatches->find($dispatchId) ?? throw new RuntimeException('Despacho no encontrado.');

        if ($row['status'] !== IncidentModel::STATUS_ACTIVE || (int) $row['assigned_to'] !== $userId) {
            throw new RuntimeException('Solo el despachador asignado puede cerrar este despacho.');
        }

        if ($reasonId <= 0 || ! \App\Models\CatalogModel::forTable('close_reasons')->exists($reasonId)) {
            throw new InvalidArgumentException('Elige el motivo de cierre.');
        }

        $now = date('Y-m-d H:i:s');
        $dispatches->updateById($dispatchId, [
            'status'          => IncidentModel::STATUS_CLOSED,
            'close_reason_id' => $reasonId,
            'closed_at'       => $now,
            'closed_by'       => $userId,
            'updated_at'      => $now,
        ]);

        service('audit')->updated('incident_dispatches', $dispatchId, ['status' => IncidentModel::STATUS_ACTIVE], [
            'status'          => IncidentModel::STATUS_CLOSED,
            'close_reason_id' => $reasonId,
        ]);
    }

    /**
     * Asigna una unidad a un hijo de despacho (solo su despachador asignado, mientras esté Activo).
     * Inicio y fin se escriben en la zona de la región; el fin es opcional (vacío = aún no se sabe cuándo se libera).
     * No se asigna una unidad que tenga otra asignación sin liberar en ese periodo.
     */
    public function assignUnit(int $dispatchId, int $unitId, string $startsAt, string $endsAt, int $userId): int
    {
        $dispatch = model(\App\Models\IncidentDispatchModel::class)->find($dispatchId)
            ?? throw new RuntimeException('Despacho no encontrado.');

        if (! $this->canSupervise() && ($dispatch['status'] !== IncidentModel::STATUS_ACTIVE || (int) $dispatch['assigned_to'] !== $userId)) {
            throw new RuntimeException('Solo el despachador asignado puede asignar unidades a este despacho.');
        }

        $unit = model(\App\Models\UnitModel::class)->find($unitId)
            ?? throw new InvalidArgumentException('La unidad no existe en el catálogo.');

        // Una unidad solo atiende incidentes de su propia corporación: el hijo de despacho es de una corporación.
        if ((int) $unit['corporation_id'] !== (int) $dispatch['corporation_id']) {
            throw new InvalidArgumentException('La unidad pertenece a otra corporación: solo puede asignarse a un despacho de su corporación.');
        }

        $start = $this->localToUtc($startsAt, 'Inicio de la asignación');
        $end   = trim($endsAt) === '' ? null : $this->localToUtc($endsAt, 'Fin de la asignación');

        if ($end !== null && $end <= $start) {
            throw new InvalidArgumentException('El fin de la asignación debe ser posterior al inicio.');
        }

        $assignments = model(\App\Models\DispatchUnitAssignmentModel::class);

        // Conflicto: otra asignación de la unidad que se cruce con este periodo (sin fin = hasta liberarla).
        if ($assignments->overlapping($unitId, $start, $end)) {
            throw new InvalidArgumentException('La unidad ya está asignada en ese periodo. Libérala antes para asignarla de nuevo.');
        }

        $id = $assignments->insertAssignment([
            'dispatch_id' => $dispatchId,
            'unit_id'     => $unitId,
            'started_at'  => $start,
            'ends_at'     => $end,
            'created_by'  => $userId,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        service('audit')->created('dispatch_unit_assignments', $id, ['dispatch_id' => $dispatchId, 'unit_id' => $unitId, 'started_at' => $start, 'ends_at' => $end]);

        return $id;
    }

    /**
     * Libera una unidad asignada: fija el fin en este momento. El registro se conserva.
     */
    public function releaseUnit(int $dispatchId, int $assignmentId, int $userId): void
    {
        $dispatch = model(\App\Models\IncidentDispatchModel::class)->find($dispatchId)
            ?? throw new RuntimeException('Despacho no encontrado.');

        if (! $this->canSupervise() && ($dispatch['status'] !== IncidentModel::STATUS_ACTIVE || (int) $dispatch['assigned_to'] !== $userId)) {
            throw new RuntimeException('Solo el despachador asignado puede liberar unidades de este despacho.');
        }

        $assignments = model(\App\Models\DispatchUnitAssignmentModel::class);
        $assignment  = $assignments->findForDispatch($assignmentId, $dispatchId)
            ?? throw new RuntimeException('Asignación no encontrada.');

        $now = gmdate('Y-m-d H:i:s');

        if ($assignment['ends_at'] !== null && $assignment['ends_at'] <= $now) {
            throw new RuntimeException('Esta unidad ya está liberada.');
        }

        $assignments->endAssignment($assignmentId, $now);

        service('audit')->updated('dispatch_unit_assignments', $assignmentId, ['ends_at' => $assignment['ends_at']], ['ends_at' => $now]);
    }

    /**
     * Agrega una nota a una asignación de unidad de un hijo de despacho.
     */
    public function addUnitAssignmentNote(int $dispatchId, int $assignmentId, string $note, int $userId): void
    {
        $this->guardDispatchWrite($dispatchId, $userId);

        $note = trim($note);

        if ($note === '' || mb_strlen($note) > 2000) {
            throw new InvalidArgumentException('La nota es obligatoria (máximo 2000 caracteres).');
        }

        if (model(\App\Models\DispatchUnitAssignmentModel::class)->findForDispatch($assignmentId, $dispatchId) === null) {
            throw new RuntimeException('Asignación no encontrada.');
        }

        $id = model(\App\Models\DispatchUnitAssignmentNoteModel::class)->insertNote([
            'assignment_id' => $assignmentId,
            'note'          => $note,
            'created_by'    => $userId,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        service('audit')->created('dispatch_unit_assignment_notes', $id, ['assignment_id' => $assignmentId]);
    }

    /**
     * Fecha y hora escritas en la zona de la región, en UTC para guardarlas.
     */
    private function localToUtc(string $value, string $label): string
    {
        $value = str_replace('T', ' ', trim($value));

        if (strlen($value) === 16) {
            $value .= ':00';
        }

        try {
            return region_to_utc($value);
        } catch (\Exception $e) {
            throw new InvalidArgumentException("{$label}: la fecha y hora no son válidas.");
        }
    }

    /**
     * Toma un hijo de despacho Pendiente: pasa a Activo y queda asignado a quien lo toma (condición atómica).
     */
    public function takeDispatch(int $dispatchId, int $userId): void
    {
        $now = date('Y-m-d H:i:s');

        // Condición atómica: solo se toma si sigue Pendiente.
        $changed = model(\App\Models\IncidentDispatchModel::class)->claimPending($dispatchId, [
            'status'      => IncidentModel::STATUS_ACTIVE,
            'assigned_to' => $userId,
            'assigned_at' => $now,
            'updated_at'  => $now,
        ]);

        if ($changed === 0) {
            throw new RuntimeException('Este despacho ya no está pendiente: otro despachador lo tomó o cambió de estado.');
        }

        service('audit')->updated('incident_dispatches', $dispatchId, ['status' => IncidentModel::STATUS_PENDING], [
            'status'      => IncidentModel::STATUS_ACTIVE,
            'assigned_to' => $userId,
        ]);
    }

    /**
     * Guarda Corporación y Avisos de un hijo de despacho, por su despachador asignado.
     *
     * @param array<string, mixed> $input
     */
    public function saveDispatchChild(int $dispatchId, array $input, int $userId): void
    {
        $before = model(\App\Models\IncidentDispatchModel::class)->find($dispatchId)
            ?? throw new RuntimeException('Despacho no encontrado.');

        if (! $this->canSupervise() && ($before['status'] !== IncidentModel::STATUS_ACTIVE || (int) $before['assigned_to'] !== $userId)) {
            throw new RuntimeException('Solo el despachador asignado puede guardar este despacho.');
        }

        $data = [];

        $catalogs = [
            'service_id' => ['incident_services', 'Servicio'],
            'zone_id'    => ['zones', 'Zona'],
            'subzone_id' => ['subzones', 'Subzona'],
            'zc_id'      => ['zc_codes', 'ZC'],
        ];

        foreach ($catalogs as $field => [$table, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (! ctype_digit($value) || ! \App\Models\CatalogModel::forTable($table)->exists((int) $value)) {
                throw new InvalidArgumentException("{$label}: elige una opción del catálogo.");
            }

            $data[$field] = (int) $value;
        }

        $notice = trim((string) ($input['corporation_notice'] ?? ''));

        if (mb_strlen($notice) > 255) {
            throw new InvalidArgumentException('Notificación de servicio a corporación: máximo 255 caracteres.');
        }

        $data['corporation_notice'] = $notice === '' ? null : $notice;
        $data['patrol_flag']        = ($input['patrol_flag'] ?? false) ? 1 : 0;
        $data['notice_flag']        = ($input['notice_flag'] ?? false) ? 1 : 0;
        $data['dl_flag']            = ($input['dl_flag'] ?? false) ? 1 : 0;
        $data['cameras_flag']       = ($input['cameras_flag'] ?? false) ? 1 : 0;
        $data['updated_at']         = date('Y-m-d H:i:s');

        model(\App\Models\IncidentDispatchModel::class)->updateById($dispatchId, $data);

        service('audit')->updated('incident_dispatches', $dispatchId, array_intersect_key($before, $data), $data);
    }

    /**
     * Toma la asignación de un incidente Pendiente: pasa a Activo y queda asignado a quien lo toma.
     * La condición se comprueba en la misma consulta de actualización, así dos despachadores no lo toman a la vez.
     */
    public function takeAssignment(int $incidentId, int $userId): void
    {
        if (model(\App\Models\IncidentDispatchModel::class)->existsForBase($incidentId)) {
            throw new RuntimeException('Este incidente tiene despachos por corporación: toma el despacho de tu corporación.');
        }

        $now = date('Y-m-d H:i:s');

        // Condición atómica: el UPDATE solo cambia el incidente si sigue Pendiente.
        $changed = model(IncidentModel::class)->updateIfStatus($incidentId, IncidentModel::STATUS_PENDING, [
            'status'      => IncidentModel::STATUS_ACTIVE,
            'assigned_to' => $userId,
            'assigned_at' => $now,
            'updated_by'  => $userId,
            'updated_at'  => $now,
        ]);

        if ($changed === 0) {
            throw new RuntimeException('Este incidente ya no está pendiente: otro despachador lo tomó o cambió de estado.');
        }

        service('audit')->updated('incidents', $incidentId, ['status' => IncidentModel::STATUS_PENDING], [
            'status'      => IncidentModel::STATUS_ACTIVE,
            'assigned_to' => $userId,
        ]);
    }

    /**
     * Guarda las secciones que puede modificar el despachador asignado: Corporación y Avisos.
     *
     * @param array<string, mixed> $input
     */
    public function saveDispatch(int $incidentId, array $input, int $userId): void
    {
        $model  = model(IncidentModel::class);
        $before = $model->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');

        if ($before['status'] !== IncidentModel::STATUS_ACTIVE || (int) $before['assigned_to'] !== $userId) {
            throw new RuntimeException('Solo el despachador asignado puede guardar este incidente.');
        }

        $data = [];

        $corporationId = trim((string) ($input['corporation_id'] ?? ''));

        if ($corporationId !== '') {
            if (! ctype_digit($corporationId) || model(\App\Models\CorporationModel::class)->find((int) $corporationId) === null) {
                throw new InvalidArgumentException('La corporación no existe.');
            }

            $data['corporation_id'] = (int) $corporationId;
        } else {
            $data['corporation_id'] = null;
        }

        $catalogs = [
            'service_id' => ['incident_services', 'Servicio'],
            'zone_id'    => ['zones', 'Zona'],
            'subzone_id' => ['subzones', 'Subzona'],
            'zc_id'      => ['zc_codes', 'ZC'],
        ];

        foreach ($catalogs as $field => [$table, $label]) {
            $value = trim((string) ($input[$field] ?? ''));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (! ctype_digit($value) || ! \App\Models\CatalogModel::forTable($table)->exists((int) $value)) {
                throw new InvalidArgumentException("{$label}: elige una opción del catálogo.");
            }

            $data[$field] = (int) $value;
        }

        $notice = trim((string) ($input['corporation_notice'] ?? ''));

        if (mb_strlen($notice) > 255) {
            throw new InvalidArgumentException('Notificación de servicio a corporación: máximo 255 caracteres.');
        }

        $data['corporation_notice'] = $notice === '' ? null : $notice;
        $data['patrol_flag']        = ($input['patrol_flag'] ?? false) ? 1 : 0;
        $data['notice_flag']        = ($input['notice_flag'] ?? false) ? 1 : 0;
        $data['dl_flag']            = ($input['dl_flag'] ?? false) ? 1 : 0;
        $data['cameras_flag']       = ($input['cameras_flag'] ?? false) ? 1 : 0;
        $data['updated_by']         = $userId;

        $model->update($incidentId, $data);

        service('audit')->updated('incidents', $incidentId, array_intersect_key($before, $data), $data);
    }

    /**
     * Agrega una nota al incidente. No se pueden agregar notas a un folio cancelado.
     *
     * @return array{id: int, created_at: string}
     */
    public function addNote(int $incidentId, string $note, int $userId, ?int $dispatchId = null): array
    {
        $incident = model(IncidentModel::class)->find($incidentId) ?? throw new RuntimeException('Incidente no encontrado.');
        $this->guardDispatchWrite($dispatchId, $userId);

        if ($incident['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('No se pueden agregar notas a un folio cancelado.');
        }

        $note = trim($note);

        if ($note === '') {
            throw new InvalidArgumentException('Escribe la nota antes de guardarla.');
        }

        if (mb_strlen($note) > 2000) {
            throw new InvalidArgumentException('La nota no puede pasar de 2000 caracteres.');
        }

        $model     = model(\App\Models\IncidentNoteModel::class);
        $createdAt = date('Y-m-d H:i:s');

        $model->insert([
            'incident_id' => $incidentId,
            'dispatch_id' => $dispatchId,
            'note'        => $note,
            'created_by'  => $userId,
            'created_at'  => $createdAt,
        ]);

        $id = (int) $model->getInsertID();

        service('audit')->created('incident_notes', $id, ['incident_id' => $incidentId, 'note' => $note]);

        return ['id' => $id, 'created_at' => $createdAt];
    }

    public function cancel(int $id, string $reason, int $userId): void
    {
        $model  = model(IncidentModel::class);
        $before = $model->find($id) ?? throw new RuntimeException('Incidente no encontrado.');

        if ($before['status'] === IncidentModel::STATUS_CANCELLED) {
            throw new RuntimeException('Este folio ya está cancelado.');
        }

        $reason = trim($reason);

        if ($reason === '' || mb_strlen($reason) > 255) {
            throw new InvalidArgumentException('Escribe el motivo de la cancelación (máximo 255 caracteres).');
        }

        $data = [
            'status'        => IncidentModel::STATUS_CANCELLED,
            'cancel_reason' => $reason,
            'cancelled_at'  => date('Y-m-d H:i:s'),
            'cancelled_by'  => $userId,
            'updated_by'    => $userId,
        ];

        $model->update($id, $data);

        service('audit')->updated('incidents', $id, $before, $data);
    }

    /**
     * Sección Ubicación: textos opcionales (vacío = null) y coordenadas validadas.
     *
     * @param array<string, mixed> $location
     *
     * @return array<string, string|null>
     *
     * @throws InvalidArgumentException
     */
    private function locationData(array $location): array
    {
        $texts = [
            'location'      => [255, 'Ubicación'],
            'cross_streets' => [255, 'Entre calles'],
            'municipality'  => [120, 'Municipio'],
            'neighborhood'  => [120, 'Colonia'],
            'locality'      => [120, 'Localidad'],
            'state'         => [120, 'Entidad'],
            'reference'     => [255, 'Referencia'],
        ];

        $data = [];

        foreach ($texts as $field => [$max, $label]) {
            $value = trim((string) ($location[$field] ?? ''));

            if (mb_strlen($value) > $max) {
                throw new InvalidArgumentException("{$label}: máximo {$max} caracteres.");
            }

            $data[$field] = $value === '' ? null : $value;
        }

        $coordinates = [
            'latitude'  => [90, 'La latitud debe estar entre -90 y 90.'],
            'longitude' => [180, 'La longitud debe estar entre -180 y 180.'],
        ];

        foreach ($coordinates as $field => [$limit, $message]) {
            $value = trim((string) ($location[$field] ?? ''));

            if ($value === '') {
                $data[$field] = null;

                continue;
            }

            if (! is_numeric($value) || abs((float) $value) > $limit) {
                throw new InvalidArgumentException($message);
            }

            $data[$field] = number_format((float) $value, 7, '.', '');
        }

        return $data;
    }

    public const REPORTER_SEXES = ['Masculino', 'Femenino', 'No especificado'];

    /**
     * Sección Persona reportante: textos con su longitud máxima, sexo de la lista y edad entera de 0 a 120.
     *
     * @param array<string, mixed> $reporter
     *
     * @return array<string, mixed>
     */
    private function reporterData(array $reporter): array
    {
        $texts = [
            'reporter_first_name'       => [120, 'Nombre'],
            'reporter_second_name'      => [120, 'Segundo nombre'],
            'reporter_paternal_surname' => [120, 'Apellido paterno'],
            'reporter_maternal_surname' => [120, 'Apellido materno'],
            'reporter_phone'            => [20, 'Teléfono'],
            'reporter_contact_phone'    => [20, 'Teléfono de contacto'],
            'reporter_address'          => [255, 'Domicilio'],
            'reporter_city'             => [120, 'Ciudad'],
            'reporter_municipality'     => [120, 'Municipio'],
            'reporter_state'            => [120, 'Entidad'],
            'reporter_postal_code'      => [10, 'Código postal'],
            'reporter_country'          => [80, 'País'],
            'reporter_nationality'      => [80, 'Nacionalidad'],
        ];

        $data = [];

        foreach ($texts as $field => [$max, $label]) {
            $value = trim((string) ($reporter[$field] ?? ''));

            if (mb_strlen($value) > $max) {
                throw new InvalidArgumentException("{$label}: máximo {$max} caracteres.");
            }

            $data[$field] = $value === '' ? null : $value;
        }

        $sex = trim((string) ($reporter['reporter_sex'] ?? ''));

        if ($sex !== '' && ! in_array($sex, self::REPORTER_SEXES, true)) {
            throw new InvalidArgumentException('Sexo: elige una opción de la lista.');
        }

        $data['reporter_sex'] = $sex === '' ? null : $sex;

        $age = trim((string) ($reporter['reporter_age'] ?? ''));

        if ($age !== '' && (! ctype_digit($age) || (int) $age > 120)) {
            throw new InvalidArgumentException('Edad: debe ser un número entero entre 0 y 120.');
        }

        $data['reporter_age'] = $age === '' ? null : (int) $age;

        return $data;
    }

    /**
     * Atomically increments the counter of the year and returns the new value.
     * Must run inside a transaction.
     */
    private function nextSequence(string $yearKey): int
    {
        return model(\App\Models\IncidentCounterModel::class)->nextSequence($yearKey);
    }

    /**
     * @param array{called_time: ?string, incident_type_id: ?int, incident_subtype_id: ?int, priority: ?int, relevant: bool, reviewed: bool} $input
     *
     * @throws InvalidArgumentException
     */
    private function validate(array $input): void
    {
        // Fecha y hora real: opcional, pero si se indica debe ser válida.
        if (($input['actual_at'] ?? null) !== null && strtotime((string) $input['actual_at']) === false) {
            throw new InvalidArgumentException('La fecha y hora real no es válida.');
        }

        if ($input['incident_type_id'] === null || model(IncidentTypeModel::class)->find($input['incident_type_id']) === null) {
            throw new InvalidArgumentException('Selecciona un tipo de incidente.');
        }

        if ($input['reception_mode_id'] === null || model(ReceptionModeModel::class)->find($input['reception_mode_id']) === null) {
            throw new InvalidArgumentException('Selecciona un modo de recepción.');
        }

        if (! in_array($input['priority'], [1, 2, 3], true)) {
            throw new InvalidArgumentException('Selecciona una prioridad (1, 2 o 3).');
        }

        if ($input['incident_subtype_id'] !== null) {
            $subtype = model(IncidentSubtypeModel::class)->find($input['incident_subtype_id']);

            if ($subtype === null || (int) $subtype['incident_type_id'] !== $input['incident_type_id']) {
                throw new InvalidArgumentException('El subtipo no pertenece al tipo de incidente seleccionado.');
            }
        }
    }
}
