<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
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
    public function add(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $input = array_combine(self::FIELDS, array_map(
            fn (string $name): string => (string) $this->request->getPost($name),
            self::FIELDS,
        ));

        try {
            service('incidentService')->addExtortion($id, $input, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return $this->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        return $this->json(['ok' => true, 'count' => $this->count($id)]);
    }

    /**
     * Extorsiones del incidente para la tabla del modal (GET incidentes/(id)/extorsiones).
     */
    public function list(int $id): ResponseInterface
    {
        $this->findIncident($id);

        $rows = db_connect()->table('extortions e')
            ->select('e.id, e.occurred_at, e.phone_number, e.contact_other, e.extortion_other, e.complainant,
                e.municipality, e.goods_value, pt.name AS phone_type, cm.name AS contact_means,
                et.name AS extortion_type, ids.name AS identity, dg.name AS delivered_good', false)
            ->join('phone_types pt', 'pt.id = e.phone_type_id', 'left')
            ->join('contact_means cm', 'cm.id = e.contact_means_id', 'left')
            ->join('extortion_types et', 'et.id = e.extortion_type_id', 'left')
            ->join('identities ids', 'ids.id = e.identity_id', 'left')
            ->join('delivered_goods dg', 'dg.id = e.delivered_good_id', 'left')
            ->where('e.incident_id', $id)
            ->orderBy('e.occurred_at', 'ASC')
            ->orderBy('e.id', 'ASC')
            ->get()->getResultArray();

        $or = static fn (?string ...$values): string => (string) (array_values(array_filter($values, static fn ($v) => $v !== null && $v !== ''))[0] ?? '—');

        return $this->response->setJSON(array_map(static fn (array $row): array => [
            'id'        => (int) $row['id'],
            'date'      => region_datetime((string) $row['occurred_at'], 'd/m/Y H:i'),
            'phone'     => $or($row['phone_number']),
            'phone_type' => $or($row['phone_type']),
            'contact'   => $or($row['contact_means'], $row['contact_other']),
            'extortion' => $or($row['extortion_type'], $row['extortion_other']),
            'identity'  => $or($row['identity']),
            'goods'     => $or($row['delivered_good']),
            'value'     => $row['goods_value'] !== null ? '$' . number_format((float) $row['goods_value'], 2) : '—',
            'complainant' => $or($row['complainant']),
            'municipality' => $or($row['municipality']),
        ], $rows));
    }

    private function count(int $id): int
    {
        return model(ExtortionModel::class)->where('incident_id', $id)->countAllResults();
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
