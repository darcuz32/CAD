<?php

namespace App\Controllers;

use App\Libraries\DataTableServer;
use App\Models\CorporationModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Corporations extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();

        return view('corporations/index', [
            'canCreate' => $user->can('corporations.create'),
            'canEdit'   => $user->can('corporations.edit'),
            'canDelete' => $user->can('corporations.delete'),
        ]);
    }

    /**
     * DataTables server-side endpoint (GET corporaciones/data).
     */
    public function data(): ResponseInterface
    {
        $table = new DataTableServer(
            model(CorporationModel::class)->dataTableQuery(),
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

    public function new(): string
    {
        return view('corporations/form', [
            'corporation' => null,
            'action'      => url_to('corporations.create'),
            'catalogs'    => $this->catalogOptions(),
        ]);
    }

    public function create(): ResponseInterface
    {
        $input = $this->input();
        $error = $this->validateInput($input, null);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = model(CorporationModel::class);
        $model->insert($input);
        $id = (int) $model->getInsertID();

        service('audit')->created('corporations', $id, $input);

        return redirect()->to(url_to('corporations'))->with('message', 'Corporación creada.');
    }

    public function edit(int $id): string
    {
        $corporation = $this->findCorporation($id);

        return view('corporations/form', [
            'corporation' => $corporation,
            'action'      => url_to('corporations.update', $id),
            'catalogs'    => $this->catalogOptions(),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        $before = $this->findCorporation($id);
        $input  = $this->input();
        $error  = $this->validateInput($input, $id);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        model(CorporationModel::class)->update($id, $input);

        service('audit')->updated('corporations', $id, $before, $input);

        return redirect()->to(url_to('corporations'))->with('message', 'Corporación actualizada.');
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findCorporation($id);

        // Una corporación asignada a algún incidente no se elimina.
        if (model(CorporationModel::class)->hasIncidents($id)) {
            return redirect()->to(url_to('corporations'))
                ->with('error', 'No se puede eliminar: la corporación está asignada a incidentes.');
        }

        model(CorporationModel::class)->delete($id);

        service('audit')->deleted('corporations', $id, $before);

        return redirect()->to(url_to('corporations'))->with('message', 'Corporación eliminada.');
    }

    /**
     * @return array{code: string, name: string}
     */
    private function input(): array
    {
        return [
            'code'       => trim((string) $this->request->getPost('code')),
            'name'       => trim((string) $this->request->getPost('name')),
            'service_id' => $this->catalogId('service_id'),
            'zone_id'    => $this->catalogId('zone_id'),
            'subzone_id' => $this->catalogId('subzone_id'),
            'zc_id'      => $this->catalogId('zc_id'),
        ];
    }

    /**
     * Returns an error message, or null when the input is valid.
     *
     * @param array{code: string, name: string} $input
     */
    private function validateInput(array $input, ?int $ignoreId): ?string
    {
        if ($input['code'] === '' || mb_strlen($input['code']) > 20) {
            return 'El código es obligatorio (máximo 20 caracteres).';
        }

        if ($input['name'] === '' || mb_strlen($input['name']) > 100) {
            return 'El nombre es obligatorio (máximo 100 caracteres).';
        }

        // Servicio, zona, subzona y ZC: vacío, o un registro que exista en su catálogo.
        foreach (self::CATALOG_TABLES as $field => $table) {
            if ($input[$field] !== null && ! \App\Models\CatalogModel::forTable($table)->exists($input[$field])) {
                return 'Una de las opciones de catálogo (servicio, zona, subzona o ZC) no existe.';
            }
        }

        if (model(CorporationModel::class)->codeTaken($input['code'], $ignoreId)) {
            return 'Ya existe una corporación con ese código.';
        }

        return null;
    }

    /** Tabla de catálogo de cada campo de la corporación. */
    private const CATALOG_TABLES = [
        'service_id' => 'incident_services',
        'zone_id'    => 'zones',
        'subzone_id' => 'subzones',
        'zc_id'      => 'zc_codes',
    ];

    /**
     * Opciones de los selectores de servicio, zona, subzona y ZC.
     *
     * @return array<string, list<array<string, mixed>>>
     */
    private function catalogOptions(): array
    {
        $options = [];

        foreach (self::CATALOG_TABLES as $field => $table) {
            $options[$field] = \App\Models\CatalogModel::forTable($table)->listOrdered();
        }

        return $options;
    }

    private function catalogId(string $field): ?int
    {
        $value = (string) $this->request->getPost($field);

        return $value === '' ? null : (int) $value;
    }

    /**
     * @return array<string, mixed>
     */
    private function findCorporation(int $id): array
    {
        return model(CorporationModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
