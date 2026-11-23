<?php

namespace App\Controllers;

use App\Libraries\DataTableServer;
use App\Models\IncidentSubtypeModel;
use App\Models\IncidentTypeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class IncidentSubtypes extends BaseController
{
    // Código con cuatro niveles numéricos separados por puntos, por ejemplo 0.0.0.0
    private const CODE_PATTERN = '/^[0-9]+(\.[0-9]+){3}$/';

    public function index(): string
    {
        $user = auth()->user();

        return view('incident_subtypes/index', [
            'canCreate' => $user->can('incident_subtypes.create'),
            'canEdit'   => $user->can('incident_subtypes.edit'),
            'canDelete' => $user->can('incident_subtypes.delete'),
        ]);
    }

    /**
     * DataTables server-side endpoint (GET subtipos-de-incidentes/data).
     */
    public function data(): ResponseInterface
    {
        $builder = db_connect()->table('incident_subtypes s')
            ->select('s.id, s.code, s.name, s.incident_type_id, s.created_at,
                      t.code AS type_code, t.name AS type_name', false)
            ->join('incident_types t', 't.id = s.incident_type_id');

        // Optional filter by tipo de incidente (Tom Select on the list page).
        $typeId = (int) $this->request->getGet('type_id');

        if ($typeId > 0) {
            $builder->where('s.incident_type_id', $typeId);
        }

        $table = new DataTableServer(
            $builder,
            columns: [
                'id'         => 's.id',
                'code'       => 's.code',
                'name'       => 's.name',
                'type'       => 't.code',
                'created_at' => 's.created_at',
            ],
            searchable: ['code', 'name'],
        );

        // Fechas guardadas en UTC, mostradas en la zona horaria de la región.
        $format = static fn (?string $date): ?string => region_datetime($date, 'd/m/Y H:i');

        return $this->response->setJSON($table->process($this->request, static fn (array $row): array => [
            'id'         => (int) $row['id'],
            'code'       => $row['code'],
            'name'       => $row['name'],
            'type'       => $row['type_code'] . ' · ' . $row['type_name'],
            'created_at' => $format($row['created_at']),
        ]));
    }

    public function new(): string
    {
        return view('incident_subtypes/form', [
            'subtype' => null,
            'types'   => $this->types(),
            'action'  => url_to('incident-subtypes.create'),
        ]);
    }

    public function create(): ResponseInterface
    {
        $input = $this->input();
        $error = $this->validateInput($input, null);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = model(IncidentSubtypeModel::class);
        $model->insert($input);
        $id = (int) $model->getInsertID();

        service('audit')->created('incident_subtypes', $id, $input);

        return redirect()->to(url_to('incident-subtypes'))->with('message', 'Subtipo de incidente creado.');
    }

    public function edit(int $id): string
    {
        $subtype = $this->findSubtype($id);

        return view('incident_subtypes/form', [
            'subtype' => $subtype,
            'types'   => $this->types(),
            'action'  => url_to('incident-subtypes.update', $id),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        $before = $this->findSubtype($id);
        $input  = $this->input();
        $error  = $this->validateInput($input, $id);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        model(IncidentSubtypeModel::class)->update($id, $input);

        service('audit')->updated('incident_subtypes', $id, $before, $input);

        return redirect()->to(url_to('incident-subtypes'))->with('message', 'Subtipo de incidente actualizado.');
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findSubtype($id);

        model(IncidentSubtypeModel::class)->delete($id);

        service('audit')->deleted('incident_subtypes', $id, $before);

        return redirect()->to(url_to('incident-subtypes'))->with('message', 'Subtipo de incidente eliminado.');
    }

    /**
     * @return array{incident_type_id: int, code: string, name: string}
     */
    private function input(): array
    {
        return [
            'incident_type_id' => (int) $this->request->getPost('incident_type_id'),
            'code'             => trim((string) $this->request->getPost('code')),
            'name'             => trim((string) $this->request->getPost('name')),
        ];
    }

    /**
     * Returns an error message, or null when the input is valid.
     *
     * @param array{incident_type_id: int, code: string, name: string} $input
     */
    private function validateInput(array $input, ?int $ignoreId): ?string
    {
        if (model(IncidentTypeModel::class)->find($input['incident_type_id']) === null) {
            return 'Selecciona un tipo de incidente válido.';
        }

        if (preg_match(self::CODE_PATTERN, $input['code']) !== 1) {
            return 'El código no es válido.';
        }

        if ($input['name'] === '' || mb_strlen($input['name']) > 100) {
            return 'El nombre es obligatorio (máximo 100 caracteres).';
        }

        $query = model(IncidentSubtypeModel::class)->where('code', $input['code']);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        if ($query->countAllResults() > 0) {
            return 'Ya existe un subtipo de incidente con ese código.';
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function types(): array
    {
        return model(IncidentTypeModel::class)->orderBy('code', 'ASC')->findAll();
    }

    /**
     * @return array<string, mixed>
     */
    private function findSubtype(int $id): array
    {
        return model(IncidentSubtypeModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
