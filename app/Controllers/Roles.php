<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

class Roles extends BaseController
{
    public function index(): string
    {
        return view('roles/index', [
            'roles' => service('rbac')->roles(),
        ]);
    }

    public function new(): string
    {
        return view('roles/form', [
            'role'      => null,
            'action'    => url_to('roles.create'),
            'selected'  => [],
            'catalogue' => service('rbac')->catalogue(),
            'canEdit'   => true,
        ]);
    }

    public function create(): ResponseInterface
    {
        try {
            service('rbac')->createRole(
                (string) $this->request->getPost('name'),
                (string) $this->request->getPost('title'),
                (string) $this->request->getPost('description'),
                (array) $this->request->getPost('permissions'),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('roles'))->with('message', 'Rol creado.');
    }

    public function edit(int $id): string
    {
        $role = service('rbac')->role($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('roles/form', [
            'role'      => $role,
            'action'    => url_to('roles.update', $id),
            'selected'  => $role['permissions'],
            'catalogue' => service('rbac')->catalogue(),
            'canEdit'   => auth()->user()->can('roles.edit'),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        try {
            service('rbac')->updateRole(
                $id,
                (string) $this->request->getPost('title'),
                (string) $this->request->getPost('description'),
                (array) $this->request->getPost('permissions'),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('roles'))->with('message', 'Rol actualizado.');
    }

    public function delete(int $id): ResponseInterface
    {
        try {
            service('rbac')->deleteRole($id);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return redirect()->to(url_to('roles'))->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('roles'))->with('message', 'Rol eliminado.');
    }
}
