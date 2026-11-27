<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The role a newly created user gets. Also the role that users of a
     * deleted role are moved to (see migration 2026-11-17-020000).
     */
    public string $defaultGroup = 'operador';

    /**
     * --------------------------------------------------------------------
     * Groups (roles)
     * --------------------------------------------------------------------
     * Roles are stored in the database (auth_roles) and managed on the Roles
     * page. They are intentionally NOT defined here. The starting roles are
     * seeded by the SeedSystemRoles migration.
     *
     * @var array<string, array<string, string>>
     */
    public array $groups = [];

    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The permission catalogue. Permissions are defined in code because the
     * code checks them; roles and users are assigned them in the database.
     */
    public array $permissions = [
        'home.view'                => 'Ver la página de inicio',

        'users.view'               => 'Ver la lista de usuarios',
        'users.create'             => 'Añadir usuarios',
        'users.edit'               => 'Editar usuarios',
        'users.delete'             => 'Eliminar usuarios',
        'users.assign-permissions' => 'Asignar roles y permisos adicionales a usuarios',

        'roles.view'               => 'Ver roles y sus permisos',
        'roles.create'             => 'Añadir roles',
        'roles.edit'               => 'Editar roles (incluido eliminarlos)',
        'incident_types.view'   => 'Ver tipos de incidentes',
        'incident_types.create' => 'Añadir tipos de incidentes',
        'incident_types.edit'   => 'Editar tipos de incidentes',
        'incident_types.delete' => 'Eliminar tipos de incidentes',

        'incident_subtypes.view'   => 'Ver subtipos de incidentes',
        'incident_subtypes.create' => 'Añadir subtipos de incidentes',
        'incident_subtypes.edit'   => 'Editar subtipos de incidentes',
        'incident_subtypes.delete' => 'Eliminar subtipos de incidentes',

        'corporations.view'   => 'Ver corporaciones',
        'corporations.create' => 'Añadir corporaciones',
        'corporations.edit'   => 'Editar corporaciones',
        'corporations.delete' => 'Eliminar corporaciones',

        'emergency_services.view'   => 'Ver servicios de emergencia',
        'emergency_services.create' => 'Añadir servicios de emergencia',
        'emergency_services.edit'   => 'Editar servicios de emergencia',
        'emergency_services.delete' => 'Eliminar servicios de emergencia',

        'incidents.dispatch' => 'Tomar y despachar incidentes pendientes',
        'incidents.supervise' => 'Editar cualquier incidente en cualquier estado (salvo el tipo)',
        'incidents.assign_corporation' => 'Agregar corporaciones a incidentes pendientes (crea su despacho al momento)',
        'incidents.units_overview' => 'Ver las unidades de todas las corporaciones y si están asignadas ahora',

        'officers.view'   => 'Ver oficiales',
        'officers.create' => 'Añadir oficiales',
        'officers.edit'   => 'Editar oficiales',
        'officers.delete' => 'Eliminar oficiales',

        'units.view'   => 'Ver unidades',
        'units.create' => 'Añadir unidades',
        'units.edit'   => 'Editar unidades',
        'units.delete' => 'Eliminar unidades',

        'extortion_catalogs.view'   => 'Ver catálogos de extorsión',
        'extortion_catalogs.create' => 'Añadir registros a catálogos de extorsión',
        'extortion_catalogs.edit'   => 'Editar registros de catálogos de extorsión',
        'extortion_catalogs.delete' => 'Eliminar registros de catálogos de extorsión',

        'attention_matrix.view'   => 'Ver matriz de atención',
        'attention_matrix.create' => 'Añadir matriz de atención',
        'attention_matrix.edit'   => 'Editar matriz de atención',
        'attention_matrix.delete' => 'Eliminar matriz de atención',

        'reception_modes.view'   => 'Ver modos de recepción',
        'reception_modes.create' => 'Añadir modos de recepción',
        'reception_modes.edit'   => 'Editar modos de recepción',
        'reception_modes.delete' => 'Eliminar modos de recepción',

        'incidents.view'   => 'Ver incidentes',
        'incidents.create' => 'Crear incidentes',
        'incidents.edit'   => 'Completar y editar incidentes',
        'incidents.cancel' => 'Cancelar folios de incidentes',
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Not used. Role permissions are stored in the database
     * (auth_role_permissions) and managed on the Roles page.
     *
     * @var array<string, list<string>>
     */
    public array $matrix = [];
}
