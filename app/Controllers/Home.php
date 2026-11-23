<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Models\EmergencyServiceModel;

class Home extends BaseController
{
    public function index(): string
    {
        // Con servicio: Inicio muestra su servicio. Sin servicio: el servicio se elige en el menú (?service=).
        $serviceId = EmergencyScope::ownServiceId() ?? $this->requestedService();

        return view('home', [
            'canCreateIncident' => auth()->user()->can('incidents.create') && $serviceId !== null,
            'serviceId'         => $serviceId,
        ]);
    }

    public function denied(): string
    {
        return view('access_denied');
    }

    /**
     * Servicio elegido con ?service= (solo si existe).
     */
    private function requestedService(): ?int
    {
        $id = (int) $this->request->getGet('service');

        return $id > 0 && model(EmergencyServiceModel::class)->find($id) !== null ? $id : null;
    }
}
