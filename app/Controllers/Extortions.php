<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Libraries\IncidentRef;
use App\Models\ExtortionModel;
use App\Models\IncidentModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Extorsiones de un incidente (formulario del modal y tabla).
 */
class Extortions extends BaseController
{
    private const FIELDS = [
        'occurred_at', 'phone_number', 'phone_type_id', 'contact_means_id', 'contact_other',
        'extortion_type_id', 'extortion_other', 'identity_id', 'identity_other', 'criminal_group',
        'delivered_good_id', 'goods_value', 'bank', 'account_number', 'complainant', 'age', 'sex',
        'state', 'municipality', 'narrative',
    ];

    /**
     * Guarda una extorsión del incidente (POST incidentes/(id)/extorsiones).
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
            service('incidentService')->addExtortion($ref['base'], $input, (int) auth()->id(), $ref['dispatch']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($ref['base'], $ref['dispatch'])]);
    }

    /**
     * Extorsiones del incidente para la tabla del modal (GET incidentes/(id)/extorsiones).
     */
    public function list(string $id): ResponseInterface
    {
        $ref = IncidentRef::parse($id);
        $this->findIncident($ref['base']);

        $rows = model(\App\Models\ExtortionModel::class)->listVisible($ref['base'], $ref['dispatch']);

        $or = static fn (?string ...$values): string => (string) (array_values(array_filter($values, static fn ($v) => $v !== null && $v !== ''))[0] ?? '—');

        return $this->response->setJSON(array_map(static fn (array $row): array => [
            'id'          => (int) $row['id'],
            'date'        => region_datetime((string) $row['occurred_at'], 'd/m/Y H:i'),
            'phone'       => $or($row['phone_number']),
            'phone_type'  => $or($row['phone_type']),
            'contact'     => $or($row['contact_means'], $row['contact_other']),
            'extortion'   => $or($row['extortion_type'], $row['extortion_other']),
            'identity'    => $or($row['identity']),
            'goods'       => $or($row['delivered_good']),
            'value'       => $row['goods_value'] !== null ? '$' . number_format((float) $row['goods_value'], 2) : '—',
            'complainant' => $or($row['complainant']),
            'municipality' => $or($row['municipality']),
        ], $rows));
    }

    private function count(int $id, ?int $dispatch = null): int
    {
        return model(\App\Models\ExtortionModel::class)->countVisible($id, $dispatch);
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
