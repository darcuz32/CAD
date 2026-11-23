<?php

namespace App\Controllers;

use App\Models\AttentionMatrixModel;
use App\Models\CorporationModel;
use App\Models\IncidentTypeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

class AttentionMatrix extends BaseController
{
    /**
     * Lista de tipos de incidente que tienen corporaciones asignadas (GET matriz-atencion).
     */
    public function index(): string
    {
        $user = auth()->user();

        $rows = db_connect()->table('attention_matrix m')
            ->select('m.incident_type_id, m.corporation_id, t.code AS type_code, t.name AS type_name, c.code AS corp_code, c.name AS corp_name')
            ->join('incident_types t', 't.id = m.incident_type_id')
            ->join('corporations c', 'c.id = m.corporation_id')
            ->orderBy('t.code', 'ASC')
            ->orderBy('c.code', 'ASC')
            ->get()->getResultArray();

        $groups       = [];
        $corporations = [];

        foreach ($rows as $row) {
            $typeId = (int) $row['incident_type_id'];
            $corpId = (int) $row['corporation_id'];

            $groups[$typeId] ??= ['id' => $typeId, 'code' => $row['type_code'], 'name' => $row['type_name'], 'corporations' => [], 'corporationIds' => []];
            $groups[$typeId]['corporations'][]   = $row['corp_code'] . ' · ' . $row['corp_name'];
            $groups[$typeId]['corporationIds'][] = $corpId;

            $corporations[$corpId] = $row['corp_code'] . ' · ' . $row['corp_name'];
        }

        return view('attention_matrix/index', [
            'groups'              => array_values($groups),
            'corporationOptions'  => $corporations,
            'canCreate' => $user->can('attention_matrix.create'),
            'canEdit'   => $user->can('attention_matrix.edit'),
            'canDelete' => $user->can('attention_matrix.delete'),
        ]);
    }

    public function new(): string
    {
        return view('attention_matrix/form', [
            'typeId'      => null,
            'types'       => $this->allTypes(),
            'selected'    => [],
            'action'      => url_to('attention-matrix.create'),
        ]);
    }

    public function create(): ResponseInterface
    {
        try {
            $typeId = $this->typeIdFromPost();
            $ids    = $this->corporationIdsFromPost();

            if (model(AttentionMatrixModel::class)->where('incident_type_id', $typeId)->countAllResults() > 0) {
                throw new RuntimeException('Ese tipo ya tiene una matriz. Edítala desde la lista.');
            }

            $this->replaceCorporations($typeId, $ids);
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        service('audit')->created('attention_matrix', $typeId, ['corporations' => $ids]);

        return redirect()->to(url_to('attention-matrix'))->with('message', 'Matriz de atención creada.');
    }

    public function edit(int $typeId): string
    {
        $type = $this->findType($typeId);

        return view('attention_matrix/form', [
            'typeId'   => $typeId,
            'types'    => [$type],
            'selected' => $this->corporationsFor($typeId),
            'action'   => url_to('attention-matrix.update', $typeId),
        ]);
    }

    public function update(int $typeId): ResponseInterface
    {
        $this->findType($typeId);
        $before = $this->corporationIdsFor($typeId);

        try {
            $ids = $this->corporationIdsFromPost();
            $this->replaceCorporations($typeId, $ids);
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        service('audit')->updated('attention_matrix', $typeId, ['corporations' => $before], ['corporations' => $ids]);

        return redirect()->to(url_to('attention-matrix'))->with('message', 'Matriz de atención actualizada.');
    }

    public function delete(int $typeId): ResponseInterface
    {
        $this->findType($typeId);
        $before = $this->corporationIdsFor($typeId);

        model(AttentionMatrixModel::class)->where('incident_type_id', $typeId)->delete();

        service('audit')->deleted('attention_matrix', $typeId, ['corporations' => $before]);

        return redirect()->to(url_to('attention-matrix'))->with('message', 'Matriz de atención eliminada.');
    }

    /**
     * Búsqueda en servidor de corporaciones para el selector múltiple (GET matriz-atencion/opciones/corporaciones?q=).
     */
    public function optionsCorporations(): ResponseInterface
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = model(CorporationModel::class)->select('id, code, name')->orderBy('code', 'ASC');

        if ($q !== '') {
            $builder->groupStart()->like('code', $q)->orLike('name', $q)->groupEnd();
        }

        $rows = array_map(
            static fn (array $row): array => ['value' => (string) $row['id'], 'text' => $row['code'] . ' · ' . $row['name']],
            $builder->findAll(20),
        );

        return $this->response->setJSON($rows);
    }

    /**
     * Sustituye todas las corporaciones de un tipo por las indicadas, en una sola transacción.
     *
     * @param list<int> $ids
     */
    private function replaceCorporations(int $typeId, array $ids): void
    {
        $db = db_connect();
        $db->transStart();

        $db->table('attention_matrix')->where('incident_type_id', $typeId)->delete();

        $now = date('Y-m-d H:i:s');

        foreach ($ids as $corporationId) {
            $db->table('attention_matrix')->insert([
                'incident_type_id' => $typeId,
                'corporation_id'   => $corporationId,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new RuntimeException('No se pudo guardar la matriz. Intenta de nuevo.');
        }
    }

    /**
     * Corporaciones de un tipo con su código y nombre, para mostrarlas ya elegidas en el formulario.
     *
     * @return list<array{id: int, code: string, name: string}>
     */
    private function corporationsFor(int $typeId): array
    {
        $rows = db_connect()->table('attention_matrix m')
            ->select('c.id, c.code, c.name')
            ->join('corporations c', 'c.id = m.corporation_id')
            ->where('m.incident_type_id', $typeId)
            ->orderBy('c.code', 'ASC')
            ->get()->getResultArray();

        return array_map(static fn (array $row): array => [
            'id'   => (int) $row['id'],
            'code' => $row['code'],
            'name' => $row['name'],
        ], $rows);
    }

    /**
     * @return list<int>
     */
    private function corporationIdsFor(int $typeId): array
    {
        return array_map('intval', array_column(
            model(AttentionMatrixModel::class)->select('corporation_id')->where('incident_type_id', $typeId)->orderBy('corporation_id')->findAll(),
            'corporation_id',
        ));
    }

    private function typeIdFromPost(): int
    {
        $typeId = (int) $this->request->getPost('incident_type_id');

        if ($typeId <= 0 || model(IncidentTypeModel::class)->find($typeId) === null) {
            throw new RuntimeException('Selecciona un tipo de incidente.');
        }

        return $typeId;
    }

    /**
     * @return list<int>
     */
    private function corporationIdsFromPost(): array
    {
        $ids = array_values(array_unique(array_filter(
            array_map('intval', (array) $this->request->getPost('corporations')),
            static fn (int $id): bool => $id > 0,
        )));

        if ($ids === []) {
            throw new RuntimeException('Selecciona al menos una corporación.');
        }

        $found = model(CorporationModel::class)->whereIn('id', $ids)->countAllResults();

        if ($found !== count($ids)) {
            throw new RuntimeException('Una o más corporaciones no existen.');
        }

        return $ids;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function allTypes(): array
    {
        return model(IncidentTypeModel::class)->orderBy('code', 'ASC')->findAll();
    }

    /**
     * @return array<string, mixed>
     */
    private function findType(int $id): array
    {
        return model(IncidentTypeModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
