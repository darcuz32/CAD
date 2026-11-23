<?php

namespace App\Controllers;

use App\Libraries\DataTableServer;
use App\Models\IncidentSubtypeModel;
use App\Models\IncidentTypeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class IncidentTypes extends BaseController
{
    // Código con formato de números separados por puntos, por ejemplo 0.0.00
    private const CODE_PATTERN = '/^[0-9]+(\.[0-9]+)*$/';

    public function index(): string
    {
        $user = auth()->user();

        return view('incident_types/index', [
            'canCreate' => $user->can('incident_types.create'),
            'canEdit'   => $user->can('incident_types.edit'),
            'canDelete' => $user->can('incident_types.delete'),
        ]);
    }

    /**
     * DataTables server-side endpoint (GET tipos-de-incidentes/data).
     */
    public function data(): ResponseInterface
    {
        $builder = db_connect()->table('incident_types')
            ->select('id, code, name, created_at', false);

        $table = new DataTableServer(
            $builder,
            columns: [
                'id'         => 'id',
                'code'       => 'code',
                'name'       => 'name',
                'created_at' => 'created_at',
            ],
            searchable: ['code', 'name'],
        );

        // Fechas guardadas en UTC, mostradas en la zona horaria de la región.
        $format = static fn (?string $date): ?string => region_datetime($date, 'd/m/Y H:i');

        return $this->response->setJSON($table->process($this->request, static fn (array $row): array => [
            'id'         => (int) $row['id'],
            'code'       => $row['code'],
            'name'       => $row['name'],
            'created_at' => $format($row['created_at']),
        ]));
    }

    /**
     * Server search for Tom Select selects (GET incident-types/options?q=).
     * Returns at most 20 matches by code or name.
     */
    public function options(): ResponseInterface
    {
        $q = trim((string) $this->request->getGet('q'));

        $builder = model(IncidentTypeModel::class)->select('id, code, name')->orderBy('code', 'ASC');

        if ($q !== '') {
            $builder->groupStart()->like('code', $q)->orLike('name', $q)->groupEnd();
        }

        $items = array_map(
            static fn (array $row): array => ['value' => (string) $row['id'], 'text' => $row['code'] . ' · ' . $row['name']],
            $builder->findAll(20),
        );

        return $this->response->setJSON($items);
    }

    public function new(): string
    {
        return view('incident_types/form', [
            'type'   => null,
            'action' => url_to('incident-types.create'),
        ]);
    }

    public function create(): ResponseInterface
    {
        $input = $this->input();
        $error = $this->validateInput($input, null);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = model(IncidentTypeModel::class);
        $model->insert($input);
        $id = (int) $model->getInsertID();

        service('audit')->created('incident_types', $id, $input);

        return redirect()->to(url_to('incident-types'))->with('message', 'Tipo de incidente creado.');
    }

    public function edit(int $id): string
    {
        $type = $this->findType($id);

        return view('incident_types/form', [
            'type'   => $type,
            'action' => url_to('incident-types.update', $id),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        $before = $this->findType($id);
        $input  = $this->input();
        $error  = $this->validateInput($input, $id);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        model(IncidentTypeModel::class)->update($id, $input);

        service('audit')->updated('incident_types', $id, $before, $input);

        return redirect()->to(url_to('incident-types'))->with('message', 'Tipo de incidente actualizado.');
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findType($id);

        $subtypes = model(IncidentSubtypeModel::class)->where('incident_type_id', $id)->countAllResults();

        if ($subtypes > 0) {
            return redirect()->to(url_to('incident-types'))
                ->with('error', "No se puede eliminar: tiene {$subtypes} subtipo(s) de incidentes. Elimínalos antes.");
        }

        model(IncidentTypeModel::class)->delete($id);

        service('audit')->deleted('incident_types', $id, $before);

        return redirect()->to(url_to('incident-types'))->with('message', 'Tipo de incidente eliminado.');
    }

    /**
     * @return array{code: string, name: string}
     */
    private function input(): array
    {
        return [
            'code' => trim((string) $this->request->getPost('code')),
            'name' => trim((string) $this->request->getPost('name')),
        ];
    }

    /**
     * Returns an error message, or null when the input is valid.
     *
     * @param array{code: string, name: string} $input
     */
    private function validateInput(array $input, ?int $ignoreId): ?string
    {
        if (preg_match(self::CODE_PATTERN, $input['code']) !== 1) {
            return 'El código no es válido (máximo 20 caracteres).';
        }

        if ($input['name'] === '' || mb_strlen($input['name']) > 100) {
            return 'El nombre es obligatorio (máximo 100 caracteres).';
        }

        $query = model(IncidentTypeModel::class)->where('code', $input['code']);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        if ($query->countAllResults() > 0) {
            return 'Ya existe un tipo de incidente con ese código.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function findType(int $id): array
    {
        return model(IncidentTypeModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
