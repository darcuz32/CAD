<?php

namespace App\Controllers;

use App\Models\CorporationModel;
use App\Models\UnitModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

/**
 * Catálogo de unidades. Cada unidad pertenece a una corporación; su código es el código de la
 * corporación + "-" + un consecutivo que empieza en 001 para cada corporación.
 */
class Units extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();

        return view('units/index', [
            'rows'      => model(UnitModel::class)->listWithCorporation(),
            'canCreate' => $user->can('units.create'),
            'canEdit'   => $user->can('units.edit'),
            'canDelete' => $user->can('units.delete'),
        ]);
    }

    public function new(): string
    {
        return view('units/form', [
            'unit'         => null,
            'corporations' => $this->corporations(),
            'action'       => url_to('units.create'),
        ]);
    }

    public function create(): ResponseInterface
    {
        $name          = trim((string) $this->request->getPost('name'));
        $corporationId = (int) $this->request->getPost('corporation_id');

        $error = $this->validateName($name);

        if ($error === null && $corporationId <= 0) {
            $error = 'Selecciona una corporación.';
        }

        $corporation = $corporationId > 0 ? model(CorporationModel::class)->find($corporationId) : null;

        if ($error === null && $corporation === null) {
            $error = 'La corporación no existe.';
        }

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $unit = model(UnitModel::class)->createForCorporation($corporation, $name);
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        service('audit')->created('units', $unit['id'], ['code' => $unit['code'], 'name' => $name]);

        return redirect()->to(url_to('units'))->with('message', "Unidad {$unit['code']} creada.");
    }

    public function edit(int $id): string
    {
        return view('units/form', [
            'unit'         => $this->findUnit($id),
            'corporations' => $this->corporations(),
            'action'       => url_to('units.update', $id),
        ]);
    }

    /**
     * Solo cambia el nombre: el código y la corporación no cambian una vez asignados.
     */
    public function update(int $id): ResponseInterface
    {
        $before = $this->findUnit($id);
        $name   = trim((string) $this->request->getPost('name'));

        $error = $this->validateName($name);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        model(UnitModel::class)->update($id, ['name' => $name]);

        service('audit')->updated('units', $id, ['name' => $before['name']], ['name' => $name]);

        return redirect()->to(url_to('units'))->with('message', "Unidad {$before['code']} actualizada.");
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findUnit($id);

        model(UnitModel::class)->delete($id);

        service('audit')->deleted('units', $id, ['code' => $before['code'], 'name' => $before['name']]);

        return redirect()->to(url_to('units'))->with('message', "Unidad {$before['code']} eliminada.");
    }

    private function validateName(string $name): ?string
    {
        return ($name === '' || mb_strlen($name) > 120) ? 'El nombre es obligatorio (máximo 120 caracteres).' : null;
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
    private function findUnit(int $id): array
    {
        return model(UnitModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
