<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Libraries\IncidentRef;
use App\Models\IncidentModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Detenidos de un incidente (formulario del modal y tabla).
 */
class Detainees extends BaseController
{
    private const FIELDS = [
        'first_name', 'paternal_surname', 'maternal_surname', 'unit_id', 'officer_id', 'occurred_at', 'sex',
        'birth_date', 'marital_status_id', 'phone', 'alias', 'schooling_id', 'occupation_id', 'ine', 'curp',
        'tattoo_location', 'tattoo_description', 'scar_location', 'scar_description',
        'detention_address', 'detention_place_info', 'detention_colony', 'detention_municipality',
        'origin_country_id', 'origin_state', 'origin_municipality', 'origin_city', 'origin_street',
        'origin_ext_number', 'origin_int_number', 'contact_name', 'contact_phone', 'contact_relationship',
    ];

    private const FLAGS = ['lgbt_flag', 'contact_provided_flag'];

    /**
     * Guarda un detenido del incidente (POST incidentes/(id)/detenidos).
     */
    public function add(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $input = array_combine(self::FIELDS, array_map(
            fn (string $name): string => (string) $this->request->getPost($name),
            self::FIELDS,
        ));

        foreach (self::FLAGS as $flag) {
            $input[$flag] = $this->request->getPost($flag) !== null ? '1' : '';
        }

        try {
            service('incidentService')->addDetainee($ref['base'], $input, (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    /**
     * Detenidos del incidente para la tabla del modal (GET incidentes/(id)/detenidos).
     */
    public function list(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $rows = model(\App\Models\DetainedModel::class)->listVisible($ref['base'], $ref['dispatch']);

        return $this->response->setJSON(array_map(static function (array $row): array {
            $name = trim(implode(' ', array_filter([$row['first_name'], $row['paternal_surname'], $row['maternal_surname']])));

            return [
                'id'       => (int) $row['id'],
                'name'     => $name !== '' ? $name : '—',
                'unit'     => $row['unit_code'] ?? '—',
                'officer'  => $row['officer_name'] !== null ? $row['officer_name'] . ' · ' . $row['officer_charge'] : '—',
                'date'     => region_datetime((string) $row['occurred_at'], 'd/m/Y H:i'),
                'age'      => $row['age'] !== null ? (int) $row['age'] : '—',
                'sex'      => $row['sex'] ?? '—',
            ];
        }, $rows));
    }

    /**
     * Valores de un detenido para editarlo (GET incidentes/(id)/<sección>/(registro)).
     */
    public function show(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $row    = service('incidentService')->visibleRecord(\App\Models\DetainedModel::class, $recordId, $ref['base'], $ref['dispatch']);
        $values = array_intersect_key($row, array_flip(self::FIELDS));

            $values['occurred_at'] = $row['occurred_at'] !== null ? region_datetime((string) $row['occurred_at'], 'Y-m-d\TH:i') : '';

        return $this->response->setJSON($values);
    }

    /**
     * Cambia un detenido (POST incidentes/(id)/<sección>/(registro)/editar).
     */
    public function update(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->updateDetained($recordId, $ref['base'], array_combine(self::FIELDS, array_map(
                fn (string $name): string => (string) $this->request->getPost($name),
                self::FIELDS,
            )), (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    /**
     * Elimina un detenido (POST incidentes/(id)/<sección>/(registro)/eliminar).
     */
    public function delete(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->deleteDetained($recordId, $ref['base'], (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    private function count(int $id, ?int $dispatch = null): int
    {
        return model(\App\Models\DetainedModel::class)->countVisible($id, $dispatch);
    }

    /**
     * @return array<string, mixed>
     */
    private function findIncident(int $id): array
    {
        $incident = model(IncidentModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $ownService = EmergencyScope::ownServiceId();

        if ($ownService !== null && (int) $incident['emergency_service_id'] !== $ownService) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $incident;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function json(array $data, int $status = 200): ResponseInterface
    {
        $data['csrf'] = ['name' => csrf_token(), 'hash' => csrf_hash()];

        return $this->response->setStatusCode($status)->setJSON($data);
    }
}
