<?php

namespace App\Controllers;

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

        $rows = db_connect()->table('units u')
            ->select('u.id, u.code, u.name, c.code AS corporation_code, c.name AS corporation_name', false)
            ->join('corporations c', 'c.id = u.corporation_id')
            ->orderBy('c.code', 'ASC')
            ->orderBy('u.consecutive', 'ASC')
            ->get()->getResultArray();

        return view('units/index', [
            'rows'      => $rows,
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

        $corporation = $corporationId > 0
            ? db_connect()->table('corporations')->where('id', $corporationId)->get()->getRowArray()
            : null;

        if ($error === null && $corporation === null) {
            $error = 'La corporación no existe.';
        }

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $db = db_connect();
        $db->transStart();

        // El consecutivo se calcula dentro de la transacción y bloqueando las filas de esa corporación.
        $next = (int) $db->query(
            'SELECT COALESCE(MAX(consecutive), 0) + 1 AS next FROM units WHERE corporation_id = ? FOR UPDATE',
            [$corporationId],
        )->getRow()->next;

        $code = $corporation['code'] . '-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
        $now  = date('Y-m-d H:i:s');

        $db->table('units')->insert([
            'corporation_id' => $corporationId,
            'consecutive'    => $next,
            'code'           => $code,
            'name'           => $name,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);
        $id = (int) $db->insertID();

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'No se pudo crear la unidad. Intenta de nuevo.');
        }

        service('audit')->created('units', $id, ['code' => $code, 'name' => $name]);

        return redirect()->to(url_to('units'))->with('message', "Unidad {$code} creada.");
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

        db_connect()->table('units')->where('id', $id)->update(['name' => $name, 'updated_at' => date('Y-m-d H:i:s')]);

        service('audit')->updated('units', $id, ['name' => $before['name']], ['name' => $name]);

        return redirect()->to(url_to('units'))->with('message', "Unidad {$before['code']} actualizada.");
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findUnit($id);

        db_connect()->table('units')->where('id', $id)->delete();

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
        return db_connect()->table('corporations')->select('id, code, name')->orderBy('code', 'ASC')->get()->getResultArray();
    }

    /**
     * @return array<string, mixed>
     */
    private function findUnit(int $id): array
    {
        return db_connect()->table('units')->where('id', $id)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
    }
}
