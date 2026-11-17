<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['filter' => 'permission:home.view']);
// Destination for users who lack a permission. Login only, no permission filter (avoids a redirect loop).
$routes->get('access-denied', 'Home::denied', ['as' => 'access-denied']);

// Users
$routes->get('users', 'Users::index', [
    'as'     => 'users',
    'filter' => 'permission:users.view',
]);
$routes->get('users/data', 'Users::data', [
    'as'     => 'users.data',
    'filter' => 'permission:users.view',
]);
$routes->get('users/new', 'Users::new', [
    'as'     => 'users.new',
    'filter' => 'permission:users.create',
]);
$routes->post('users', 'Users::create', [
    'as'     => 'users.create',
    'filter' => ['csrf', 'permission:users.create'],
]);
$routes->get('users/(:num)/edit', 'Users::edit/$1', [
    'as'     => 'users.edit',
    'filter' => 'permission:users.edit',
]);
$routes->post('users/(:num)', 'Users::update/$1', [
    'as'     => 'users.update',
    'filter' => ['csrf', 'permission:users.edit'],
]);
$routes->post('users/(:num)/delete', 'Users::delete/$1', [
    'as'     => 'users.delete',
    'filter' => ['csrf', 'permission:users.delete'],
]);

// Per-user roles and extra permissions
$routes->get('users/(:num)/access', 'Users::access/$1', [
    'as'     => 'users.access',
    'filter' => 'permission:users.assign-permissions',
]);
$routes->post('users/(:num)/access', 'Users::saveAccess/$1', [
    'as'     => 'users.access.save',
    'filter' => ['csrf', 'permission:users.assign-permissions'],
]);

// Roles
$routes->get('roles', 'Roles::index', [
    'as'     => 'roles',
    'filter' => 'permission:roles.view',
]);
$routes->get('roles/new', 'Roles::new', [
    'as'     => 'roles.new',
    'filter' => 'permission:roles.create',
]);
$routes->post('roles', 'Roles::create', [
    'as'     => 'roles.create',
    'filter' => ['csrf', 'permission:roles.create'],
]);
$routes->get('roles/(:num)/edit', 'Roles::edit/$1', [
    'as'     => 'roles.edit',
    'filter' => 'permission:roles.view',
]);
$routes->post('roles/(:num)', 'Roles::update/$1', [
    'as'     => 'roles.update',
    'filter' => ['csrf', 'permission:roles.edit'],
]);
$routes->post('roles/(:num)/delete', 'Roles::delete/$1', [
    'as'     => 'roles.delete',
    'filter' => ['csrf', 'permission:roles.edit'],
]);

// Login submit: CSRF protected and rate limited (10 attempts per minute per IP).
// Declared before Shield's own routes so these filters apply to it; the GET login page stays unthrottled.
$routes->post('login', '\CodeIgniter\Shield\Controllers\LoginController::loginAction', [
    'as'     => 'login',
    'filter' => ['csrf', 'auth-rates'],
]);

// Tipos de incidentes
$routes->get('incident-types', 'IncidentTypes::index', [
    'as'     => 'incident-types',
    'filter' => 'permission:incident_types.view',
]);
$routes->get('incident-types/data', 'IncidentTypes::data', [
    'as'     => 'incident-types.data',
    'filter' => 'permission:incident_types.view',
]);
$routes->get('incident-types/options', 'IncidentTypes::options', [
    'as'     => 'incident-types.options',
    'filter' => 'permission:incident_subtypes.view',
]);
$routes->get('incident-types/new', 'IncidentTypes::new', [
    'as'     => 'incident-types.new',
    'filter' => 'permission:incident_types.create',
]);
$routes->post('incident-types', 'IncidentTypes::create', [
    'as'     => 'incident-types.create',
    'filter' => ['csrf', 'permission:incident_types.create'],
]);
$routes->get('incident-types/(:num)/edit', 'IncidentTypes::edit/$1', [
    'as'     => 'incident-types.edit',
    'filter' => 'permission:incident_types.edit',
]);
$routes->post('incident-types/(:num)', 'IncidentTypes::update/$1', [
    'as'     => 'incident-types.update',
    'filter' => ['csrf', 'permission:incident_types.edit'],
]);
$routes->post('incident-types/(:num)/delete', 'IncidentTypes::delete/$1', [
    'as'     => 'incident-types.delete',
    'filter' => ['csrf', 'permission:incident_types.delete'],
]);

// Corporaciones
$routes->get('corporations', 'Corporations::index', [
    'as'     => 'corporations',
    'filter' => 'permission:corporations.view',
]);
$routes->get('corporations/data', 'Corporations::data', [
    'as'     => 'corporations.data',
    'filter' => 'permission:corporations.view',
]);
$routes->get('corporations/new', 'Corporations::new', [
    'as'     => 'corporations.new',
    'filter' => 'permission:corporations.create',
]);
$routes->post('corporations', 'Corporations::create', [
    'as'     => 'corporations.create',
    'filter' => ['csrf', 'permission:corporations.create'],
]);
$routes->get('corporations/(:num)/edit', 'Corporations::edit/$1', [
    'as'     => 'corporations.edit',
    'filter' => 'permission:corporations.edit',
]);
$routes->post('corporations/(:num)', 'Corporations::update/$1', [
    'as'     => 'corporations.update',
    'filter' => ['csrf', 'permission:corporations.edit'],
]);
$routes->post('corporations/(:num)/delete', 'Corporations::delete/$1', [
    'as'     => 'corporations.delete',
    'filter' => ['csrf', 'permission:corporations.delete'],
]);

// Subtipos de incidentes
$routes->get('incident-subtypes', 'IncidentSubtypes::index', [
    'as'     => 'incident-subtypes',
    'filter' => 'permission:incident_subtypes.view',
]);
$routes->get('incident-subtypes/data', 'IncidentSubtypes::data', [
    'as'     => 'incident-subtypes.data',
    'filter' => 'permission:incident_subtypes.view',
]);
$routes->get('incident-subtypes/new', 'IncidentSubtypes::new', [
    'as'     => 'incident-subtypes.new',
    'filter' => 'permission:incident_subtypes.create',
]);
$routes->post('incident-subtypes', 'IncidentSubtypes::create', [
    'as'     => 'incident-subtypes.create',
    'filter' => ['csrf', 'permission:incident_subtypes.create'],
]);
$routes->get('incident-subtypes/(:num)/edit', 'IncidentSubtypes::edit/$1', [
    'as'     => 'incident-subtypes.edit',
    'filter' => 'permission:incident_subtypes.edit',
]);
$routes->post('incident-subtypes/(:num)', 'IncidentSubtypes::update/$1', [
    'as'     => 'incident-subtypes.update',
    'filter' => ['csrf', 'permission:incident_subtypes.edit'],
]);
$routes->post('incident-subtypes/(:num)/delete', 'IncidentSubtypes::delete/$1', [
    'as'     => 'incident-subtypes.delete',
    'filter' => ['csrf', 'permission:incident_subtypes.delete'],
]);

service('auth')->routes($routes);
