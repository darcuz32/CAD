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

// Servicios de emergencia
$routes->get('servicios-emergencia', 'EmergencyServices::index', [
    'as'     => 'emergency-services',
    'filter' => 'permission:emergency_services.view',
]);
$routes->get('servicios-emergencia/data', 'EmergencyServices::data', [
    'as'     => 'emergency-services.data',
    'filter' => 'permission:emergency_services.view',
]);
$routes->get('servicios-emergencia/new', 'EmergencyServices::new', [
    'as'     => 'emergency-services.new',
    'filter' => 'permission:emergency_services.create',
]);
$routes->post('servicios-emergencia', 'EmergencyServices::create', [
    'as'     => 'emergency-services.create',
    'filter' => ['csrf', 'permission:emergency_services.create'],
]);
$routes->get('servicios-emergencia/(:num)/edit', 'EmergencyServices::edit/$1', [
    'as'     => 'emergency-services.edit',
    'filter' => 'permission:emergency_services.edit',
]);
$routes->post('servicios-emergencia/(:num)', 'EmergencyServices::update/$1', [
    'as'     => 'emergency-services.update',
    'filter' => ['csrf', 'permission:emergency_services.edit'],
]);
$routes->post('servicios-emergencia/(:num)/delete', 'EmergencyServices::delete/$1', [
    'as'     => 'emergency-services.delete',
    'filter' => ['csrf', 'permission:emergency_services.delete'],
]);

// Matriz de atención (tipos de incidente y las corporaciones que los atienden)
$routes->get('attention-matrix', 'AttentionMatrix::index', [
    'as'     => 'attention-matrix',
    'filter' => 'permission:attention_matrix.view',
]);
$routes->get('attention-matrix/options/corporations', 'AttentionMatrix::optionsCorporations', [
    'as'     => 'attention-matrix.options.corporations',
    'filter' => 'permission:attention_matrix.view',
]);
$routes->get('attention-matrix/new', 'AttentionMatrix::new', [
    'as'     => 'attention-matrix.new',
    'filter' => 'permission:attention_matrix.create',
]);
$routes->post('attention-matrix', 'AttentionMatrix::create', [
    'as'     => 'attention-matrix.create',
    'filter' => ['csrf', 'permission:attention_matrix.create'],
]);
$routes->get('attention-matrix/(:num)/edit', 'AttentionMatrix::edit/$1', [
    'as'     => 'attention-matrix.edit',
    'filter' => 'permission:attention_matrix.edit',
]);
$routes->post('attention-matrix/(:num)', 'AttentionMatrix::update/$1', [
    'as'     => 'attention-matrix.update',
    'filter' => ['csrf', 'permission:attention_matrix.edit'],
]);
$routes->post('attention-matrix/(:num)/delete', 'AttentionMatrix::delete/$1', [
    'as'     => 'attention-matrix.delete',
    'filter' => ['csrf', 'permission:attention_matrix.delete'],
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

// Incidentes
$routes->post('incidents/draft', 'Incidents::draft', [
    'as'     => 'incidents.draft',
    'filter' => ['csrf', 'permission:incidents.create'],
]);
// Catálogos de Extorsiones (un controlador para los cinco; la clave de la URL elige el catálogo)
$routes->get('extortion-catalogs/(:segment)', 'ExtortionCatalogs::index/$1', [
    'as'     => 'extortion-catalogs',
    'filter' => 'permission:extortion_catalogs.view',
]);
$routes->get('extortion-catalogs/(:segment)/new', 'ExtortionCatalogs::new/$1', [
    'as'     => 'extortion-catalogs.new',
    'filter' => 'permission:extortion_catalogs.create',
]);
$routes->post('extortion-catalogs/(:segment)', 'ExtortionCatalogs::create/$1', [
    'as'     => 'extortion-catalogs.create',
    'filter' => ['csrf', 'permission:extortion_catalogs.create'],
]);
$routes->get('extortion-catalogs/(:segment)/(:num)/edit', 'ExtortionCatalogs::edit/$1/$2', [
    'as'     => 'extortion-catalogs.edit',
    'filter' => 'permission:extortion_catalogs.edit',
]);
$routes->post('extortion-catalogs/(:segment)/(:num)', 'ExtortionCatalogs::update/$1/$2', [
    'as'     => 'extortion-catalogs.update',
    'filter' => ['csrf', 'permission:extortion_catalogs.edit'],
]);
$routes->post('extortion-catalogs/(:segment)/(:num)/delete', 'ExtortionCatalogs::delete/$1/$2', [
    'as'     => 'extortion-catalogs.delete',
    'filter' => ['csrf', 'permission:extortion_catalogs.delete'],
]);

// Oficiales (personas de una corporación, con cargo)
$routes->get('officers', 'Officers::index', ['as' => 'officers', 'filter' => 'permission:officers.view']);
$routes->get('officers/new', 'Officers::new', ['as' => 'officers.new', 'filter' => 'permission:officers.create']);
$routes->post('officers', 'Officers::create', ['as' => 'officers.create', 'filter' => ['csrf', 'permission:officers.create']]);
$routes->get('officers/(:num)/edit', 'Officers::edit/$1', ['as' => 'officers.edit', 'filter' => 'permission:officers.edit']);
$routes->post('officers/(:num)', 'Officers::update/$1', ['as' => 'officers.update', 'filter' => ['csrf', 'permission:officers.edit']]);
$routes->post('officers/(:num)/delete', 'Officers::delete/$1', ['as' => 'officers.delete', 'filter' => ['csrf', 'permission:officers.delete']]);

// Unidades (pertenecen a una corporación)
$routes->get('units', 'Units::index', ['as' => 'units', 'filter' => 'permission:units.view']);
$routes->get('units/new', 'Units::new', ['as' => 'units.new', 'filter' => 'permission:units.create']);
$routes->post('units', 'Units::create', ['as' => 'units.create', 'filter' => ['csrf', 'permission:units.create']]);
$routes->get('units/(:num)/edit', 'Units::edit/$1', ['as' => 'units.edit', 'filter' => 'permission:units.edit']);
$routes->post('units/(:num)', 'Units::update/$1', ['as' => 'units.update', 'filter' => ['csrf', 'permission:units.edit']]);
$routes->post('units/(:num)/delete', 'Units::delete/$1', ['as' => 'units.delete', 'filter' => ['csrf', 'permission:units.delete']]);

// Vehículos del incidente
$routes->post('incidents/(:any)/vehiculos', 'Vehicles::add/$1', [
    'as'     => 'incidents.vehicles.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/vehiculos', 'Vehicles::list/$1', [
    'as'     => 'incidents.vehicles.list',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/vehiculos-robados', 'StolenVehicles::add/$1', [
    'as'     => 'incidents.stolen.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/vehiculos-robados', 'StolenVehicles::list/$1', [
    'as'     => 'incidents.stolen.list',
    'filter' => 'permission:incidents.view',
]);

// Detenidos del incidente
$routes->post('incidents/(:any)/detenidos', 'Detainees::add/$1', [
    'as'     => 'incidents.detainees.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/detenidos', 'Detainees::list/$1', [
    'as'     => 'incidents.detainees.list',
    'filter' => 'permission:incidents.view',
]);

// Heridos del incidente
$routes->post('incidents/(:any)/heridos', 'Injured::add/$1', [
    'as'     => 'incidents.injured.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/heridos', 'Injured::list/$1', [
    'as'     => 'incidents.injured.list',
    'filter' => 'permission:incidents.view',
]);

// Extorsiones del incidente
$routes->post('incidents/(:any)/extorsiones', 'Extortions::add/$1', [
    'as'     => 'incidents.extortions.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/extorsiones', 'Extortions::list/$1', [
    'as'     => 'incidents.extortions.list',
    'filter' => 'permission:incidents.view',
]);

$routes->post('incidents/(:num)/corporaciones/(:num)/quitar', 'Incidents::removeCorporation/$1/$2', [
    'as'     => 'incidents.corporations.remove',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:num)/corporaciones', 'Incidents::addCorporation/$1', [
    'as'     => 'incidents.corporations.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/tomar', 'Incidents::take/$1', [
    'as'     => 'incidents.take',
    'filter' => ['csrf', 'permission:incidents.dispatch'],
]);
$routes->post('incidents/(:any)/despacho', 'Incidents::dispatchSave/$1', [
    'as'     => 'incidents.dispatch.save',
    'filter' => ['csrf', 'permission:incidents.dispatch'],
]);
$routes->get('incidents/(:any)/extorsiones/(:num)', 'Extortions::show/$1/$2', [
    'as'     => 'incidents.extortions.show',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/extorsiones/(:num)/editar', 'Extortions::update/$1/$2', [
    'as'     => 'incidents.extortions.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/extorsiones/(:num)/eliminar', 'Extortions::delete/$1/$2', [
    'as'     => 'incidents.extortions.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/heridos/(:num)', 'Injured::show/$1/$2', [
    'as'     => 'incidents.injured.show',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/heridos/(:num)/editar', 'Injured::update/$1/$2', [
    'as'     => 'incidents.injured.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/heridos/(:num)/eliminar', 'Injured::delete/$1/$2', [
    'as'     => 'incidents.injured.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/detenidos/(:num)', 'Detainees::show/$1/$2', [
    'as'     => 'incidents.detainees.show',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/detenidos/(:num)/editar', 'Detainees::update/$1/$2', [
    'as'     => 'incidents.detainees.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/detenidos/(:num)/eliminar', 'Detainees::delete/$1/$2', [
    'as'     => 'incidents.detainees.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/vehiculos/(:num)', 'Vehicles::show/$1/$2', [
    'as'     => 'incidents.vehicles.show',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/vehiculos/(:num)/editar', 'Vehicles::update/$1/$2', [
    'as'     => 'incidents.vehicles.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/vehiculos/(:num)/eliminar', 'Vehicles::delete/$1/$2', [
    'as'     => 'incidents.vehicles.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/vehiculos-robados/(:num)', 'StolenVehicles::show/$1/$2', [
    'as'     => 'incidents.stolen.show',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/vehiculos-robados/(:num)/editar', 'StolenVehicles::update/$1/$2', [
    'as'     => 'incidents.stolen.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/vehiculos-robados/(:num)/eliminar', 'StolenVehicles::delete/$1/$2', [
    'as'     => 'incidents.stolen.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/desaparecidos/(:num)', 'Incidents::showMissing/$1/$2', [
    'as'     => 'incidents.missing.show',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/desaparecidos/(:num)/editar', 'Incidents::updateMissing/$1/$2', [
    'as'     => 'incidents.missing.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/desaparecidos/(:num)/eliminar', 'Incidents::deleteMissing/$1/$2', [
    'as'     => 'incidents.missing.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/agresores/(:num)', 'Incidents::showAggressor/$1/$2', [
    'as'     => 'incidents.aggressor.show',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/agresores/(:num)/editar', 'Incidents::updateAggressor/$1/$2', [
    'as'     => 'incidents.aggressor.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/agresores/(:num)/eliminar', 'Incidents::deleteAggressor/$1/$2', [
    'as'     => 'incidents.aggressor.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/adjuntos/(:num)/eliminar', 'Incidents::deleteAttachment/$1/$2', [
    'as'     => 'incidents.attachments.delete',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/ligados/(:num)/desligar', 'Incidents::unlinkIncident/$1/$2', [
    'as'     => 'incidents.links.unlink',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/ligados', 'Incidents::linkIncident/$1', [
    'as'     => 'incidents.links.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/divididos', 'Incidents::divided/$1', [
    'as'     => 'incidents.divided',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/(:any)/ligados', 'Incidents::linkedIncidents/$1', [
    'as'     => 'incidents.links.list',
    'filter' => 'permission:incidents.view',
]);

$routes->post('incidents/(:any)/adjuntos', 'Incidents::addAttachment/$1', [
    'as'     => 'incidents.attachments.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/adjuntos', 'Incidents::listAttachments/$1', [
    'as'     => 'incidents.attachments.list',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/(:any)/adjuntos/(:num)', 'Incidents::downloadAttachment/$1/$2', [
    'as'     => 'incidents.attachments.download',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/desaparecidos', 'Incidents::addMissingPerson/$1', [
    'as'     => 'incidents.missing.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/desaparecidos', 'Incidents::missingPersons/$1', [
    'as'     => 'incidents.missing.list',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:any)/agresores', 'Incidents::addAggressor/$1', [
    'as'     => 'incidents.aggressor.add',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:any)/agresores', 'Incidents::aggressors/$1', [
    'as'     => 'incidents.aggressor.list',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:segment)/notas', 'Incidents::addNote/$1', [
    'as'     => 'incidents.notes',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->post('incidents/(:any)/apoyo', 'Incidents::saveSupport/$1', [
    'as'     => 'incidents.support',
    'filter' => 'csrf',
]);
$routes->post('incidents/(:any)/unidades', 'Incidents::assignUnit/$1', [
    'as'     => 'incidents.units.assign',
    'filter' => ['csrf', 'permission:incidents.dispatch'],
]);
$routes->post('incidents/(:any)/unidades/(:num)/liberar', 'Incidents::releaseUnit/$1/$2', [
    'as'     => 'incidents.units.release',
    'filter' => ['csrf', 'permission:incidents.dispatch'],
]);
$routes->post('incidents/(:any)/unidades/(:num)/llegada', 'Incidents::arriveUnit/$1/$2', [
    'as'     => 'incidents.units.arrive',
    'filter' => ['csrf', 'permission:incidents.dispatch'],
]);
$routes->post('incidents/(:any)/unidades/(:num)/notas', 'Incidents::noteUnit/$1/$2', [
    'as'     => 'incidents.units.note',
    'filter' => ['csrf', 'permission:incidents.dispatch'],
]);
$routes->post('incidents/(:any)/cerrar', 'Incidents::closeDispatch/$1', [
    'as'     => 'incidents.dispatch.close',
    'filter' => ['csrf', 'permission:incidents.dispatch'],
]);
$routes->post('incidents/(:any)/cancelar', 'Incidents::cancel/$1', [
    'as'     => 'incidents.cancel',
    'filter' => ['csrf', 'permission:incidents.cancel'],
]);
$routes->get('incidents/unidades-estado', 'Incidents::unitStatus', [
    'as'     => 'incidents.units.status',
    'filter' => 'permission:incidents.units_overview',
]);
$routes->get('incidents/unidades-corporacion', 'Incidents::unitsForCorporation', [
    'as'     => 'incidents.units.corporation',
    'filter' => 'permission:incidents.dispatch',
]);
$routes->get('incidents/(:any)/auditoria', 'Incidents::auditRecords/$1', [
    'as'     => 'incidents.audit',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/(:any)/formatos', 'Incidents::formatsList/$1', [
    'as'     => 'incidents.formats.list',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/(:any)/formatos/(:num)', 'Incidents::formatPdf/$1/$2', [
    'as'     => 'incidents.formats.pdf',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/buscar', 'Incidents::search', [
    'as'     => 'incidents.search',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/board', 'Incidents::board', [
    'as'     => 'incidents.board',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/capturing', 'Incidents::capturing', [
    'as'     => 'incidents.capturing',
    'filter' => 'permission:incidents.edit',
]);
$routes->get('incidents/(:any)/tab', 'Incidents::tab/$1', [
    'as'     => 'incidents.tab',
    'filter' => 'permission:incidents.view',
]);
$routes->post('incidents/(:num)', 'Incidents::update/$1', [
    'as'     => 'incidents.update',
    'filter' => ['csrf', 'permission:incidents.edit'],
]);
$routes->get('incidents/(:num)', 'Incidents::show/$1', [
    'as'     => 'incidents.show',
    'filter' => 'permission:incidents.view',
]);
$routes->get('incidents/options/types', 'Incidents::optionsTypes', [
    'as'     => 'incidents.options.types',
    'filter' => 'permission:incidents.create',
]);
$routes->get('incidents/options/matriz', 'Incidents::optionsMatrix', [
    'as'     => 'incidents.options.matrix',
    'filter' => 'permission:incidents.create',
]);
$routes->get('incidents/options/subtypes', 'Incidents::optionsSubtypes', [
    'as'     => 'incidents.options.subtypes',
    'filter' => 'permission:incidents.create',
]);

// Modos de recepción
$routes->get('reception-modes', 'ReceptionModes::index', [
    'as'     => 'reception-modes',
    'filter' => 'permission:reception_modes.view',
]);
$routes->get('reception-modes/data', 'ReceptionModes::data', [
    'as'     => 'reception-modes.data',
    'filter' => 'permission:reception_modes.view',
]);
$routes->get('reception-modes/new', 'ReceptionModes::new', [
    'as'     => 'reception-modes.new',
    'filter' => 'permission:reception_modes.create',
]);
$routes->post('reception-modes', 'ReceptionModes::create', [
    'as'     => 'reception-modes.create',
    'filter' => ['csrf', 'permission:reception_modes.create'],
]);
$routes->get('reception-modes/(:num)/edit', 'ReceptionModes::edit/$1', [
    'as'     => 'reception-modes.edit',
    'filter' => 'permission:reception_modes.edit',
]);
$routes->post('reception-modes/(:num)', 'ReceptionModes::update/$1', [
    'as'     => 'reception-modes.update',
    'filter' => ['csrf', 'permission:reception_modes.edit'],
]);
$routes->post('reception-modes/(:num)/delete', 'ReceptionModes::delete/$1', [
    'as'     => 'reception-modes.delete',
    'filter' => ['csrf', 'permission:reception_modes.delete'],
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
