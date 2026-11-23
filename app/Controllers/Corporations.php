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
        $builder = db_connect()->table('corporations')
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

    public function new(): string
    {
        return view('corporations/form', [
            'corporation' => null,
            'action'      => url_to('corporations.create'),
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
        if (db_connect()->table('incidents')->where('corporation_id', $id)->countAllResults() > 0) {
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
        if ($input['code'] === '' || mb_strlen($input['code']) > 20) {
            return 'El código es obligatorio (máximo 20 caracteres).';
        }

        if ($input['name'] === '' || mb_strlen($input['name']) > 100) {
            return 'El nombre es obligatorio (máximo 100 caracteres).';
        }

        $query = model(CorporationModel::class)->where('code', $input['code']);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        if ($query->countAllResults() > 0) {
            return 'Ya existe una corporación con ese código.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function findCorporation(int $id): array
    {
        return model(CorporationModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
