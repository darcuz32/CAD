<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Libraries\IncidentRef;
use App\Models\IncidentModel;
use App\Models\VehicleModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Vehículos de un incidente (formulario del modal y tabla).
 */
class Vehicles extends BaseController
{
    private const FIELDS = [
        'plate', 'plate_state', 'vehicle_type', 'brand', 'model', 'year', 'color', 'serial_number', 'physical_description',
    ];

    /**
     * Guarda un vehículo del incidente (POST incidentes/(id)/vehiculos).
     */
    public function add(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $input = array_combine(self::FIELDS, array_map(
            fn (string $name): string => (string) $this->request->getPost($name),
            self::FIELDS,
        ));

        try {
            service('incidentService')->addVehicle($ref['base'], $input, (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    /**
     * Vehículos del incidente para la tabla del modal (GET incidentes/(id)/vehiculos).
     */
    public function list(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $rows = model(VehicleModel::class)
            ->where('incident_id', $ref['base'])
            ->groupStart()->where('dispatch_id', null)->orWhere('dispatch_id', $ref['dispatch'])->groupEnd()
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $or = static fn (?string $value): string => $value !== null && $value !== '' ? $value : '—';

        return $this->response->setJSON(array_map(static fn (array $row): array => [
            'id'      => (int) $row['id'],
            'plate'   => $or($row['plate']),
            'state'   => $or($row['plate_state']),
            'vehicle' => trim(implode(' ', array_filter([$row['brand'], $row['model'], $row['year']]))) ?: '—',
            'color'   => $or($row['color']),
            'type'    => $or($row['vehicle_type']),
            'date'    => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
        ], $rows));
    }

    private function count(int $id, ?int $dispatch = null): int
    {
        return model(VehicleModel::class)->where('incident_id', $id)
            ->groupStart()->where('dispatch_id', null)->orWhere('dispatch_id', $dispatch)->groupEnd()->countAllResults();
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
