<?php

namespace App\Controllers;

use App\Libraries\EmergencyScope;
use App\Models\EmergencyServiceModel;
use App\Models\CatalogModel;
use App\Models\OfficerModel;
use App\Models\UnitModel;

class Home extends BaseController
{
    public function index(): string
    {
        // Inicio muestra el servicio asignado al usuario. Quien no tiene servicio y ve todo elige uno desde el menú.
        $serviceId = EmergencyScope::ownServiceId() ?? $this->requestedService();

        return view('home', [
            'canCreateIncident' => auth()->user()->can('incidents.create') && $serviceId !== null,
            'serviceId'         => $serviceId,
            'catalogOptions'    => $this->catalogOptions(),
        ]);
    }

    /**
     * Servicio elegido en el menú (?service=): solo para quien ve todos los servicios.
     */
    private function requestedService(): ?int
    {
        $user = auth()->user();

        if (! $user->can('incidents.supervise') && ! $user->inGroup('admin')) {
            return null;
        }

        $id = (int) $this->request->getGet('service');

        return $id > 0 && model(EmergencyServiceModel::class)->find($id) !== null ? $id : null;
    }

    public function denied(): string
    {
        return view('access_denied');
    }

    /**
     * Opciones de los selectores de Inicio (catálogos de extorsiones, heridos, detenidos y corporación), por tabla.
     *
     * @return array<string, list<array<string, mixed>>>
     */
    private function catalogOptions(): array
    {
        $options = [];

        foreach ([
            'phone_types', 'contact_means', 'extortion_types', 'identities', 'delivered_goods',
            'injury_causes', 'person_types', 'custodies', 'weapons', 'injury_roles', 'injuries', 'illnesses',
            'marital_statuses', 'schooling_levels', 'occupations', 'countries',
            'vehicle_plate_states', 'vehicle_types', 'vehicle_brands',
        ] as $table) {
            $options[$table] = CatalogModel::forTable($table)->listOrdered();
        }

        $options['units']    = model(UnitModel::class)->forCorporation(null);
        $options['officers'] = model(OfficerModel::class)->listForSelect();

        return $options;
    }

}
