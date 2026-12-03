<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Libraries\IncidentRef;
use App\Models\IncidentModel;
use App\Models\InjuredModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Heridos de un incidente (formulario del modal y tabla).
 */
class Injured extends BaseController
{
    private const FIELDS = [
        'cause_id', 'description', 'unit', 'base',
        'injured_first_name', 'injured_paternal_surname', 'injured_maternal_surname', 'injured_address',
        'doctor_first_name', 'doctor_paternal_surname', 'doctor_maternal_surname',
        'paramedic_first_name', 'paramedic_paternal_surname', 'paramedic_maternal_surname',
        'person_type_id', 'custody_id', 'weapon_id', 'age', 'role_id', 'injury_id', 'illness_id',
        'transfer', 'report', 'sex', 'transfer_started_at', 'hospital_arrival_at', 'transfer_reason',
    ];

    private const FLAGS = ['result_flag', 'death_flag', 'drugs_flag', 'alcohol_flag'];

    /**
     * Guarda un herido del incidente (POST incidentes/(id)/heridos).
     */
    public function add(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $input = array_combine(self::FIELDS, array_map(
            fn (string $name): string => (string) $this->request->getPost($name),
            self::FIELDS,
        ));

        // Las casillas sin marcar no se envían: se toman como no marcadas.
        foreach (self::FLAGS as $flag) {
            $input[$flag] = $this->request->getPost($flag) !== null ? '1' : '';
        }

        try {
            service('incidentService')->addInjured($ref['base'], $input, (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch']), 'deceased' => $this->deceasedCount($id)]);
    }

    /**
     * Heridos del incidente para la tabla del modal (GET incidentes/(id)/heridos).
     */
    public function list(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $rows = model(\App\Models\InjuredModel::class)->listVisible($ref['base'], $ref['dispatch']);

        return $this->response->setJSON(array_map(static function (array $row): array {
            $name = trim(implode(' ', array_filter([
                $row['injured_first_name'], $row['injured_paternal_surname'], $row['injured_maternal_surname'],
            ])));

            return [
                'id'      => (int) $row['id'],
                'cause'   => $row['cause'] ?? '—',
                'name'    => $name !== '' ? $name : '—',
                'age'     => $row['age'] !== null ? (int) $row['age'] : '—',
                'sex'     => $row['sex'] ?? '—',
                'injury'  => $row['injury'] ?? '—',
                'death'   => (int) $row['death_flag'] === 1 ? 'Sí' : 'No',
                'date'    => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
            ];
        }, $rows));
    }

    /**
     * Valores de un herido para editarlo (GET incidentes/(id)/<sección>/(registro)).
     */
    public function show(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $row    = service('incidentService')->visibleRecord(\App\Models\InjuredModel::class, $recordId, $ref['base'], $ref['dispatch']);
        $values = array_intersect_key($row, array_flip(self::FIELDS));

            $values['transfer_started_at'] = $row['transfer_started_at'] !== null ? region_datetime((string) $row['transfer_started_at'], 'Y-m-d\TH:i') : '';
            $values['hospital_arrival_at'] = $row['hospital_arrival_at'] !== null ? region_datetime((string) $row['hospital_arrival_at'], 'Y-m-d\TH:i') : '';

        return $this->response->setJSON($values);
    }

    /**
     * Cambia un herido (POST incidentes/(id)/<sección>/(registro)/editar).
     */
    public function update(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->updateInjured($recordId, $ref['base'], array_combine(self::FIELDS, array_map(
                fn (string $name): string => (string) $this->request->getPost($name),
                self::FIELDS,
            )), (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    /**
     * Elimina un herido (POST incidentes/(id)/<sección>/(registro)/eliminar).
     */
    public function delete(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->deleteInjured($recordId, $ref['base'], (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    private function count(int $id, ?int $dispatch = null): int
    {
        return model(\App\Models\InjuredModel::class)->countVisible($id, $dispatch);
    }

    /**
     * Heridos del incidente marcados con "Muerte": son los fallecidos del incidente.
     */
    public static function deceasedCount(int $id): int
    {
        return model(InjuredModel::class)->where('incident_id', $id)->where('death_flag', 1)->countAllResults();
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
