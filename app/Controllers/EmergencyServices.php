<?php

namespace App\Controllers;

use App\Libraries\DataTableServer;
use App\Models\EmergencyServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class EmergencyServices extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();

        return view('emergency_services/index', [
            'canCreate' => $user->can('emergency_services.create'),
            'canEdit'   => $user->can('emergency_services.edit'),
            'canDelete' => $user->can('emergency_services.delete'),
        ]);
    }

    /**
     * DataTables server-side endpoint (GET servicios-emergencia/data).
     */
    public function data(): ResponseInterface
    {
        $builder = db_connect()->table('emergency_services')
            ->select('id, phone, name, created_at', false);

        $table = new DataTableServer(
            $builder,
            columns: [
                'id'         => 'id',
                'phone'      => 'phone',
                'name'       => 'name',
                'created_at' => 'created_at',
            ],
            searchable: ['phone', 'name'],
        );

        // Fechas guardadas en UTC, mostradas en la zona horaria de la región.
        $format = static fn (?string $date): ?string => region_datetime($date, 'd/m/Y H:i');

        return $this->response->setJSON($table->process($this->request, static fn (array $row): array => [
            'id'         => (int) $row['id'],
            'phone'      => $row['phone'],
            'name'       => $row['name'],
            'created_at' => $format($row['created_at']),
        ]));
    }

    public function new(): string
    {
        return view('emergency_services/form', [
            'service' => null,
            'action'  => url_to('emergency-services.create'),
        ]);
    }

    public function create(): ResponseInterface
    {
        $input = $this->input();
        $error = $this->validateInput($input);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = model(EmergencyServiceModel::class);
        $model->insert($input);
        $id = (int) $model->getInsertID();

        service('audit')->created('emergency_services', $id, $input);

        return redirect()->to(url_to('emergency-services'))->with('message', 'Servicio de emergencia creado.');
    }

    public function edit(int $id): string
    {
        $service = $this->findService($id);

        return view('emergency_services/form', [
            'service' => $service,
            'action'  => url_to('emergency-services.update', $id),
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        $before = $this->findService($id);
        $input  = $this->input();
        $error  = $this->validateInput($input);

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        model(EmergencyServiceModel::class)->update($id, $input);

        service('audit')->updated('emergency_services', $id, $before, $input);

        return redirect()->to(url_to('emergency-services'))->with('message', 'Servicio de emergencia actualizado.');
    }

    public function delete(int $id): ResponseInterface
    {
        $before = $this->findService($id);

        // Un servicio con usuarios o incidentes asociados no se elimina.
        $users     = db_connect()->table('users')->where('emergency_service_id', $id)->countAllResults();
        $incidents = db_connect()->table('incidents')->where('emergency_service_id', $id)->countAllResults();

        if ($users > 0 || $incidents > 0) {
            return redirect()->to(url_to('emergency-services'))
                ->with('error', 'No se puede eliminar: el servicio tiene usuarios o incidentes asociados.');
        }

        model(EmergencyServiceModel::class)->delete($id);

        service('audit')->deleted('emergency_services', $id, $before);

        return redirect()->to(url_to('emergency-services'))->with('message', 'Servicio de emergencia eliminado.');
    }

    /**
     * @return array{phone: string, name: string}
     */
    private function input(): array
    {
        return [
            'phone' => trim((string) $this->request->getPost('phone')),
            'name'  => trim((string) $this->request->getPost('name')),
        ];
    }

    /**
     * Returns an error message, or null when the input is valid.
     *
     * @param array{phone: string, name: string} $input
     */
    private function validateInput(array $input): ?string
    {
        if ($input['phone'] === '' || mb_strlen($input['phone']) > 20) {
            return 'El teléfono es obligatorio (máximo 20 caracteres).';
        }

        if (preg_match('/^[0-9+()\- ]+$/', $input['phone']) !== 1) {
            return 'El teléfono solo puede tener números, espacios, +, paréntesis y guiones (por ejemplo, 911).';
        }

        if ($input['name'] === '' || mb_strlen($input['name']) > 120) {
            return 'El nombre es obligatorio (máximo 120 caracteres).';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function findService(int $id): array
    {
        return model(EmergencyServiceModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
