<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\EmergencyServiceModel;

/**
 * Entradas del menú lateral según los permisos del usuario y su servicio de emergencia.
 *
 *  - Con servicio: Inicio (los incidentes de su servicio).
 *  - Sin servicio: en lugar de Inicio, una entrada por cada servicio de emergencia.
 *  - Si la única entrada es Inicio, no se muestra la barra lateral.
 */
final class SidebarMenu
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function items(): array
    {
        $ownService = EmergencyScope::ownServiceId();
        $items      = [];

        foreach (self::definitions() as $item) {
            if (isset($item['permission']) && ! auth()->user()->can($item['permission'])) {
                continue;
            }

            if (($item['url'] ?? null) === '/' && $ownService === null) {
                foreach (model(EmergencyServiceModel::class)->orderBy('name', 'ASC')->findAll() as $service) {
                    $items[] = [
                        'label'      => $service['phone'] . ' · ' . $service['name'],
                        'href'       => site_url('/') . '?service=' . $service['id'],
                        'service_id' => (int) $service['id'],
                        'permission' => 'home.view',
                        'icon'       => $item['icon'] ?? '',
                    ];
                }

                continue;
            }

            $items[] = $item;
        }

        return $items;
    }

    /**
     * La barra lateral se oculta cuando Inicio es lo único a lo que el usuario puede llegar.
     */
    public static function showSidebar(): bool
    {
        $items = self::items();

        if ($items === []) {
            return false;
        }

        return ! (count($items) === 1 && ($items[0]['url'] ?? null) === '/');
    }

    /**
     * Menú completo, antes de filtrar por permisos.
     *
     * @return list<array<string, mixed>>
     */
    private static function definitions(): array
    {
        return [
            [
                'label'      => 'Inicio',
                'url'        => '/',
                'permission' => 'home.view',
                'icon'       => '<path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/>',
            ],
            [
                'label'      => 'Usuarios',
                'url'        => 'users',
                'active'     => 'users*',
                'permission' => 'users.view',
                'icon'       => '<path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>',
            ],
            [
                'label'      => 'Roles',
                'url'        => 'roles',
                'active'     => 'roles*',
                'permission' => 'roles.view',
                'icon'       => '<path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9l8 -4.5"/><path d="M12 12l8 -4.5"/><path d="M12 12v9"/><path d="M12 12l-8 -4.5"/>',
            ],
            [
                'label'      => 'Tipos de incidentes',
                'url'        => 'incident-types',
                'active'     => 'incident-types*',
                'permission' => 'incident_types.view',
                'icon'       => '<path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/><path d="M12 16h.01"/>',
            ],
            [
                'label'      => 'Subtipos de incidentes',
                'url'        => 'incident-subtypes',
                'active'     => 'incident-subtypes*',
                'permission' => 'incident_subtypes.view',
                'icon'       => '<path d="M4 6h16"/><path d="M4 12h10"/><path d="M4 18h6"/><path d="M18 15l3 3l-3 3"/>',
            ],
            [
                'label'      => 'Corporaciones',
                'url'        => 'corporations',
                'active'     => 'corporations*',
                'permission' => 'corporations.view',
                'icon'       => '<path d="M3 21h18"/><path d="M5 21v-14l8 -4v18"/><path d="M19 21v-10l-6 -4"/><path d="M9 9l0 .01"/><path d="M9 12l0 .01"/><path d="M9 15l0 .01"/><path d="M9 18l0 .01"/>',
            ],
            [
                'label'      => 'Servicios de emergencia',
                'url'        => 'servicios-emergencia',
                'active'     => 'servicios-emergencia*',
                'permission' => 'emergency_services.view',
                'icon'       => '<path d="M12 3a9 9 0 0 1 9 9v2a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-1a2 2 0 0 1 2 -2h2"/><path d="M3 12h2a2 2 0 0 1 2 2v1a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-2a9 9 0 0 1 9 -9"/>',
            ],
            [
                'label'      => 'Oficiales',
                'url'        => 'officers',
                'active'     => 'officers*',
                'permission' => 'officers.view',
                'icon'       => '<path d="M12 3l7 4v5c0 5 -3 8 -7 9c-4 -1 -7 -4 -7 -9v-5z"/><path d="M9 12l2 2l4 -4"/>',
            ],
            [
                'label'      => 'Unidades',
                'url'        => 'units',
                'active'     => 'units*',
                'permission' => 'units.view',
                'icon'       => '<path d="M3 7l9 -4l9 4l-9 4z"/><path d="M3 7v10l9 4l9 -4v-10"/><path d="M12 11v10"/>',
            ],
            [
                'label'      => 'Catálogos',
                'permission' => 'extortion_catalogs.view',
                'icon'       => '<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 8v4"/><path d="M12 16h.01"/>',
                'children'   => [
                    ['label' => 'Tipos de teléfono', 'url' => 'extortion-catalogs/phone-types', 'active' => 'extortion-catalogs/phone-types*'],
                    ['label' => 'Medios de contacto', 'url' => 'extortion-catalogs/contact-means', 'active' => 'extortion-catalogs/contact-means*'],
                    ['label' => 'Tipos de extorsión', 'url' => 'extortion-catalogs/extortion-types', 'active' => 'extortion-catalogs/extortion-types*'],
                    ['label' => 'Identidades', 'url' => 'extortion-catalogs/identities', 'active' => 'extortion-catalogs/identities*'],
                    ['label' => 'Bienes entregados', 'url' => 'extortion-catalogs/delivered-goods', 'active' => 'extortion-catalogs/delivered-goods*'],
                    ['label' => 'Causas', 'url' => 'extortion-catalogs/injury-causes', 'active' => 'extortion-catalogs/injury-causes*'],
                    ['label' => 'Tipos de persona', 'url' => 'extortion-catalogs/person-types', 'active' => 'extortion-catalogs/person-types*'],
                    ['label' => 'Custodias', 'url' => 'extortion-catalogs/custodies', 'active' => 'extortion-catalogs/custodies*'],
                    ['label' => 'Armas', 'url' => 'extortion-catalogs/weapons', 'active' => 'extortion-catalogs/weapons*'],
                    ['label' => 'Roles', 'url' => 'extortion-catalogs/injury-roles', 'active' => 'extortion-catalogs/injury-roles*'],
                    ['label' => 'Lesiones', 'url' => 'extortion-catalogs/injuries', 'active' => 'extortion-catalogs/injuries*'],
                    ['label' => 'Enfermedades', 'url' => 'extortion-catalogs/illnesses', 'active' => 'extortion-catalogs/illnesses*'],
                    ['label' => 'Escolaridades', 'url' => 'extortion-catalogs/schooling-levels', 'active' => 'extortion-catalogs/schooling-levels*'],
                    ['label' => 'Ocupaciones', 'url' => 'extortion-catalogs/occupations', 'active' => 'extortion-catalogs/occupations*'],
                    ['label' => 'Países', 'url' => 'extortion-catalogs/countries', 'active' => 'extortion-catalogs/countries*'],
                    ['label' => 'Estados civiles', 'url' => 'extortion-catalogs/marital-statuses', 'active' => 'extortion-catalogs/marital-statuses*'],
                ],
            ],
            [
                'label'      => 'Matriz de atención',
                'url'        => 'attention-matrix',
                'active'     => 'attention-matrix*',
                'permission' => 'attention_matrix.view',
                'icon'       => '<path d="M4 4h16v16h-16z"/><path d="M4 10h16"/><path d="M10 4v16"/>',
            ],
            [
                'label'      => 'Modos de recepción',
                'url'        => 'reception-modes',
                'active'     => 'reception-modes*',
                'permission' => 'reception_modes.view',
                'icon'       => '<path d="M4 4h16v4h-16z"/><path d="M4 12h16v8h-16z"/><path d="M9 16h6"/>',
            ],
        ];
    }
}
