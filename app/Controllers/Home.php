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
        // Con servicio: Inicio muestra su servicio. Sin servicio: el servicio se elige en el menú (?service=).
        $serviceId = EmergencyScope::ownServiceId() ?? $this->requestedService();

        return view('home', [
            'canCreateIncident' => auth()->user()->can('incidents.create') && $serviceId !== null,
            'serviceId'         => $serviceId,
            'catalogOptions'    => $this->catalogOptions(),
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
        ] as $table) {
            $options[$table] = CatalogModel::forTable($table)->listOrdered();
        }

        $options['units']    = model(UnitModel::class)->forCorporation(null);
        $options['officers'] = model(OfficerModel::class)->listForSelect();

        return $options;
    }

}
