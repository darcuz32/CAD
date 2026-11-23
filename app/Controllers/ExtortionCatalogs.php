<?php

namespace App\Controllers;

use App\Libraries\ExtortionCatalogs as Catalogs;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

/**
 * CRUD de los catálogos de Extorsiones (un solo controlador para los cinco catálogos).
 */
class ExtortionCatalogs extends BaseController
{
    public function index(string $key): string
    {
        $catalog = Catalogs::get($key);
        $user    = auth()->user();

        return view('extortion_catalogs/index', [
            'key'       => $key,
            'title'     => $catalog['title'],
            'rows'      => db_connect()->table($catalog['table'])->orderBy('name', 'ASC')->get()->getResultArray(),
            'canCreate' => $user->can('extortion_catalogs.create'),
            'canEdit'   => $user->can('extortion_catalogs.edit'),
            'canDelete' => $user->can('extortion_catalogs.delete'),
        ]);
    }

    public function new(string $key): string
    {
        $catalog = Catalogs::get($key);

        return view('extortion_catalogs/form', [
            'key'    => $key,
            'title'  => $catalog['title'],
            'row'    => null,
            'action' => url_to('extortion-catalogs.create', $key),
        ]);
    }

    public function create(string $key): ResponseInterface
    {
        $catalog = Catalogs::get($key);
        $name    = $this->nameFromPost();

        $error = $this->validateName($catalog['table'], $name, null);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $now = date('Y-m-d H:i:s');
        db_connect()->table($catalog['table'])->insert(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        $id = (int) db_connect()->insertID();

        service('audit')->created($catalog['table'], $id, ['name' => $name]);

        return redirect()->to(url_to('extortion-catalogs', $key))->with('message', $catalog['title'] . ': registro creado.');
    }

    public function edit(string $key, int $id): string
    {
        $catalog = Catalogs::get($key);

        return view('extortion_catalogs/form', [
            'key'    => $key,
            'title'  => $catalog['title'],
            'row'    => $this->findRow($catalog['table'], $id),
            'action' => url_to('extortion-catalogs.update', $key, $id),
        ]);
    }

    public function update(string $key, int $id): ResponseInterface
    {
        $catalog = Catalogs::get($key);
        $before  = $this->findRow($catalog['table'], $id);
        $name    = $this->nameFromPost();

        $error = $this->validateName($catalog['table'], $name, $id);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        db_connect()->table($catalog['table'])->where('id', $id)->update(['name' => $name, 'updated_at' => date('Y-m-d H:i:s')]);

        service('audit')->updated($catalog['table'], $id, ['name' => $before['name']], ['name' => $name]);

        return redirect()->to(url_to('extortion-catalogs', $key))->with('message', $catalog['title'] . ': registro actualizado.');
    }

    public function delete(string $key, int $id): ResponseInterface
    {
        $catalog = Catalogs::get($key);
        $before  = $this->findRow($catalog['table'], $id);

        // Un valor usado en alguna extorsión no se elimina.
        if (db_connect()->table('extortions')->where($catalog['column'], $id)->countAllResults() > 0) {
            return redirect()->to(url_to('extortion-catalogs', $key))
                ->with('error', 'No se puede eliminar: el valor está en uso en extorsiones.');
        }

        db_connect()->table($catalog['table'])->where('id', $id)->delete();

        service('audit')->deleted($catalog['table'], $id, ['name' => $before['name']]);

        return redirect()->to(url_to('extortion-catalogs', $key))->with('message', $catalog['title'] . ': registro eliminado.');
    }

    private function nameFromPost(): string
    {
        return trim((string) $this->request->getPost('name'));
    }

    /**
     * Returns an error message, or null when the name is valid and not repeated.
     */
    private function validateName(string $table, string $name, ?int $ignoreId): ?string
    {
        if ($name === '' || mb_strlen($name) > 120) {
            return 'El nombre es obligatorio (máximo 120 caracteres).';
        }

        $query = db_connect()->table($table)->where('name', $name);

        if ($ignoreId !== null) {
            $query->where('id !=', $ignoreId);
        }

        return $query->countAllResults() > 0 ? 'Ya existe un registro con ese nombre.' : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function findRow(string $table, int $id): array
    {
        return db_connect()->table($table)->where('id', $id)->get()->getRowArray()
            ?? throw new RuntimeException('Registro no encontrado.');
    }
}
