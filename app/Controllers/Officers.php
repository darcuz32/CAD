<?php

namespace App\Controllers;

use App\Models\CorporationModel;
use App\Models\OfficerModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Catálogo de oficiales: personas de una corporación, con nombre y cargo.
 */
class Officers extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();

        return view('officers/index', [
            'rows'      => model(OfficerModel::class)->listWithCorporation(),
            'canCreate' => $user->can('officers.create'),
            'canEdit'   => $user->can('officers.edit'),
            'canDelete' => $user->can('officers.delete'),
        ]);
    }

    public function new(): string
    {
        return view('officers/form', [
            'officer'      => null,
            'corporations' => $this->corporations(),
            'action'       => url_to('officers.create'),
        ]);
    }

    public function create(): ResponseInterface
    {
        $input = $this->input();
        $error = $this->validateOfficer($input, true);

        if ($error === null && model(CorporationModel::class)->find($input['corporation_id']) === null) {
            $error = 'La corporación no existe.';
        }

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $officers = model(OfficerModel::class);
        $officers->insert($input);
        $id = (int) $officers->getInsertID();

        service('audit')->created('officers', $id, $input);

        return redirect()->to(url_to('officers'))->with('message', 'Oficial creado.');
    }

    public function edit(int $id): string
    {
        return view('officers/form', [
            'officer'      => $this->findOfficer($id),
            'corporations' => $this->corporations(),
            'action'       => url_to('officers.update', $id),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        $before = $this->findOfficer($id);
        $input  = $this->input();
        $error  = $this->validateOfficer($input, false);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        // La corporación no cambia una vez asignada: el oficial sigue siendo de la misma.
        unset($input['corporation_id']);
        model(OfficerModel::class)->update($id, $input);

        service('audit')->updated('officers', $id, $before, $input);

        return redirect()->to(url_to('officers'))->with('message', 'Oficial actualizado.');
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findOfficer($id);
        $officers = model(OfficerModel::class);

        // Un oficial con detenidos registrados no se elimina.
        if ($officers->hasDetainees($id)) {
            return redirect()->to(url_to('officers'))
                ->with('error', 'No se puede eliminar: el oficial tiene detenidos registrados.');
        }

        $officers->delete($id);

        service('audit')->deleted('officers', $id, $before);

        return redirect()->to(url_to('officers'))->with('message', 'Oficial eliminado.');
    }

    /**
     * @return array{corporation_id: int, first_name: string, paternal_surname: ?string, maternal_surname: ?string, charge: string}
     */
    private function input(): array
    {
        $optional = static fn (string $value): ?string => $value === '' ? null : $value;

        return [
            'corporation_id'   => (int) $this->request->getPost('corporation_id'),
            'first_name'       => trim((string) $this->request->getPost('first_name')),
            'paternal_surname' => $optional(trim((string) $this->request->getPost('paternal_surname'))),
            'maternal_surname' => $optional(trim((string) $this->request->getPost('maternal_surname'))),
            'charge'           => trim((string) $this->request->getPost('charge')),
        ];
    }

    /**
     * @param array{corporation_id: int, first_name: string, paternal_surname: ?string, maternal_surname: ?string, charge: string} $input
     */
    private function validateOfficer(array $input, bool $isNew): ?string
    {
        if ($isNew && $input['corporation_id'] <= 0) {
            return 'Selecciona una corporación.';
        }

        if ($input['first_name'] === '' || mb_strlen($input['first_name']) > 120) {
            return 'El nombre es obligatorio (máximo 120 caracteres).';
        }

        if (mb_strlen((string) $input['paternal_surname']) > 120 || mb_strlen((string) $input['maternal_surname']) > 120) {
            return 'Los apellidos tienen un máximo de 120 caracteres.';
        }

        if ($input['charge'] === '' || mb_strlen($input['charge']) > 120) {
            return 'El cargo es obligatorio (máximo 120 caracteres).';
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function corporations(): array
    {
        return model(CorporationModel::class)->select('id, code, name')->orderBy('code', 'ASC')->findAll();
    }

    /**
     * @return array<string, mixed>
     */
    private function findOfficer(int $id): array
    {
        return model(OfficerModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
