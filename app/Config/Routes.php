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

service('auth')->routes($routes);
