<?php

namespace App\Controllers;

use App\Libraries\DataTableServer;
use App\Models\ReceptionModeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class ReceptionModes extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();

        return view('reception_modes/index', [
            'canCreate' => $user->can('reception_modes.create'),
            'canEdit'   => $user->can('reception_modes.edit'),
            'canDelete' => $user->can('reception_modes.delete'),
        ]);
    }

    /**
     * DataTables server-side endpoint (GET modos-de-recepcion/data).
     */
    public function data(): ResponseInterface
    {
        $builder = db_connect()->table('reception_modes')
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
        return view('reception_modes/form', [
            'mode'   => null,
            'action' => url_to('reception-modes.create'),
        ]);
    }

    public function create(): ResponseInterface
    {
        $input = $this->input();
        $error = $this->validateInput($input, null);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = model(ReceptionModeModel::class);
        $model->insert($input);
        $id = (int) $model->getInsertID();

        service('audit')->created('reception_modes', $id, $input);

        return redirect()->to(url_to('reception-modes'))->with('message', 'Modo de recepción creado.');
    }

    public function edit(int $id): string
    {
        $mode = $this->findMode($id);

        return view('reception_modes/form', [
            'mode'   => $mode,
            'action' => url_to('reception-modes.update', $id),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        $before = $this->findMode($id);
        $input  = $this->input();
        $error  = $this->validateInput($input, $id);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        model(ReceptionModeModel::class)->update($id, $input);

        service('audit')->updated('reception_modes', $id, $before, $input);

        return redirect()->to(url_to('reception-modes'))->with('message', 'Modo de recepción actualizado.');
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findMode($id);

        // La base de datos impide borrar un modo usado por algún incidente.
        try {
            model(ReceptionModeModel::class)->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to(url_to('reception-modes'))
                ->with('error', 'No se puede eliminar: hay incidentes que usan este modo de recepción.');
        }

        service('audit')->deleted('reception_modes', $id, $before);

        return redirect()->to(url_to('reception-modes'))->with('message', 'Modo de recepción eliminado.');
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

        $query = model(ReceptionModeModel::class)->where('code', $input['code']);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        if ($query->countAllResults() > 0) {
            return 'Ya existe un modo de recepción con ese código.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function findMode(int $id): array
    {
        return model(ReceptionModeModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
