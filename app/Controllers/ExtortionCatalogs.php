<?php

namespace App\Controllers;

use App\Libraries\ExtortionCatalogs as Catalogs;
use App\Models\CatalogModel;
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
            'rows'      => $this->model($catalog['table'])->orderBy('name', 'ASC')->findAll(),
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

        $catalogs = $this->model($catalog['table']);
        $catalogs->insert(['name' => $name]);
        $id = (int) $catalogs->getInsertID();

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

        $this->model($catalog['table'])->update($id, ['name' => $name]);

        service('audit')->updated($catalog['table'], $id, ['name' => $before['name']], ['name' => $name]);

        return redirect()->to(url_to('extortion-catalogs', $key))->with('message', $catalog['title'] . ': registro actualizado.');
    }

    public function delete(string $key, int $id): ResponseInterface
    {
        $catalog  = Catalogs::get($key);
        $before   = $this->findRow($catalog['table'], $id);
        $catalogs = $this->model($catalog['table']);

        // Un valor usado en alguna extorsión no se elimina.
        if ($catalogs->inUse($catalog['column'], $id)) {
            return redirect()->to(url_to('extortion-catalogs', $key))
                ->with('error', 'No se puede eliminar: el valor está en uso en extorsiones.');
        }

        $catalogs->delete($id);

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

        return $this->model($table)->nameTaken($name, $ignoreId) ? 'Ya existe un registro con ese nombre.' : null;
    }

    /**
     * Modelo del catálogo indicado (CatalogModel apuntando a su tabla).
     */
    private function model(string $table): CatalogModel
    {
        return CatalogModel::forTable($table);
    }

    /**
     * @return array<string, mixed>
     */
    private function findRow(string $table, int $id): array
    {
        return $this->model($table)->find($id) ?? throw new RuntimeException('Registro no encontrado.');
    }
}
