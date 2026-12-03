<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Libraries\IncidentRef;
use App\Models\CatalogModel;
use App\Models\IncidentModel;
use App\Models\StolenVehicleModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Vehículos robados de un incidente (formulario del modal y tabla).
 */
class StolenVehicles extends BaseController
{
    private const FIELDS = [
        'plate', 'plate_state_id', 'vehicle_type_id', 'brand_id', 'model', 'year', 'color', 'serial_number', 'physical_description',
        'last_seen', 'stolen_with_violence',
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
            service('incidentService')->addStolenVehicle($ref['base'], $input, (int) auth()->id(), $ref['dispatch']);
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

        $rows = model(StolenVehicleModel::class)
            ->where('incident_id', $ref['base'])
            ->groupStart()->where('dispatch_id', null)->orWhere('dispatch_id', $ref['dispatch'])->groupEnd()
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $or = static fn (?string $value): string => $value !== null && $value !== '' ? $value : '—';

        // Nombre del catálogo; si el registro es anterior a los catálogos, se usa el texto guardado.
        $names = [];
        $name  = static function (string $table, ?int $id, ?string $text) use (&$names): ?string {
            if ($id !== null) {
                $names[$table][$id] ??= CatalogModel::forTable($table)->find($id)['name'] ?? null;

                return $names[$table][$id];
            }

            return $text;
        };

        return $this->response->setJSON(array_map(static function (array $row) use ($or, $name): array {
            $brand = $name('vehicle_brands', $row['brand_id'] !== null ? (int) $row['brand_id'] : null, $row['brand']);

            return [
                'id'      => (int) $row['id'],
                'plate'   => $or($row['plate']),
                'state'   => $or($name('vehicle_plate_states', $row['plate_state_id'] !== null ? (int) $row['plate_state_id'] : null, $row['plate_state'])),
                'vehicle' => trim(implode(' ', array_filter([$brand, $row['model'], $row['year']]))) ?: '—',
                'color'   => $or($row['color']),
                'type'    => $or($name('vehicle_types', $row['vehicle_type_id'] !== null ? (int) $row['vehicle_type_id'] : null, $row['vehicle_type'])),
                'last_seen' => $or($row['last_seen']),
                'violence'  => $row['stolen_with_violence'] ? 'Sí' : 'No',
                'date'    => region_datetime((string) $row['created_at'], 'd/m/Y H:i'),
            ];
        }, $rows));
    }

    /**
     * Valores de un vehículo para editarlo (GET incidentes/(id)/<sección>/(registro)).
     */
    public function show(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $row    = service('incidentService')->visibleRecord(\App\Models\StolenVehicleModel::class, $recordId, $ref['base'], $ref['dispatch']);
        $values = array_intersect_key($row, array_flip(self::FIELDS));


        return $this->response->setJSON($values);
    }

    /**
     * Cambia un vehículo (POST incidentes/(id)/<sección>/(registro)/editar).
     */
    public function update(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->updateStolenVehicle($recordId, $ref['base'], array_combine(self::FIELDS, array_map(
                fn (string $name): string => (string) $this->request->getPost($name),
                self::FIELDS,
            )), (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    /**
     * Elimina un vehículo (POST incidentes/(id)/<sección>/(registro)/eliminar).
     */
    public function delete(string $id, int $recordId): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        try {
            service('incidentService')->deleteStolenVehicle($recordId, $ref['base'], (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    private function count(int $id, ?int $dispatch = null): int
    {
        return model(StolenVehicleModel::class)->where('incident_id', $id)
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
