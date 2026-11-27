<?php

namespace App\Controllers;

use App\Libraries\DataTableServer;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use RuntimeException;

class Users extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();

        return view('users/index', [
            'canCreate'     => $user->can('users.create'),
            'canEdit'       => $user->can('users.edit'),
            'canDelete'     => $user->can('users.delete'),
            'canAssign'     => $user->can('users.assign-permissions'),
            'currentUserId' => (int) $user->id,
        ]);
    }

    /**
     * DataTables server-side endpoint (GET users/data).
     */
    public function data(): ResponseInterface
    {
        // Subconsultas de Shield (auth_groups_users, auth_logins), definidas en UserModel.
        $model     = model(UserModel::class);
        $groups    = $model->groupNamesSql();
        $lastLogin = $model->lastLoginSql();

        $table = new DataTableServer(
            $model->dataTableQuery(),
            columns: [
                'id'         => 'u.id',
                'username'   => 'u.username',
                'groups'     => $groups,
                'active'     => 'u.active',
                'last_login' => $lastLogin,
                'created_at' => 'u.created_at',
            ],
            searchable: ['username'],
        );

        // Fechas guardadas en UTC, mostradas en la zona horaria de la región.
        $format = static fn (?string $date): ?string => region_datetime($date, 'd/m/Y H:i');

        return $this->response->setJSON($table->process($this->request, static function (array $row) use ($format): array {
            $roles = array_map('trim', explode(',', (string) $row['group_names']));

            return [
                'id'            => (int) $row['id'],
                'username'      => $row['username'],
                'groups'        => $row['group_names'],
                'active'        => (bool) $row['active'],
                'last_login'    => $format($row['last_login']),
                'created_at'    => $format($row['created_at']),
                'is_superadmin' => in_array('superadmin', $roles, true),
            ];
        }));
    }

    /**
     * Form to add a user (GET users/new).
     */
    public function new(): string
    {
        return view('users/form', [
            'user'      => null,
            'action'    => url_to('users.create'),
            'services'  => $this->services(),
            'serviceId' => null,
            'corporations' => $this->corporations(),
            'corporationId' => null,
        ]);
    }

    public function create(): ResponseInterface
    {
        try {
            service('userAdmin')->create(
                (string) $this->request->getPost('username'),
                (string) $this->request->getPost('password'),
                $this->serviceIdFromPost(),
                $this->corporationIdFromPost(),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('users'))->with('message', 'Usuario creado.');
    }

    /**
     * Form to edit a user (GET users/(id)/edit).
     */
    public function edit(int $id): string|ResponseInterface
    {
        $user = $this->findUser($id);

        if (! $this->canEditUser($id)) {
            return redirect()->to(url_to('users'))->with('error', 'Solo el superadmin puede modificar al superadmin.');
        }

        return view('users/form', [
            'user'      => $user,
            'action'    => url_to('users.update', $id),
            'services'  => $this->services(),
            'serviceId' => $this->userServiceId($id),
            'corporations' => $this->corporations(),
            'corporationId' => $this->userCorporationId($id),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        try {
            service('userAdmin')->update(
                $id,
                (string) $this->request->getPost('username'),
                $this->request->getPost('password') !== null ? (string) $this->request->getPost('password') : null,
                $this->request->getPost('active') !== null,
                (int) auth()->id(),
                $this->serviceIdFromPost(),
                $this->corporationIdFromPost(),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('users'))->with('message', 'Usuario actualizado.');
    }

    public function delete(int $id): ResponseInterface
    {
        try {
            service('userAdmin')->delete($id, (int) auth()->id());
        } catch (InvalidArgumentException | RuntimeException $e) {
            return redirect()->to(url_to('users'))->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('users'))->with('message', 'Usuario eliminado.');
    }

    /**
     * Roles and extra permissions for one user (GET users/(id)/access).
     */
    public function access(int $id): string
    {
        $user = $this->findUser($id);
        $rbac = service('rbac');

        return view('users/access', [
            'user'              => $user,
            'roles'             => $rbac->roles(),
            'catalogue'         => $rbac->catalogue(),
            'assignedRoles'     => $rbac->userRoles($id),
            'directPermissions' => $rbac->userDirectPermissions($id),
            'rolePermissions'   => $rbac->userRolePermissions($id),
        ]);
    }

    public function saveAccess(int $id): ResponseInterface
    {
        $this->findUser($id);

        try {
            service('rbac')->setUserAccess(
                $id,
                (array) $this->request->getPost('roles'),
                (array) $this->request->getPost('permissions'),
            );
        } catch (InvalidArgumentException | RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('users.access', $id))->with('message', 'Accesos actualizados.');
    }

    /**
     * Only a superadmin may edit the superadmin user.
     */
    private function canEditUser(int $id): bool
    {
        $rbac = service('rbac');

        return ! $rbac->isSuperadmin($id) || $rbac->isSuperadmin((int) auth()->id());
    }

    private function findUser(int $id): \App\Entities\User
    {
        return model(UserModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    /**
     * Servicio de emergencia elegido en el formulario; vacío = sin servicio.
     */
    private function serviceIdFromPost(): ?int
    {
        $id = (int) $this->request->getPost('emergency_service_id');

        return $id > 0 ? $id : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function services(): array
    {
        return model(\App\Models\EmergencyServiceModel::class)->orderBy('name', 'ASC')->findAll();
    }

    private function corporationIdFromPost(): ?int
    {
        $id = (int) $this->request->getPost('corporation_id');

        return $id > 0 ? $id : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function corporations(): array
    {
        return model(\App\Models\CorporationModel::class)->listForSelect();
    }

    private function userCorporationId(int $id): ?int
    {
        return model(UserModel::class)->corporationIdOf($id);
    }

    private function userServiceId(int $id): ?int
    {
        return model(UserModel::class)->serviceIdOf($id);
    }
}
