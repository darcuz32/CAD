<?= $this->extend('layouts/main') ?>

<?= $this->section('fluid') ?><!-- contenedor a todo el ancho: la sección no está vacía --><?= $this->endSection() ?>

<?= $this->section('pageStyles') ?>
<link href="<?= base_url('assets/tom-select/tom-select.bootstrap5.min.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap5.min.css') ?>" rel="stylesheet">
<style>
    /* Selects de Tom Select: con el tema oscuro usan los mismos colores que los demás campos de Tabler. */
    .ts-wrapper .ts-control,
    .ts-wrapper.single .ts-control,
    .ts-wrapper.multi .ts-control,
    .ts-dropdown {
        background-color: var(--tblr-bg-surface);
        color: var(--tblr-body-color);
        border-color: var(--tblr-border-color);
    }
    .ts-wrapper.disabled .ts-control {
        background-color: var(--tblr-bg-surface);
        opacity: 1;
    }
    .ts-control input,
    .ts-dropdown .option,
    .ts-dropdown .create,
    .ts-dropdown .no-results,
    .ts-wrapper .item {
        color: var(--tblr-body-color);
    }
    .ts-dropdown .option:hover,
    .ts-dropdown .option.active {
        background-color: var(--tblr-bg-surface-secondary, var(--tblr-gray-700));
    }
    /* Búsqueda de incidentes: flota sobre la columna del tablero, sin fondo oscuro,
       para seguir viendo y usando la pestaña del incidente a la derecha. */
    #incident-search-modal { z-index: 1065; pointer-events: none; }
    #incident-search-modal .modal-dialog {
        position: fixed;
        top: 5rem;
        left: 1rem;
        bottom: auto;
        width: calc(100vw - 2rem);
        height: calc(100vh - 6rem);
        max-width: none;
        margin: 0;
    }
    @media (min-width: 992px) {
        #incident-search-modal .modal-dialog { width: calc(33.33vw - 2rem); }
    }
    /* Desaparecidos: mismo formato flotante que la búsqueda de incidentes. */
    /* La lista de incidentes queda fija mientras la página se desplaza, y hace scroll por dentro. */
    @media (min-width: 992px) {
        .incidents-list-column { position: sticky; top: 5rem; max-height: calc(100vh - 6rem); overflow-y: auto; }
        /* Encabezados de tablas fijos al desplazarse: DataTables y tablas del tablero. */
        table.dataTable thead th,
        .incidents-list-column table thead th { position: sticky; top: 0; z-index: 2; background: var(--tblr-bg-surface, #fff); }
        .table-responsive:has(> table.dataTable) { max-height: 60vh; overflow: auto; }
        /* Listas de solo lectura: sin Editar ni Eliminar. */
        .js-readonly-list .js-record-edit, .js-readonly-list .js-record-delete { display: none !important; }
        /* Barras de desplazamiento horizontal más anchas y fáciles de tomar (tablas de modales). */
        .table-responsive:has(> table.dataTable)::-webkit-scrollbar,
        .js-top-scroll::-webkit-scrollbar { height: 16px; }
        .table-responsive:has(> table.dataTable)::-webkit-scrollbar-track,
        .js-top-scroll::-webkit-scrollbar-track { background: rgba(127, 127, 127, 0.15); border-radius: 8px; }
        .table-responsive:has(> table.dataTable)::-webkit-scrollbar-thumb,
        .js-top-scroll::-webkit-scrollbar-thumb { background: #7b8494; border-radius: 8px; min-width: 80px; }
    }
    /* Los paneles flotantes no bloquean el scroll de la página de fondo. */
    body.modal-open { overflow: auto !important; }
    .floating-modal { z-index: 1065; pointer-events: none; }
    .floating-modal .modal-dialog {
        position: fixed;
        top: 5rem;
        left: 1rem;
        bottom: auto;
        width: calc(100vw - 2rem);
        height: calc(100vh - 6rem);
        max-width: none;
        margin: 0;
    }
    @media (min-width: 992px) {
        .floating-modal .modal-dialog { width: calc(33.33vw - 2rem); }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if ($serviceId === null) : ?>
    <div class="alert alert-info" role="alert">Elige un servicio de emergencia en el menú para ver sus incidentes.</div>
<?php endif ?>
<div class="row g-3">
    <div class="col-lg-4 incidents-list-column">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <?php if ($canCreateIncident) : ?>
            <button type="button" class="btn btn-primary" id="new-incident">Nuevo Incidente</button>
        <?php endif ?>
        <?php if (auth()->user()->can('incidents.view')) : ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#incident-search-modal">Búsqueda de incidentes</button>
        <?php endif ?>
        <button type="button" class="btn btn-primary d-none" id="capture-finish">Terminar captura</button>
        <?php if (auth()->user()->can('incidents.units_overview')) : ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#units-overview-modal">Unidades asignadas</button>
        <?php endif ?>
        <?php if (auth()->user()->inGroup('superadmin', 'despachador')) : ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#units-assign-modal">Asignación de unidades</button>
        <?php endif ?>
        <button type="button" class="btn btn-primary d-none" id="formats-open" data-bs-toggle="modal" data-bs-target="#formats-modal">Formatos</button>
    </div>
    <div id="dispatch-actions" class="mb-3" data-pane=""></div>
    <?php if (! (auth()->user()->inGroup('despachador') && ! auth()->user()->can('incidents.supervise'))) : ?>
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">Capturando</h3>
        </div>
        <div class="table-responsive" style="max-height: 40vh; overflow-y: auto;">
            <table class="table table-vcenter table-hover card-table mb-0">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Prioridad</th>
                        <th>En captura</th>
                    </tr>
                </thead>
                <tbody id="board-capturing" style="cursor: pointer;">
                    <tr><td colspan="5" class="text-secondary">Cargando…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif ?>
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">Pendiente</h3>
        </div>
        <div class="table-responsive" style="max-height: 40vh; overflow-y: auto;">
            <table class="table table-vcenter table-hover card-table mb-0">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Prioridad</th>
                        <th>En pendiente</th>
                        <?php if (auth()->user()->can('incidents.dispatch')) : ?><th></th><?php endif ?>
                    </tr>
                </thead>
                <tbody id="board-pending" style="cursor: pointer;">
                    <tr><td colspan="5" class="text-secondary">Cargando…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">Activo</h3>
        </div>
        <div class="table-responsive" style="max-height: 40vh; overflow-y: auto;">
            <table class="table table-vcenter table-hover card-table mb-0">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Prioridad</th>
                        <th>En activo</th>
                    </tr>
                </thead>
                <tbody id="board-active" style="cursor: pointer;">
                    <tr><td colspan="5" class="text-secondary">Cargando…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    </div>

    <div class="col-lg-8">
        <ul class="nav nav-tabs" id="work-tabs" role="tablist" style="position: sticky; top: 4.5rem; z-index: 6; background: var(--tblr-bg-surface, #fff);"></ul>

        <div class="text-secondary" id="no-tabs"></div>

        <div class="tab-content" id="work-tab-content" style="min-height: calc(100vh - 14rem);"></div>
    </div>
</div>

<div class="modal fade" id="incident-search-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Búsqueda de incidentes</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="incident-search-form" autocomplete="off">
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="search-folio">Folio</label>
                            <input type="text" class="form-control" id="search-folio" name="folio">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="search-status">Estado</label>
                            <select class="form-select" id="search-status" name="status">
                                <option value="">Todos</option>
                                <?php foreach (\App\Models\IncidentModel::STATUSES as $value => $label) : ?>
                                    <option value="<?= esc($value) ?>"><?= esc($label) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="search-type">Tipo de incidente</label>
                            <select class="form-select" id="search-type" name="type_id">
                                <option value="">Todos los tipos</option>
                                <?php foreach (model(\App\Models\IncidentTypeModel::class)->orderBy('code', 'ASC')->findAll() as $type) : ?>
                                    <option value="<?= (int) $type['id'] ?>"><?= esc($type['code'] . ' · ' . $type['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="search-from">Desde</label>
                            <input type="date" class="form-control" id="search-from" name="from">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="search-to">Hasta</label>
                            <input type="date" class="form-control" id="search-to" name="to">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="search-text">Texto</label>
                            <input type="text" class="form-control" id="search-text" name="q"
                                   placeholder="Ubicación, municipio o nombre del reportante">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="search-phone">Teléfono del reportante</label>
                            <input type="text" class="form-control" id="search-phone" name="phone" maxlength="20">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="search-plate">Placa de vehículo</label>
                            <input type="text" class="form-control" id="search-plate" name="plate" maxlength="20">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="search-detainee">Nombre de detenido</label>
                            <input type="text" class="form-control" id="search-detainee" name="detainee" maxlength="200">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-link js-search-clear">Limpiar</button>
                    </div>
                </form>

                <div class="text-secondary small mb-2" id="incident-search-summary"></div>

                <div class="table-responsive">
                    <table id="incident-search-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th class="w-1"></th>
                                <th>Folio</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Ubicación</th>
                                <th>Reportante</th>
                                <th>Prioridad</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="form-hint">Haz clic en un registro para abrir su pestaña a la derecha.</div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="missing-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nuevo desaparecido <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="missing-form" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="mp-first-name">Nombre</label>
                            <input type="text" class="form-control" id="mp-first-name" name="first_name" maxlength="120" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="mp-second-name">Segundo nombre</label>
                            <input type="text" class="form-control" id="mp-second-name" name="second_name" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="mp-paternal">Apellido paterno</label>
                            <input type="text" class="form-control" id="mp-paternal" name="paternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="mp-maternal">Apellido materno</label>
                            <input type="text" class="form-control" id="mp-maternal" name="maternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="mp-sex">Sexo</label>
                            <select class="form-select" id="mp-sex" name="sex">
                                <option value="">Selecciona…</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="No especificado">No especificado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="mp-age">Edad</label>
                            <input type="text" inputmode="numeric" class="form-control" id="mp-age" name="age" maxlength="3" placeholder="0 a 120">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="mp-last-seen">Último lugar y hora donde se vio</label>
                            <input type="text" class="form-control" id="mp-last-seen" name="last_seen" maxlength="255">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="mp-description">Descripción física</label>
                            <textarea class="form-control" id="mp-description" name="physical_description" rows="2" maxlength="1000"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="mp-clothing">Vestimenta</label>
                            <textarea class="form-control" id="mp-clothing" name="clothing" rows="2" maxlength="1000"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="mp-notes">Notas</label>
                            <textarea class="form-control" id="mp-notes" name="notes" rows="2" maxlength="1000"></textarea>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Guardar desaparecido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="missing-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Desaparecidos del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-missing-new" data-bs-toggle="modal" data-bs-target="#missing-form-modal">Agregar desaparecido</button>
                </div>
                <div class="table-responsive">
                    <table id="missing-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                                            <th></th>
                                <th>Nombre</th>
                                <th>Sexo</th>
                                <th>Edad</th>
                                <th>Última vez visto</th>
                                <th>Descripción</th>
                                <th>Registrado</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="aggressor-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nuevo agresor de violencia de género <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="aggressor-form" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ag-first-name">Nombre</label>
                            <input type="text" class="form-control" id="ag-first-name" name="first_name" maxlength="120" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ag-second-name">Segundo nombre</label>
                            <input type="text" class="form-control" id="ag-second-name" name="second_name" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ag-paternal">Apellido paterno</label>
                            <input type="text" class="form-control" id="ag-paternal" name="paternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ag-maternal">Apellido materno</label>
                            <input type="text" class="form-control" id="ag-maternal" name="maternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ag-sex">Sexo</label>
                            <select class="form-select" id="ag-sex" name="sex">
                                <option value="">Selecciona…</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="No especificado">No especificado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ag-age">Edad</label>
                            <input type="text" inputmode="numeric" class="form-control" id="ag-age" name="age" maxlength="3" placeholder="0 a 120">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="ag-notes">Notas</label>
                            <textarea class="form-control" id="ag-notes" name="notes" rows="2" maxlength="1000"></textarea>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Guardar agresor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="aggressor-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Agresores de violencia de género del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-aggressor-new" data-bs-toggle="modal" data-bs-target="#aggressor-form-modal">Agregar agresor</button>
                </div>
                <div class="table-responsive">
                    <table id="aggressor-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                                            <th></th>
                                <th>Nombre</th>
                                <th>Sexo</th>
                                <th>Edad</th>
                                <th>Registrado</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="formats-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Formatos</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="formats-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Formato</th>
                                <th>Descripción</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<button type="button" class="d-none" id="dup-select-open" data-bs-toggle="modal" data-bs-target="#dup-select-modal"></button>
<div class="modal fade" id="dup-select-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Elige el incidente original</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label" for="dup-select-folio">Folio</label>
                        <input type="text" class="form-control" id="dup-select-folio" autocomplete="off">
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label" for="dup-select-from">Desde</label>
                        <input type="date" class="form-control" id="dup-select-from">
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label" for="dup-select-to">Hasta</label>
                        <input type="date" class="form-control" id="dup-select-to">
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="dup-select-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Ubicación</th>
                                <th>Reportante</th>
                                <th>Prioridad</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link" data-bs-dismiss="modal">Volver</button>
                <button type="button" class="btn btn-primary" id="dup-select-confirm" disabled>Confirmar selección</button>
            </div>
        </div>
    </div>
</div>
<button type="button" class="d-none" id="audit-open" data-bs-toggle="modal" data-bs-target="#audit-modal"></button>
<div class="modal fade" id="audit-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Auditoría del incidente</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="audit-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th>Fecha y hora</th>
                                <th>Usuario</th>
                                <th>Acción</th>
                                <th>Registro</th>
                                <th>Antes</th>
                                <th>Después</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="attachment-preview-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <h3 class="modal-title text-white" id="attachment-preview-title"></h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center">
                <img id="attachment-preview-img" alt="" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
        </div>
    </div>
</div>
<div class="modal fade floating-modal" id="attachment-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nuevo adjunto <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="attachment-form" autocomplete="off" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="attachment-file">Archivo</label>
                        <input type="file" class="form-control" id="attachment-file" name="file" required
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,.txt">
                        <div class="form-hint">Máximo 5 MB. Formatos: PDF, JPG, PNG, Word, Excel y TXT.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="attachment-description">Descripción</label>
                        <input type="text" class="form-control" id="attachment-description" name="description" maxlength="255" required>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Subir adjunto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="attachment-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Adjuntos del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-attach-new" data-bs-toggle="modal" data-bs-target="#attachment-form-modal">Agregar adjunto</button>
                </div>
                <div class="table-responsive">
                    <table id="attachment-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                                            <th></th>
                                <th>Archivo</th>
                                <th>Descripción</th>
                                <th>Tamaño</th>
                                <th>Subido</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Opciones de los catálogos de Extorsiones (el valor es el id; el texto, el nombre).
?>
<div class="modal fade floating-modal" id="extortion-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nueva extorsión <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="extortion-form" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-occurred_at">Fecha y hora</label>
                            <input type="datetime-local" class="form-control" id="ex-occurred_at" name="occurred_at" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-phone_number">Teléfono de extorsión</label>
                            <input type="text" class="form-control" id="ex-phone_number" name="phone_number" maxlength="20">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-phone_type_id">Tipo de teléfono</label>
                            <select id="ex-phone_type_id" name="phone_type_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['phone_types'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-contact_means_id">Medio de contacto</label>
                            <select id="ex-contact_means_id" name="contact_means_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['contact_means'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-contact_other">Otro medio</label>
                            <input type="text" class="form-control" id="ex-contact_other" name="contact_other" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-extortion_type_id">Tipo de extorsión</label>
                            <select id="ex-extortion_type_id" name="extortion_type_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['extortion_types'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-extortion_other">Otro tipo de extorsión</label>
                            <input type="text" class="form-control" id="ex-extortion_other" name="extortion_other" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-identity_id">Identidad</label>
                            <select id="ex-identity_id" name="identity_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['identities'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-identity_other">Otra identidad</label>
                            <input type="text" class="form-control" id="ex-identity_other" name="identity_other" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-criminal_group">Grupo delictivo</label>
                            <input type="text" class="form-control" id="ex-criminal_group" name="criminal_group" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-delivered_good_id">Bien entregado</label>
                            <select id="ex-delivered_good_id" name="delivered_good_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['delivered_goods'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-goods_value">Valor del bien</label>
                            <input type="text" inputmode="decimal" class="form-control" id="ex-goods_value" name="goods_value" placeholder="0.00">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-bank">Banco</label>
                            <input type="text" class="form-control" id="ex-bank" name="bank" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-account_number">Número de cuenta</label>
                            <input type="text" class="form-control" id="ex-account_number" name="account_number" maxlength="40">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-complainant">Denunciante</label>
                            <input type="text" class="form-control" id="ex-complainant" name="complainant" maxlength="255">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-age">Edad</label>
                            <input type="text" inputmode="numeric" class="form-control" id="ex-age" name="age" maxlength="3" placeholder="0 a 120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-sex">Sexo</label>
                            <select id="ex-sex" name="sex">
                                <option value="">—</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="No especificado">No especificado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-state">Estado</label>
                            <input type="text" class="form-control" id="ex-state" name="state" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="ex-municipality">Municipio</label>
                            <input type="text" class="form-control" id="ex-municipality" name="municipality" maxlength="120">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="ex-narrative">Narración de hechos</label>
                            <textarea class="form-control" id="ex-narrative" name="narrative" rows="4" maxlength="5000" required></textarea>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Guardar extorsión</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="extortion-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Extorsiones del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-extortion-new" data-bs-toggle="modal" data-bs-target="#extortion-form-modal">Agregar extorsión</button>
                </div>
                <div class="table-responsive">
                    <table id="extortion-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                                            <th></th>
                                <th>Fecha y hora</th>
                                <th>Teléfono</th>
                                <th>Tipo de extorsión</th>
                                <th>Medio</th>
                                <th>Identidad</th>
                                <th>Bien</th>
                                <th>Valor</th>
                                <th>Denunciante</th>
                                <th>Municipio</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="units-overview-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Unidades asignadas</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-secondary small mb-2">Actualizado: <span id="units-overview-updated">—</span> · se actualiza cada 5 segundos</div>
                <ul class="nav nav-tabs" id="units-overview-tabs" role="tablist"></ul>
                <div class="tab-content pt-3" id="units-overview-panes"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade floating-modal" id="units-assign-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Asignación de unidades <span class="text-secondary" id="units-assign-corp"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-secondary small mb-2">Actualizado: <span id="units-assign-updated">—</span> · se actualiza cada 5 segundos</div>
                <div class="alert alert-warning d-none" id="units-assign-error" role="alert"></div>
                <div class="table-responsive">
                    <table id="units-assign-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Unidad</th>
                                <th>Estado</th>
                                <th>Folio</th>
                                <th>Asignada</th>
                                <th>Llegó al lugar</th>
                                <th>Terminada</th>
                                <th>En estado</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade floating-modal" id="linked-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Incidentes ligados <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="linked-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Folio</th>
                                <th>Fecha y hora</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Ubicación</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade floating-modal" id="divided-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Incidentes divididos <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="divided-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Corporación</th>
                                <th>Origen</th>
                                <th>Estado</th>
                                <th>Fecha y hora</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="injured-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nuevo herido <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="injured-form" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <?= view('incidents/_catalog_select', ['name' => 'cause_id', 'label' => 'Causa', 'options' => $catalogOptions['injury_causes'], 'cols' => 'col-12 col-md-6']) ?>
                        <div class="col-6 col-md-3">
                            <label class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="result_flag" value="1">
                                <span class="form-check-label">Resultado</span>
                            </label>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="inj-description">Descripción</label>
                            <textarea class="form-control" id="inj-description" name="description" rows="2" maxlength="2000"></textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-unit">Unidad</label>
                            <input type="text" class="form-control" id="inj-unit" name="unit" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-base">Base</label>
                            <input type="text" class="form-control" id="inj-base" name="base" maxlength="120">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Datos del lesionado</h4></div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-injured_first_name">Nombre</label>
                            <input type="text" class="form-control" id="inj-injured_first_name" name="injured_first_name" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-injured_paternal_surname">Apellido paterno</label>
                            <input type="text" class="form-control" id="inj-injured_paternal_surname" name="injured_paternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-injured_maternal_surname">Apellido materno</label>
                            <input type="text" class="form-control" id="inj-injured_maternal_surname" name="injured_maternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-injured_address">Dirección</label>
                            <input type="text" class="form-control" id="inj-injured_address" name="injured_address" maxlength="255">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Datos del doctor</h4></div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="inj-doctor_first_name">Nombre</label>
                            <input type="text" class="form-control" id="inj-doctor_first_name" name="doctor_first_name" maxlength="120">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="inj-doctor_paternal_surname">Apellido paterno</label>
                            <input type="text" class="form-control" id="inj-doctor_paternal_surname" name="doctor_paternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="inj-doctor_maternal_surname">Apellido materno</label>
                            <input type="text" class="form-control" id="inj-doctor_maternal_surname" name="doctor_maternal_surname" maxlength="120">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Datos del paramédico</h4></div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="inj-paramedic_first_name">Nombre</label>
                            <input type="text" class="form-control" id="inj-paramedic_first_name" name="paramedic_first_name" maxlength="120">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="inj-paramedic_paternal_surname">Apellido paterno</label>
                            <input type="text" class="form-control" id="inj-paramedic_paternal_surname" name="paramedic_paternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="inj-paramedic_maternal_surname">Apellido materno</label>
                            <input type="text" class="form-control" id="inj-paramedic_maternal_surname" name="paramedic_maternal_surname" maxlength="120">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Caso</h4></div>
                        <?= view('incidents/_catalog_select', ['name' => 'person_type_id', 'label' => 'Tipo de persona', 'options' => $catalogOptions['person_types'], 'cols' => 'col-12 col-md-6']) ?>
                        <?= view('incidents/_catalog_select', ['name' => 'custody_id', 'label' => 'Custodia', 'options' => $catalogOptions['custodies'], 'cols' => 'col-12 col-md-6']) ?>
                        <?= view('incidents/_catalog_select', ['name' => 'weapon_id', 'label' => 'Arma', 'options' => $catalogOptions['weapons'], 'cols' => 'col-12 col-md-6']) ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-age">Edad</label>
                            <input type="text" inputmode="numeric" class="form-control" id="inj-age" name="age" maxlength="3" placeholder="0 a 120">
                        </div>
                        <?= view('incidents/_catalog_select', ['name' => 'role_id', 'label' => 'Rol', 'options' => $catalogOptions['injury_roles'], 'cols' => 'col-12 col-md-6']) ?>
                        <?= view('incidents/_catalog_select', ['name' => 'injury_id', 'label' => 'Lesión', 'options' => $catalogOptions['injuries'], 'cols' => 'col-12 col-md-6']) ?>
                        <div class="col-6 col-md-3">
                            <label class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="death_flag" value="1">
                                <span class="form-check-label">Muerte</span>
                            </label>
                        </div>
                        <?= view('incidents/_catalog_select', ['name' => 'illness_id', 'label' => 'Enfermedad', 'options' => $catalogOptions['illnesses'], 'cols' => 'col-12 col-md-6']) ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-transfer">Traslado</label>
                            <input type="text" class="form-control" id="inj-transfer" name="transfer" maxlength="255">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-report">Reporte</label>
                            <input type="text" class="form-control" id="inj-report" name="report" maxlength="255">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="drugs_flag" value="1">
                                <span class="form-check-label">Drogas</span>
                            </label>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="alcohol_flag" value="1">
                                <span class="form-check-label">Alcohol</span>
                            </label>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-sex">Sexo</label>
                            <select id="inj-sex" name="sex">
                                <option value="">—</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="No especificado">No especificado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-transfer_started_at">Inicio del traslado</label>
                            <input type="datetime-local" class="form-control" id="inj-transfer_started_at" name="transfer_started_at">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-hospital_arrival_at">Llegada al hospital</label>
                            <input type="datetime-local" class="form-control" id="inj-hospital_arrival_at" name="hospital_arrival_at">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="inj-transfer_reason">Motivo del traslado</label>
                            <input type="text" class="form-control" id="inj-transfer_reason" name="transfer_reason" maxlength="255">
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Guardar herido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="injured-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Heridos del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-injured-new" data-bs-toggle="modal" data-bs-target="#injured-form-modal">Agregar herido</button>
                </div>
                <div class="table-responsive">
                    <table id="injured-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                                            <th></th>
                                <th>Causa</th>
                                <th>Lesionado</th>
                                <th>Edad</th>
                                <th>Sexo</th>
                                <th>Lesión</th>
                                <th>Muerte</th>
                                <th>Registrado</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="detained-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nuevo detenido <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="detained-form" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <div class="col-12"><h4 class="mb-0">Datos del detenido</h4></div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="det-first_name">Nombre</label>
                            <input type="text" class="form-control" id="det-first_name" name="first_name" maxlength="120" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="det-paternal_surname">Apellido paterno</label>
                            <input type="text" class="form-control" id="det-paternal_surname" name="paternal_surname" maxlength="120">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="det-maternal_surname">Apellido materno</label>
                            <input type="text" class="form-control" id="det-maternal_surname" name="maternal_surname" maxlength="120">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-unit_id">Unidad</label>
                            <select id="det-unit_id" name="unit_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['units'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['code']) ?> · <?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-officer_id">Oficial</label>
                            <select id="det-officer_id" name="officer_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['officers'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc(trim($option['first_name'] . ' ' . $option['paternal_surname'] . ' ' . $option['maternal_surname'])) ?> · <?= esc($option['charge']) ?> (<?= esc($option['corp']) ?>)</option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-occurred_at">Fecha y hora</label>
                            <input type="datetime-local" class="form-control" id="det-occurred_at" name="occurred_at" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-sex">Sexo</label>
                            <select id="det-sex" name="sex">
                                <option value="">—</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="No especificado">No especificado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-birth_date">Fecha de nacimiento</label>
                            <input type="date" class="form-control" id="det-birth_date" name="birth_date">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-age">Edad (calculada)</label>
                            <input type="text" class="form-control" id="det-age" readonly>
                        </div>
                        <?= view('incidents/_catalog_select', ['name' => 'marital_status_id', 'label' => 'Estado civil', 'options' => $catalogOptions['marital_statuses'], 'cols' => 'col-12 col-md-6']) ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-phone">Teléfono</label>
                            <input type="text" class="form-control" id="det-phone" name="phone" maxlength="20">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-alias">Alias</label>
                            <input type="text" class="form-control" id="det-alias" name="alias" maxlength="120">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="lgbt_flag" value="1">
                                <span class="form-check-label">LGBT+</span>
                            </label>
                        </div>
                        <?= view('incidents/_catalog_select', ['name' => 'schooling_id', 'label' => 'Escolaridad', 'options' => $catalogOptions['schooling_levels'], 'cols' => 'col-12 col-md-6']) ?>
                        <?= view('incidents/_catalog_select', ['name' => 'occupation_id', 'label' => 'Ocupación', 'options' => $catalogOptions['occupations'], 'cols' => 'col-12 col-md-6']) ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-ine">INE</label>
                            <input type="text" class="form-control" id="det-ine" name="ine" maxlength="30">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-curp">CURP</label>
                            <input type="text" class="form-control" id="det-curp" name="curp" maxlength="18">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Tatuajes</h4></div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-tattoo_location">Ubicación</label>
                            <input type="text" class="form-control" id="det-tattoo_location" name="tattoo_location" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-tattoo_description">Descripción</label>
                            <input type="text" class="form-control" id="det-tattoo_description" name="tattoo_description" maxlength="1000">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Cicatrices</h4></div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-scar_location">Ubicación</label>
                            <input type="text" class="form-control" id="det-scar_location" name="scar_location" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-scar_description">Descripción</label>
                            <input type="text" class="form-control" id="det-scar_description" name="scar_description" maxlength="1000">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Dirección de detención</h4></div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-detention_address">Dirección</label>
                            <input type="text" class="form-control" id="det-detention_address" name="detention_address" maxlength="255">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-detention_colony">Colonia</label>
                            <input type="text" class="form-control" id="det-detention_colony" name="detention_colony" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-detention_municipality">Municipio</label>
                            <input type="text" class="form-control" id="det-detention_municipality" name="detention_municipality" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-detention_place_info">Información del lugar</label>
                            <input type="text" class="form-control" id="det-detention_place_info" name="detention_place_info" maxlength="1000">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Lugar de origen del detenido</h4></div>
                        <?= view('incidents/_catalog_select', ['name' => 'origin_country_id', 'label' => 'País', 'options' => $catalogOptions['countries'], 'cols' => 'col-12 col-md-6']) ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-origin_state">Estado</label>
                            <input type="text" class="form-control" id="det-origin_state" name="origin_state" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-origin_municipality">Municipio</label>
                            <input type="text" class="form-control" id="det-origin_municipality" name="origin_municipality" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-origin_city">Ciudad</label>
                            <input type="text" class="form-control" id="det-origin_city" name="origin_city" maxlength="120">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-origin_street">Calle</label>
                            <input type="text" class="form-control" id="det-origin_street" name="origin_street" maxlength="120">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="det-origin_ext_number">No. ext.</label>
                            <input type="text" class="form-control" id="det-origin_ext_number" name="origin_ext_number" maxlength="20">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="det-origin_int_number">No. int.</label>
                            <input type="text" class="form-control" id="det-origin_int_number" name="origin_int_number" maxlength="20">
                        </div>

                        <div class="col-12 mt-3"><h4 class="mb-0">Familiar de contacto del detenido</h4></div>
                        <div class="col-12">
                            <label class="form-check">
                                <input class="form-check-input" type="checkbox" name="contact_provided_flag" value="1">
                                <span class="form-check-label">Proporcionó familiar de contacto</span>
                            </label>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-contact_name">Nombre</label>
                            <input type="text" class="form-control" id="det-contact_name" name="contact_name" maxlength="160">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-contact_phone">Teléfono de contacto</label>
                            <input type="text" class="form-control" id="det-contact_phone" name="contact_phone" maxlength="20">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="det-contact_relationship">Parentesco</label>
                            <input type="text" class="form-control" id="det-contact_relationship" name="contact_relationship" maxlength="80">
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Guardar detenido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="detained-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Detenidos del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-detained-new" data-bs-toggle="modal" data-bs-target="#detained-form-modal">Agregar detenido</button>
                </div>
                <div class="table-responsive">
                    <table id="detained-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                                            <th></th>
                                <th>Nombre</th>
                                <th>Unidad</th>
                                <th>Oficial</th>
                                <th>Fecha y hora</th>
                                <th>Edad</th>
                                <th>Sexo</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="vehicle-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nuevo vehículo <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="vehicle-form" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-plate">Placa</label>
                            <input type="text" class="form-control" id="veh-plate" name="plate" maxlength="20">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-plate_state_id">Estado que emite la placa</label>
                            <select id="veh-plate_state_id" name="plate_state_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['vehicle_plate_states'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-vehicle_type_id">Tipo</label>
                            <select id="veh-vehicle_type_id" name="vehicle_type_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['vehicle_types'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-color">Color</label>
                            <input type="text" class="form-control" id="veh-color" name="color" maxlength="60">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-brand_id">Marca</label>
                            <select id="veh-brand_id" name="brand_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['vehicle_brands'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-model">Modelo</label>
                            <input type="text" class="form-control" id="veh-model" name="model" maxlength="80">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-year">Año</label>
                            <input type="text" inputmode="numeric" class="form-control" id="veh-year" name="year" maxlength="4" placeholder="Ej. 2019">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="veh-serial_number">Número de serie</label>
                            <input type="text" class="form-control" id="veh-serial_number" name="serial_number" maxlength="40">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="veh-physical_description">Características físicas</label>
                            <textarea class="form-control" id="veh-physical_description" name="physical_description" rows="3" maxlength="1000"></textarea>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Guardar vehículo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="vehicle-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Vehículos del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-vehicle-new" data-bs-toggle="modal" data-bs-target="#vehicle-form-modal">Agregar vehículo</button>
                </div>
                <div class="table-responsive">
                    <table id="vehicle-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                                            <th></th>
                                <th>Placa</th>
                                <th>Estado</th>
                                <th>Vehículo</th>
                                <th>Color</th>
                                <th>Tipo</th>
                                <th>Registrado</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade floating-modal" id="stolen-form-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nuevo vehículo robado <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="stolen-form" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-plate">Placa</label>
                            <input type="text" class="form-control" id="sv-plate" name="plate" maxlength="20">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-plate_state_id">Estado que emite la placa</label>
                            <select id="sv-plate_state_id" name="plate_state_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['vehicle_plate_states'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-vehicle_type_id">Tipo</label>
                            <select id="sv-vehicle_type_id" name="vehicle_type_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['vehicle_types'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-color">Color</label>
                            <input type="text" class="form-control" id="sv-color" name="color" maxlength="60">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-brand_id">Marca</label>
                            <select id="sv-brand_id" name="brand_id">
                                <option value="">—</option>
                                <?php foreach ($catalogOptions['vehicle_brands'] as $option) : ?>
                                    <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-model">Modelo</label>
                            <input type="text" class="form-control" id="sv-model" name="model" maxlength="80">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-year">Año</label>
                            <input type="text" inputmode="numeric" class="form-control" id="sv-year" name="year" maxlength="4" placeholder="Ej. 2019">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="sv-serial_number">Número de serie</label>
                            <input type="text" class="form-control" id="sv-serial_number" name="serial_number" maxlength="40">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="sv-physical_description">Características físicas</label>
                            <textarea class="form-control" id="sv-physical_description" name="physical_description" rows="3" maxlength="1000"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="sv-last_seen">Último lugar donde se vio</label>
                            <input type="text" class="form-control" id="sv-last_seen" name="last_seen" maxlength="255">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="sv-violence" name="stolen_with_violence" value="1">
                                <label class="form-check-label" for="sv-violence">Robado con violencia</label>
                            </div>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Guardar vehículo robado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade floating-modal" id="stolen-list-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Vehículos robados del incidente <span class="text-secondary js-modal-folio"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary js-vehicle-new" data-bs-toggle="modal" data-bs-target="#stolen-form-modal">Agregar vehículo robado</button>
                </div>
                <div class="table-responsive">
                    <table id="stolen-list-table" class="table table-vcenter table-hover card-table w-100">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Placa</th>
                                <th>Estado</th>
                                <th>Vehículo</th>
                                <th>Color</th>
                                <th>Tipo</th>
                                <th>Registrado</th>
                                                            <th>Último lugar visto</th>
                                <th>Con violencia</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script src="<?= base_url('assets/tom-select/tom-select.complete.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap5.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const incidentsUrl = '<?= site_url('incidents') ?>';
        const tabsNav = document.getElementById('work-tabs');
        const dispatchActions = document.getElementById('dispatch-actions');
        const captureFinish = document.getElementById('capture-finish');

        // Cerrar como duplicado: tabla de incidentes (filtros por folio y fechas) para elegir el original.
        const dupModal = document.getElementById('dup-select-modal');
        const dupTable = new DataTable('#dup-select-table', {
            data: [],
            paging: false,
            searching: false,
            order: [],
            createdRow: (tr, row) => {
                tr.style.cursor = 'pointer';
                tr.dataset.id = row.id;
            },
            columns: [
                { data: 'folio', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() },
                { data: 'time', render: DataTable.render.text() },
                { data: 'type', render: DataTable.render.text() },
                { data: 'status', render: DataTable.render.text() },
                { data: 'location', render: DataTable.render.text() },
                { data: 'reporter', render: DataTable.render.text() },
                { data: 'priority', render: DataTable.render.text() },
            ],
        });
        const dupConfirm = document.getElementById('dup-select-confirm');
        let dupSelected = null;
        let dupResolve = null;

        const loadDupRows = async () => {
            const params = new URLSearchParams({
                folio: document.getElementById('dup-select-folio').value.trim(),
                from: document.getElementById('dup-select-from').value,
                to: document.getElementById('dup-select-to').value,
            });
            if (serviceParam !== null) params.set('service', serviceParam);

            try {
                const response = await fetch(`${incidentsUrl}/buscar?${params}`, { headers: { Accept: 'application/json' } });
                const data = await response.json();
                dupTable.clear().rows.add((data.rows ?? []).map((row) => ({
                    id: row.id,
                    folio: row.folio,
                    date: row.date,
                    time: row.time,
                    type: row.type,
                    status: row.status,
                    location: row.location,
                    reporter: row.reporter,
                    priority: row.priority ?? '—',
                }))).draw(false);
            } catch (error) {
                alert('Sin conexión: no se pudieron buscar los incidentes.');
            }

            dupSelected = null;
            dupConfirm.disabled = true;
        };

        // Devuelve el id del incidente original elegido, o null si se cancela.
        const pickOriginal = () => new Promise((resolve) => {
            dupResolve = resolve;
            ['dup-select-folio', 'dup-select-from', 'dup-select-to'].forEach((id) => { document.getElementById(id).value = ''; });
            document.getElementById('dup-select-open').click();
            loadDupRows();
        });

        let dupFolioTimer = null;
        ['dup-select-folio'].forEach((id) => document.getElementById(id).addEventListener('input', () => {
            clearTimeout(dupFolioTimer);
            dupFolioTimer = setTimeout(loadDupRows, 300);
        }));
        ['dup-select-from', 'dup-select-to'].forEach((id) => document.getElementById(id).addEventListener('change', loadDupRows));

        document.getElementById('dup-select-table').addEventListener('click', (event) => {
            const row = event.target.closest('tr[data-id]');
            if (!row) return;

            document.querySelectorAll('#dup-select-table tbody tr').forEach((tr) => tr.classList.remove('table-active'));
            row.classList.add('table-active');
            dupSelected = row.dataset.id;
            dupConfirm.disabled = false;
        });

        dupConfirm.addEventListener('click', () => {
            const resolve = dupResolve;
            dupResolve = null;
            resolve?.(dupSelected);
            dupModal.querySelector('.btn-close').click();
        });

        dupModal.addEventListener('hidden.bs.modal', () => {
            const resolve = dupResolve;
            dupResolve = null;
            resolve?.(null);
        });

        const formatsButton = document.getElementById('formats-open');

        // "Terminar captura" está arriba, junto a Búsqueda; aparece solo con una pestaña en captura que el usuario puede terminar.
        const updateCaptureFinish = (pane) => {
            captureFinish.classList.toggle('d-none', !pane?.querySelector('.js-capture-submit'));
            // Formatos: solo con un incidente que puedes gestionar (despachador responsable, supervisor o superadmin).
            formatsButton.classList.toggle('d-none', !pane?.querySelector('form[data-formats="1"]'));
        };

        // Lee la pestaña activa (no depende solo del evento de Bootstrap).
        const refreshCaptureFinish = () => {
            const active = tabsNav.querySelector('a.nav-link.active');
            updateCaptureFinish(active ? document.getElementById(active.getAttribute('href').replace('#', '')) : null);
        };
        tabsNav.addEventListener('click', () => setTimeout(refreshCaptureFinish));

        // Cada pestaña recuerda dónde estaba al desplazarse; al volver, se retoma en la misma sección.
        const tabScroll = new Map();
        const tabPaneId = (link) => link?.getAttribute('href')?.replace('#', '') ?? null;

        tabsNav.addEventListener('hide.bs.tab', (event) => {
            const id = tabPaneId(event.target);
            if (id) tabScroll.set(id, window.scrollY);
        });

        tabsNav.addEventListener('shown.bs.tab', (event) => {
            const y = tabScroll.get(tabPaneId(event.target));
            if (y !== undefined) requestAnimationFrame(() => window.scrollTo({ top: y }));
        });

        captureFinish.addEventListener('click', () => {
            const active = tabsNav.querySelector('a.nav-link.active');
            const pane = active ? document.getElementById(active.getAttribute('href').replace('#', '')) : null;
            pane?.querySelector('.js-capture-submit')?.click();
        });
        // Servicio de emergencia de la vista: el del usuario, o el elegido en el menú (el servidor decide).
        const serviceParam = <?= json_encode($serviceId) ?>;
        const serviceQuery = serviceParam === null ? '' : `?service=${serviceParam}`;
        const tabsContent = document.getElementById('work-tab-content');
        const noTabs = document.getElementById('no-tabs');
        // Búsqueda de incidentes: el modal consulta el servidor; clic en un registro abre su pestaña.
        const searchForm = document.getElementById('incident-search-form');

        // Tipo de incidente: mismo selector que el formulario (búsqueda remota de tipos).
        const searchType = new TomSelect('#search-type', {
            maxItems: 1,
            allowEmptyOption: true,
            valueField: 'value',
            labelField: 'text',
            searchField: ['text'],
            preload: 'focus',
            load(query, callback) {
                fetch(`${incidentsUrl}/options/types?q=${encodeURIComponent(query)}`, { headers: { Accept: 'application/json' } })
                    .then((response) => response.json())
                    .then(callback)
                    .catch(() => callback());
            },
        });
        const searchSummary = document.getElementById('incident-search-summary');
        const searchModal = document.getElementById('incident-search-modal');

        // Tabla de resultados con DataTables: orden, búsqueda y paginación sobre los resultados cargados (máximo 100).
        const searchTable = new DataTable('#incident-search-table', {
            data: [],
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-nowrap',
                    // Los despachos (hijos) no se ligan: solo los incidentes base.
                    render: (value, type, row) => type === 'display' && !String(row.id).startsWith('d')
                        ? `<button type="button" class="btn btn-primary btn-sm js-link-incident" data-id="${row.id}">Ligar incidente</button>`
                        : '',
                },
                { data: 'folio', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() },
                { data: 'time', render: DataTable.render.text() },
                { data: 'type', render: DataTable.render.text() },
                { data: 'status', render: DataTable.render.text() },
                { data: 'location', render: DataTable.render.text() },
                { data: 'reporter', render: DataTable.render.text() },
                { data: 'priority' },
            ],
            createdRow: (tr, row) => {
                tr.className = 'js-search-row';
                tr.style.cursor = 'pointer';
                tr.dataset.id = row.id;
                tr.dataset.folio = row.folio;
            },
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: {
                search: 'Buscar en resultados:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin resultados.',
                emptyTable: 'Sin resultados.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        let searchRequest = 0;

        const runSearch = async () => {
            const requestId = ++searchRequest;
            searchSummary.textContent = 'Buscando…';

            try {
                const params = new URLSearchParams(new FormData(searchForm));
                if (serviceParam !== null) params.set('service', serviceParam);
                const response = await fetch(`<?= url_to('incidents.search') ?>?${params}`, { headers: { Accept: 'application/json' } });
                const data = await response.json();

                // Solo se pinta la última búsqueda: una respuesta tardía no sobrescribe una más reciente.
                if (requestId !== searchRequest) return;

                searchTable.clear();
                searchTable.rows.add(data.rows.map((row) => ({ ...row, priority: row.priority ?? '—' })));
                searchTable.draw();

                searchSummary.textContent = `${data.rows.length} resultado(s)`
                    + (data.truncated ? '. Se muestran los primeros 100: refina la búsqueda.' : '.');
            } catch (error) {
                searchSummary.textContent = 'No se pudo completar la búsqueda. Revisa la conexión.';
            }
        };

        // Cada cambio de filtro busca; el texto espera 250 ms para no buscar en cada tecla.
        let searchTimer = null;
        const scheduleSearch = () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(runSearch, 250);
        };

        searchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            scheduleSearch();
        });
        searchForm.addEventListener('input', scheduleSearch);
        searchForm.addEventListener('change', scheduleSearch);

        searchForm.querySelector('.js-search-clear').addEventListener('click', () => {
            searchType.clear(true);
            searchForm.reset();
            runSearch();
        });

        // Al abrir el modal se muestran los incidentes más recientes.
        searchModal.addEventListener('shown.bs.modal', () => {
            if (searchTable.data().count() === 0) runSearch();
        });

        // Clic en un registro: su pestaña se abre (o se selecciona) a la derecha; el modal sigue flotando.
        // Un incidente no se liga consigo mismo: el botón de la fila del incidente activo queda deshabilitado.
        function activeIncidentId() {
            const active = tabsNav.querySelector('a.nav-link.active');
            return active ? active.getAttribute('href').replace('#pane-', '') : null;
        }

        // Incidentes ya ligados con el activo: no se pueden volver a ligar.
        let linkedIds = new Set();
        let linkedForId = null;

        function markLinkButtons() {
            const activeId = activeIncidentId();

            document.querySelectorAll('#incident-search-table .js-link-incident').forEach((button) => {
                const same = button.dataset.id === activeId;
                const already = linkedForId === activeId && linkedIds.has(button.dataset.id);
                button.disabled = same || already;
                button.title = same ? 'Es el incidente activo' : (already ? 'Ya está ligado' : '');
            });
        }

        async function refreshLinkedIds() {
            const activeId = activeIncidentId();
            linkedIds = new Set();
            linkedForId = activeId;

            if (activeId !== null) {
                try {
                    const response = await fetch(`${incidentsUrl}/${activeId}/ligados`, { headers: { Accept: 'application/json' } });
                    const rows = await response.json();
                    linkedIds = new Set(rows.map((row) => String(row.id)));
                } catch (error) {
                    // Sin conexión: el servidor sigue impidiendo ligar dos veces.
                }
            }

            markLinkButtons();
        }

        searchTable.on('draw', markLinkButtons);
        searchModal.addEventListener('shown.bs.modal', refreshLinkedIds);
        tabsNav.addEventListener('click', () => setTimeout(refreshLinkedIds));

        // Ligar: une el incidente de la pestaña activa con el de esta fila (vínculo en los dos sentidos).
        const linkIncident = async (targetId) => {
            const active = tabsNav.querySelector('a.nav-link.active');
            const sourceId = active ? active.getAttribute('href').replace('#pane-', '') : null;

            if (sourceId !== null && String(targetId) === sourceId) {
                return;
            }

            if (!sourceId) {
                alert('Abre primero (y selecciona) la pestaña del incidente que quieres ligar.');
                return;
            }

            try {
                const body = new URLSearchParams({ target_id: String(targetId) });
                body.set(csrf.name, csrf.hash);

                const response = await fetch(`${incidentsUrl}/${sourceId}/ligados`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    alert('El servidor no pudo ligar los incidentes.');
                    return;
                }

                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo ligar los incidentes.');
                    return;
                }

                if (!data.created) {
                    alert('Esos incidentes ya estaban ligados.');
                    return;
                }

                // Contadores de Ligados: el del incidente activo, y el del otro si su pestaña está abierta.
                const sourceCounter = document.getElementById(`pane-${sourceId}`)?.querySelector('.js-linked-count');
                if (sourceCounter) sourceCounter.textContent = String(data.count);

                const targetCounter = document.getElementById(`pane-${targetId}`)?.querySelector('.js-linked-count');
                if (targetCounter) targetCounter.textContent = String(Number(targetCounter.value) + 1);

                // Desde ahora ese incidente ya está ligado con el activo: su botón se deshabilita.
                linkedIds.add(String(targetId));
                markLinkButtons();

                notify('Incidentes ligados.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: los incidentes no se ligaron. Vuelve a intentarlo.');
            }
        };

        document.getElementById('incident-search-table').addEventListener('click', (event) => {
            const linkButton = event.target.closest('.js-link-incident');

            if (linkButton) {
                linkIncident(Number(linkButton.dataset.id));
                return;
            }

            const row = event.target.closest('.js-search-row');
            if (!row) return;

            openTab({ id: row.dataset.id, folio: row.dataset.folio }, true, 'busqueda');
        });

        // Desaparecidos: "+" abre el formulario; "Desaparecidos" abre la tabla de registros del incidente.
        const aggressorFormModal = document.getElementById('aggressor-form-modal');
        const aggressorListModal = document.getElementById('aggressor-list-modal');
        const aggressorForm = document.getElementById('aggressor-form');
        let aggressorIncidentId = null;

        const aggressorTable = new DataTable('#aggressor-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-record-edit" data-id="${value}">Editar</button> <button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                { data: 'name', render: DataTable.render.text() },
                { data: 'sex', render: DataTable.render.text() },
                { data: 'age', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin registros.',
                emptyTable: 'Sin registros.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        const loadAggressorList = async () => {
            aggressorTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${aggressorIncidentId}/agresores`, { headers: { Accept: 'application/json' } });
                const rows = await response.json();
                aggressorTable.rows.add(rows);
                aggressorTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los agresores. Revisa la conexión.');
            }
        };

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-aggressor-add');
            const list = event.target.closest('.js-aggressor-list');

            // Los botones abren el modal con sus atributos data-bs-toggle; aquí solo se guarda el incidente.
            if (add) {
                aggressorIncidentId = add.closest('.tab-pane').id.replace('pane-', '');
                aggressorForm.reset();
                setFolioInModal('aggressor-form-modal', add.closest('.tab-pane'));
            } else if (list) {
                aggressorIncidentId = list.closest('.tab-pane').id.replace('pane-', '');
                setFolioInModal('aggressor-list-modal', list.closest('.tab-pane'));
                await loadAggressorList();
            }
        });

        aggressorForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = aggressorForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(aggressorForm.dataset.editUrl || `${incidentsUrl}/${aggressorIncidentId}/agresores`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(aggressorForm),
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar el agresor.');
                    return;
                }

                // El contador de la pestaña del incidente se actualiza con el total guardado.
                const counter = document.getElementById(`pane-${aggressorIncidentId}`)?.querySelector('.js-aggressor-count');
                if (counter) counter.textContent = String(data.count);

                aggressorFormModal.querySelector('.btn-close').click();
                notify('Agresor guardado.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: el agresor no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Adjuntos: "+" abre el formulario de subida; "Adjuntos" abre la tabla del incidente. Límite: 5 MB.
        const missingFormModal = document.getElementById('missing-form-modal');
        const missingListModal = document.getElementById('missing-list-modal');
        const missingForm = document.getElementById('missing-form');
        let missingIncidentId = null;

        const missingTable = new DataTable('#missing-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-record-edit" data-id="${value}">Editar</button> <button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                { data: 'name', render: DataTable.render.text() },
                { data: 'sex', render: DataTable.render.text() },
                { data: 'age', render: DataTable.render.text() },
                { data: 'last_seen', render: DataTable.render.text() },
                { data: 'description', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin registros.',
                emptyTable: 'Sin registros.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        const loadMissingList = async () => {
            missingTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${missingIncidentId}/desaparecidos`, { headers: { Accept: 'application/json' } });
                const rows = await response.json();
                missingTable.rows.add(rows);
                missingTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los desaparecidos. Revisa la conexión.');
            }
        };

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-missing-add');
            const list = event.target.closest('.js-missing-list');

            // Los botones abren el modal con sus atributos data-bs-toggle; aquí solo se guarda el incidente.
            if (add) {
                missingIncidentId = add.closest('.tab-pane').id.replace('pane-', '');
                missingForm.reset();
                setFolioInModal('missing-form-modal', add.closest('.tab-pane'));
            } else if (list) {
                missingIncidentId = list.closest('.tab-pane').id.replace('pane-', '');
                setFolioInModal('missing-list-modal', list.closest('.tab-pane'));
                await loadMissingList();
            }
        });

        missingForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = missingForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(missingForm.dataset.editUrl || `${incidentsUrl}/${missingIncidentId}/desaparecidos`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(missingForm),
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar el desaparecido.');
                    return;
                }

                // El contador de la pestaña del incidente se actualiza con el total guardado.
                const counter = document.getElementById(`pane-${missingIncidentId}`)?.querySelector('.js-missing-count');
                if (counter) counter.textContent = String(data.count);

                missingFormModal.querySelector('.btn-close').click();
                notify('Desaparecido guardado.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: el desaparecido no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Adjuntos: "+" abre el formulario de subida; "Adjuntos" abre la tabla del incidente. Límite: 5 MB.
        const ATTACHMENT_MAX_BYTES = 5 * 1024 * 1024;
        const attachmentForm = document.getElementById('attachment-form');
        const attachmentFile = document.getElementById('attachment-file');
        let attachmentIncidentId = null;

        const attachmentPreview = document.getElementById('attachment-preview-modal');
        attachmentPreview.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            document.getElementById('attachment-preview-img').src = trigger.dataset.url;
            document.getElementById('attachment-preview-title').textContent = trigger.dataset.name;
        });
        attachmentPreview.addEventListener('hidden.bs.modal', () => {
            document.getElementById('attachment-preview-img').removeAttribute('src');
        });

        const attachmentTable = new DataTable('#attachment-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                {
                    data: 'name',
                    render: (name, type, row) => {
                        if (type !== 'display') return name;
                        // Imágenes: miniatura que abre la vista a pantalla completa; otros archivos: enlace de descarga.
                        if (row.image) {
                            return `<button type="button" class="btn btn-link p-0 border-0 js-attach-preview" data-bs-toggle="modal" data-bs-target="#attachment-preview-modal" data-url="${escapeHtml(row.url)}" data-name="${escapeHtml(name)}" title="${escapeHtml(name)}"><img src="${escapeHtml(row.url)}" alt="${escapeHtml(name)}" loading="lazy" style="height: 56px; width: auto; max-width: 120px; object-fit: cover; border-radius: 4px;"></button>`;
                        }
                        return `<a href="${escapeHtml(row.url)}" target="_blank" rel="noopener">${escapeHtml(name)}</a>`;
                    },
                },
                { data: 'description', render: DataTable.render.text() },
                { data: 'size', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin adjuntos.',
                emptyTable: 'Sin adjuntos.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        const loadAttachmentList = async () => {
            attachmentTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${attachmentIncidentId}/adjuntos`, { headers: { Accept: 'application/json' } });
                attachmentTable.rows.add(await response.json());
                attachmentTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los adjuntos. Revisa la conexión.');
            }
        };

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-attach-add');
            const list = event.target.closest('.js-attach-list');

            if (add) {
                attachmentIncidentId = add.closest('.tab-pane').id.replace('pane-', '');
                attachmentForm.reset();
                setFolioInModal('attachment-form-modal', add.closest('.tab-pane'));
            } else if (list) {
                attachmentIncidentId = list.closest('.tab-pane').id.replace('pane-', '');
                setFolioInModal('attachment-list-modal', list.closest('.tab-pane'));
                await loadAttachmentList();
            }
        });

        attachmentForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const file = attachmentFile.files[0];
            if (!attachmentForm.dataset.editUrl && !file) {
                alert('Selecciona un archivo.');
                return;
            }

            if (file && file.size > ATTACHMENT_MAX_BYTES) {
                alert('El archivo supera el límite de 5 MB.');
                return;
            }

            const button = attachmentForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(attachmentForm.dataset.editUrl || `${incidentsUrl}/${attachmentIncidentId}/adjuntos`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(attachmentForm),
                });

                // Si el servidor rechaza el archivo antes de llegar a la aplicación, la respuesta no es JSON.
                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    alert('El servidor no aceptó el archivo. Revisa su tamaño y el formato.');
                    return;
                }

                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo subir el adjunto.');
                    return;
                }

                const counter = document.getElementById(`pane-${attachmentIncidentId}`)?.querySelector('.js-attach-count');
                if (counter) counter.textContent = String(data.count);

                attachmentFile.value = '';
                attachmentFormDone();
                notify('Adjunto subido.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: el adjunto no se subió. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        const attachmentFormDone = () => {
            document.querySelector('#attachment-form-modal .btn-close').click();
        };

        // Al abrir o cerrar un panel flotante, se libera el scroll de la página. Bootstrap puede dejarlo bloqueado
        // cuando un panel se cierra por abrir otro: los paneles flotantes no necesitan bloquear la página.
        // Muestra en el encabezado del modal el folio del incidente de la pestaña desde la que se abrió.
        const setFolioInModal = (modalId, pane) => {
            const folio = pane?.querySelector('.h2')?.textContent.trim() ?? '';
            document.querySelectorAll(`#${modalId} .js-modal-folio`).forEach((element) => {
                element.textContent = folio ? `· Folio ${folio}` : '';
            });
        };

        const releasePageScroll = () => {
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        };

        document.querySelectorAll('.floating-modal, #incident-search-modal').forEach((modal) => {
            modal.addEventListener('show.bs.modal', releasePageScroll);
            modal.addEventListener('shown.bs.modal', releasePageScroll);
            modal.addEventListener('hidden.bs.modal', releasePageScroll);
        });

        // Extorsiones: "+" abre el formulario; "Extorsiones" abre la tabla de registros del incidente.
        const extortionForm = document.getElementById('extortion-form');
        let extortionIncidentId = null;

        // Las listas del formulario tienen buscador (Tom Select).
        extortionForm.querySelectorAll('select').forEach((select) => new TomSelect(select, { maxItems: 1 }));

        const extortionTable = new DataTable('#extortion-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-record-edit" data-id="${value}">Editar</button> <button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                { data: 'date', render: DataTable.render.text() },
                { data: 'phone', render: DataTable.render.text() },
                { data: 'extortion', render: DataTable.render.text() },
                { data: 'contact', render: DataTable.render.text() },
                { data: 'identity', render: DataTable.render.text() },
                { data: 'goods', render: DataTable.render.text() },
                { data: 'value', render: DataTable.render.text() },
                { data: 'complainant', render: DataTable.render.text() },
                { data: 'municipality', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin registros.',
                emptyTable: 'Sin registros.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        const loadExtortionList = async () => {
            extortionTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${extortionIncidentId}/extorsiones`, { headers: { Accept: 'application/json' } });
                extortionTable.rows.add(await response.json());
                extortionTable.draw();
            } catch (error) {
                alert('No se pudieron cargar las extorsiones. Revisa la conexión.');
            }
        };

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-extortion-add');
            const list = event.target.closest('.js-extortion-list');

            if (add) {
                const pane = add.closest('.tab-pane');
                extortionIncidentId = pane.id.replace('pane-', '');
                extortionForm.reset();
                extortionForm.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                setFolioInModal('extortion-form-modal', pane);
            } else if (list) {
                const pane = list.closest('.tab-pane');
                extortionIncidentId = pane.id.replace('pane-', '');
                setFolioInModal('extortion-list-modal', pane);
                await loadExtortionList();
            }
        });

        extortionForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = extortionForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(extortionForm.dataset.editUrl || `${incidentsUrl}/${extortionIncidentId}/extorsiones`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(extortionForm),
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    alert('El servidor no pudo guardar la extorsión.');
                    return;
                }

                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar la extorsión.');
                    return;
                }

                const counter = document.getElementById(`pane-${extortionIncidentId}`)?.querySelector('.js-extortion-count');
                if (counter) counter.textContent = String(data.count);

                document.querySelector('#extortion-form-modal .btn-close').click();
                notify('Extorsión guardada.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: la extorsión no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Unidades asignadas (coordinador): una pestaña por corporación con la tabla de sus unidades y si están
        // asignadas ahora. Se consulta cada 5 s mientras el modal está abierto.
        const unitsOverviewModal = document.getElementById('units-overview-modal');
        const unitsOverviewTabs = document.getElementById('units-overview-tabs');
        const unitsOverviewPanes = document.getElementById('units-overview-panes');
        const unitsOverviewUpdated = document.getElementById('units-overview-updated');
        const unitsOverviewUrl = '<?= url_to('incidents.units.status') ?>';
        const unitsOverviewTables = new Map();
        let unitsOverviewTimer = null;

        function buildUnitsOverview(corporations) {
            corporations.forEach((corporation, index) => {
                const paneId = `units-pane-${corporation.id}`;

                const item = document.createElement('li');
                item.className = 'nav-item';
                item.setAttribute('role', 'presentation');
                const tabButton = document.createElement('button');
                tabButton.className = `nav-link${index === 0 ? ' active' : ''}`;
                tabButton.type = 'button';
                tabButton.setAttribute('role', 'tab');
                tabButton.dataset.bsToggle = 'tab';
                tabButton.dataset.bsTarget = `#${paneId}`;
                tabButton.textContent = corporation.code;
                item.appendChild(tabButton);
                unitsOverviewTabs.appendChild(item);

                const pane = document.createElement('div');
                pane.className = `tab-pane fade${index === 0 ? ' show active' : ''}`;
                pane.id = paneId;
                pane.setAttribute('role', 'tabpanel');
                pane.innerHTML = '<div class="table-responsive"><table class="table table-vcenter table-hover w-100"><thead><tr>'
                    + '<th>Unidad</th><th>Estado</th><th>Folio</th><th>Corporación del despacho</th><th>Inicio</th><th>En estado</th>'
                    + '</tr></thead><tbody></tbody></table></div>';
                unitsOverviewPanes.appendChild(pane);

                unitsOverviewTables.set(corporation.id, new DataTable(pane.querySelector('table'), {
                    data: [],
                    createdRow: (tr, row) => {
                        if (!row.ref) return;
                        tr.className = 'js-unit-row';
                        tr.style.cursor = 'pointer';
                        tr.dataset.ref = row.ref;
                        tr.dataset.folio = row.folio;
                    },
                    columns: [
                        { data: 'label', render: DataTable.render.text() },
                        {
                            data: 'status',
                            render: (value, type, row) => type === 'display'
                                ? `<span class="badge ${row.busy ? 'bg-warning-lt' : 'bg-success-lt'}">${value}</span>`
                                : value,
                        },
                        { data: 'folio', render: DataTable.render.text() },
                        { data: 'corporation', render: DataTable.render.text() },
                        { data: 'since', render: DataTable.render.text() },
                        {
                            data: 'elapsed',
                            render: (value, type) => type === 'display'
                                ? (value ? `<span class="js-status-since" data-since="${value}">—</span>` : '—')
                                : (value ?? 0),
                        },
                    ],
                    order: [[0, 'asc']],
                    pageLength: 10,
                    lengthMenu: [10, 25, 50],
                    language: {
                        search: 'Buscar:',
                        lengthMenu: 'Mostrar _MENU_ registros',
                        info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                        infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                        infoFiltered: '(filtrado de _MAX_ registros)',
                        zeroRecords: 'Sin unidades.',
                        emptyTable: 'Esta corporación no tiene unidades.',
                        paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
                    },
                }));
            });
        }

        async function loadUnitsOverview() {
            try {
                const response = await fetch(unitsOverviewUrl, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('status');
                const data = await response.json();

                if (unitsOverviewTables.size === 0) buildUnitsOverview(data.corporations);

                data.corporations.forEach((corporation) => {
                    const table = unitsOverviewTables.get(corporation.id);
                    if (!table) return;

                    table.clear();
                    table.rows.add(corporation.units.map((unit) => ({
                        label: `${unit.code} · ${unit.name}`,
                        ref: unit.incident?.id ?? null,
                        busy: unit.busy,
                        status: unit.busy ? 'Asignada' : 'Disponible',
                        folio: unit.incident?.folio ?? '—',
                        corporation: unit.incident?.corporation ?? '—',
                        since: unit.incident?.since ?? '—',
                        elapsed: unit.busy ? (unit.incident.statusSince ?? null) : null,
                    })));
                    table.draw(false);
                });

                unitsOverviewUpdated.textContent = data.generatedAt;
            } catch (error) {
                unitsOverviewUpdated.textContent = 'sin conexión (se reintenta)';
            }
        }

        // Clic en una unidad asignada: abre (o selecciona) la pestaña del despacho que la tiene; el modal sigue abierto.
        unitsOverviewPanes.addEventListener('click', (event) => {
            const row = event.target.closest('.js-unit-row');
            if (!row) return;

            openTab({ id: row.dataset.ref, folio: row.dataset.folio }, true, 'unidades_asignadas');
        });

        // Al cambiar de pestaña, la tabla recalcula sus columnas (estaba oculta al crearse).
        unitsOverviewTabs.addEventListener('shown.bs.tab', (event) => {
            const corporationId = Number(event.target.dataset.bsTarget.replace('#units-pane-', ''));
            unitsOverviewTables.get(corporationId)?.columns.adjust();
        });

        unitsOverviewModal.addEventListener('shown.bs.modal', () => {
            loadUnitsOverview();
            unitsOverviewTimer = setInterval(loadUnitsOverview, 5000);
        });

        unitsOverviewModal.addEventListener('hidden.bs.modal', () => {
            clearInterval(unitsOverviewTimer);
            unitsOverviewTables.forEach((table) => table.destroy());
            unitsOverviewTables.clear();
            unitsOverviewTabs.innerHTML = '';
            unitsOverviewPanes.innerHTML = '';
            unitsOverviewUpdated.textContent = '—';
        });
        // Auditoría del incidente (supervisor y superadmin): registros del incidente y de sus despachos y avisos.
        const auditTable = new DataTable('#audit-table', {
            data: [],
            paging: true,
            pageLength: 25,
            order: [],
            columns: [
                { data: 'date', render: DataTable.render.text() },
                { data: 'user', render: DataTable.render.text() },
                { data: 'action', render: DataTable.render.text() },
                { data: 'record', render: DataTable.render.text() },
                { data: 'before', render: (value) => value ? `<pre class="mb-0 small" style="white-space: pre-wrap; max-width: 320px;">${escapeHtml(value)}</pre>` : '' },
                { data: 'after', render: (value) => value ? `<pre class="mb-0 small" style="white-space: pre-wrap; max-width: 320px;">${escapeHtml(value)}</pre>` : '' },
                { data: 'ip', render: DataTable.render.text() },
            ],
        });

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const open = event.target.closest('.js-audit-open');
            if (!open) return;

            event.preventDefault();
            auditTable.clear().draw(false);

            try {
                const response = await fetch(open.dataset.url, { headers: { Accept: 'application/json' } });
                const data = await response.json();

                if (!response.ok) {
                    alert(data.error || 'No se pudo cargar la auditoría.');
                    return;
                }

                auditTable.rows.add(data).draw(false);
                document.getElementById('audit-open').click();
            } catch (error) {
                alert('Sin conexión: no se pudo cargar la auditoría.');
            }
        });

        // Formatos (PDF) del incidente de la pestaña activa: "Generar" abre el PDF con sus datos.
        const formatsModal = document.getElementById('formats-modal');
        let formatsRef = null;

        const formatsTable = new DataTable('#formats-table', {
            data: [],
            paging: false,
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-format-generate" data-id="${value}">Generar</button>`
                        : '',
                },
                { data: 'name', render: DataTable.render.text() },
                { data: 'description', render: DataTable.render.text() },
            ],
        });

        formatsModal.addEventListener('show.bs.modal', async () => {
            const active = tabsNav.querySelector('a.nav-link.active');
            formatsRef = active ? active.getAttribute('href').replace('#', '').replace('pane-', '') : null;
            formatsTable.clear().draw(false);
            if (!formatsRef) return;

            try {
                const response = await fetch(`${incidentsUrl}/${formatsRef}/formatos`, { headers: { Accept: 'application/json' } });
                const data = await response.json();

                if (!response.ok) {
                    alert(data.error || 'No se pudieron cargar los formatos.');
                    return;
                }

                formatsTable.rows.add(data).draw(false);
            } catch (error) {
                alert('Sin conexión: no se pudieron cargar los formatos.');
            }
        });

        formatsModal.addEventListener('hidden.bs.modal', () => {
            formatsTable.clear().draw(false);
        });

        document.getElementById('formats-table').addEventListener('click', (event) => {
            const generate = event.target.closest('.js-format-generate');
            if (!generate || !formatsRef) return;

            window.open(`${incidentsUrl}/${formatsRef}/formatos/${generate.dataset.id}`, '_blank', 'noopener');
        });

        // Asignación de unidades: todas las unidades de la corporación (despachador: la suya; superadmin: la del despacho abierto).
        // Barra de desplazamiento horizontal también arriba de las tablas de los modales (sincronizada con la de abajo).
        const addTopScroll = (wrapper) => {
            if (wrapper.previousElementSibling?.classList.contains('js-top-scroll')) return;

            const top = document.createElement('div');
            top.className = 'js-top-scroll';
            top.style.overflowX = 'auto';
            top.style.overflowY = 'hidden';
            top.style.height = '22px';
            top.style.position = 'sticky';
            top.style.top = '0';
            top.style.zIndex = '5';
            top.style.background = 'var(--tblr-bg-surface, #fff)';
            top.className = 'js-top-scroll';
            top.innerHTML = '<div style="height: 1px"></div>';
            wrapper.parentNode.insertBefore(top, wrapper);

            const inner = top.firstElementChild;
            const sync = () => { inner.style.width = `${wrapper.scrollWidth}px`; };

            top.addEventListener('scroll', () => { wrapper.scrollLeft = top.scrollLeft; });
            wrapper.addEventListener('scroll', () => { top.scrollLeft = wrapper.scrollLeft; });

            const observer = new ResizeObserver(sync);
            observer.observe(wrapper);
            observer.observe(wrapper.querySelector('table'));
            wrapper.closest('.modal')?.addEventListener('shown.bs.modal', sync);
            sync();
        };

        document.querySelectorAll('.modal .table-responsive').forEach(addTopScroll);

        const unitsAssignModal = document.getElementById('units-assign-modal');
        const unitsAssignError = document.getElementById('units-assign-error');
        const unitsAssignUpdated = document.getElementById('units-assign-updated');
        const unitsAssignCorp = document.getElementById('units-assign-corp');
        let unitsAssignTimer = null;
        let unitsAssignDispatch = '';

        const unitBadge = { asignada: 'bg-blue-lt', llegada: 'bg-warning-lt', terminada: 'bg-secondary-lt' };

        const unitsAssignTable = new DataTable('#units-assign-table', {
            data: [],
            paging: false,
            createdRow: (tr, row) => {
                if (!row.ref) return;
                tr.style.cursor = 'pointer';
                tr.dataset.ref = row.ref;
                tr.dataset.folio = row.folio;
            },
            columns: [
                {
                    data: 'assignmentId',
                    orderable: false,
                    render: (value, type, row) => {
                        if (type !== 'display') return '';
                        if (!row.ref) {
                            return row.canAssign
                                ? `<button type="button" class="btn btn-sm btn-primary js-unit-assign" data-ref="${row.targetRef}" data-unit="${row.id}">Asignar</button>`
                                : '';
                        }
                        const arrive = row.canArrive
                            ? `<button type="button" class="btn btn-sm btn-primary js-unit-arrive" data-ref="${row.ref}" data-assignment="${value}">Llegó al lugar</button>`
                            : '';
                        const finish = row.canFinish
                            ? `<button type="button" class="btn btn-sm btn-primary js-unit-finish" data-ref="${row.ref}" data-assignment="${value}">Terminar</button>`
                            : '';
                        return `<div class="d-flex gap-1 flex-wrap">${arrive}${finish}</div>`;
                    },
                },
                { data: 'label', render: DataTable.render.text() },
                {
                    data: 'status',
                    render: (value, type, row) => type === 'display'
                        ? `<span class="badge ${unitBadge[row.statusKey] ?? 'bg-success-lt'}">${escapeHtml(value)}</span>`
                        : value,
                },
                { data: 'folio', render: DataTable.render.text() },
                { data: 'assigned', render: DataTable.render.text() },
                { data: 'arrived', render: DataTable.render.text() },
                { data: 'finished', render: DataTable.render.text() },
                {
                    data: 'since',
                    render: (value, type) => type === 'display'
                        ? (value ? `<span class="js-status-since" data-since="${value}">—</span>` : '—')
                        : (value ?? 0),
                }],
        });

        const loadUnitsAssign = async () => {
            const query = unitsAssignDispatch ? `?dispatch=${encodeURIComponent(unitsAssignDispatch)}` : '';

            try {
                const response = await fetch(`${incidentsUrl}/unidades-corporacion${query}`, { headers: { Accept: 'application/json' } });
                const data = await response.json();

                if (!response.ok || !data.ok) {
                    unitsAssignError.textContent = data.error || 'No se pudieron cargar las unidades.';
                    unitsAssignError.classList.remove('d-none');
                    unitsAssignTable.clear().draw(false);
                    return;
                }

                // Sin despacho destino (no es un despacho que puedas manejar), se indica cómo habilitar "Asignar".
                unitsAssignError.textContent = data.target ? '' : 'Abre el despacho al que quieres asignar unidades para ver el botón Asignar.';
                unitsAssignError.classList.toggle('d-none', data.target !== null);
                unitsAssignCorp.textContent = `· ${data.corporation.code}`;
                unitsAssignUpdated.textContent = data.generatedAt;
                unitsAssignTable.clear().rows.add(data.units).draw(false);
            } catch (error) {
                unitsAssignError.textContent = 'Sin conexión: no se pudieron cargar las unidades.';
                unitsAssignError.classList.remove('d-none');
            }
        };

        // Al abrir, toma el despacho de la pestaña activa (solo lo usa el superadmin).
        unitsAssignModal.addEventListener('show.bs.modal', () => {
            const active = tabsNav.querySelector('a.nav-link.active');
            const paneId = active ? active.getAttribute('href').replace('#', '') : '';
            unitsAssignDispatch = paneId.startsWith('pane-') ? paneId.replace('pane-', '') : '';
        });

        unitsAssignModal.addEventListener('shown.bs.modal', () => {
            loadUnitsAssign();
            unitsAssignTimer = setInterval(loadUnitsAssign, 5000);
        });

        unitsAssignModal.addEventListener('hidden.bs.modal', () => {
            clearInterval(unitsAssignTimer);
            unitsAssignTable.clear().draw(false);
            unitsAssignError.classList.add('d-none');
            unitsAssignUpdated.textContent = '—';
            unitsAssignCorp.textContent = '';
        });

        // Apoyo psicológico: se guarda sin recargar la pestaña (el texto queda en el campo).
        document.getElementById('work-tab-content').addEventListener('submit', async (event) => {
            const form = event.target;
            if (!form.matches('.js-support-form')) return;

            event.preventDefault();
            const submit = form.querySelector('button[type="submit"]');
            submit.disabled = true;

            try {
                const response = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json' }, body: new FormData(form) });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar el apoyo psicológico.');
                    return;
                }

                notify(data.message);
            } catch (error) {
                alert('Sin conexión: no se pudo guardar el apoyo psicológico. Vuelve a intentarlo.');
            } finally {
                submit.disabled = false;
            }
        });

        // Cambia el estado de una asignación: "Llegó al lugar" o "Terminar" (que libera la unidad).
        const runUnitAction = async (button) => {
            const assign = button.classList.contains('js-unit-assign');
            const finish = button.classList.contains('js-unit-finish');

            if (finish && !confirm('¿Terminar la asignación de esta unidad? Quedará disponible.')) return;

            const body = new URLSearchParams();
            body.set(csrf.name, csrf.hash);
            if (assign) body.set('unit_id', button.dataset.unit);
            button.disabled = true;

            try {
                const url = assign
                    ? `${incidentsUrl}/${button.dataset.ref}/unidades`
                    : `${incidentsUrl}/${button.dataset.ref}/unidades/${button.dataset.assignment}/${finish ? 'liberar' : 'llegada'}`;
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo cambiar el estado de la unidad.');
                    return;
                }

                notify(data.message);
                loadUnitsAssign();

                // Si el despacho tiene su pestaña abierta, se vuelve a abrir con el nuevo estado.
                const pane = document.getElementById(`pane-${button.dataset.ref}`);
                if (pane) {
                    const folio = pane.querySelector('.h2')?.textContent.trim() ?? '';
                    closeTab(pane);
                    await openTab({ id: button.dataset.ref, folio }, true, 'reapertura_unidades');
                }
            } catch (error) {
                alert('Sin conexión: no se pudo cambiar el estado de la unidad. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        };

        // Clic en un botón de estado, o en una unidad en uso: abre (o selecciona) la pestaña del despacho que la tiene.
        document.getElementById('units-assign-table').addEventListener('click', (event) => {
            const action = event.target.closest('.js-unit-arrive, .js-unit-finish, .js-unit-assign');

            if (action) {
                runUnitAction(action);
                return;
            }

            const row = event.target.closest('tr[data-ref]');
            if (!row) return;
            openTab({ id: row.dataset.ref, folio: row.dataset.folio }, true, 'asignacion_unidades');
        });

        // Cronómetro del tiempo en estado de las unidades (tabla de asignación y pestañas).
        setInterval(() => {
            const now = Date.now() / 1000 + serverOffset;

            document.querySelectorAll('.js-status-since').forEach((el) => {
                el.textContent = formatDuration(Math.max(0, now - Number(el.dataset.since)));
            });
        }, 1000);

        // Divididos: todos los hijos de despacho del incidente; clic en una fila abre su pestaña.
        const dividedTable = new DataTable('#divided-list-table', {
            data: [],
            columns: [
                { data: 'folio', render: DataTable.render.text() },
                { data: 'corporation', render: DataTable.render.text() },
                { data: 'origin', render: DataTable.render.text() },
                { data: 'status', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() },
            ],
            createdRow: (tr, row) => {
                tr.className = 'js-divided-row';
                tr.style.cursor = 'pointer';
                tr.dataset.id = row.id;
                tr.dataset.folio = row.folio;
            },
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin incidentes divididos.',
                emptyTable: 'Sin incidentes divididos.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        let dividedIncidentId = null;

        async function loadDividedList() {
            dividedTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${dividedIncidentId}/divididos`, { headers: { Accept: 'application/json' } });
                dividedTable.rows.add(await response.json());
                dividedTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los divididos. Revisa la conexión.');
            }
        }

        document.getElementById('divided-list-table').addEventListener('click', (event) => {
            const row = event.target.closest('.js-divided-row');
            if (!row) return;

            openTab({ id: row.dataset.id, folio: row.dataset.folio }, true, 'divididos');
        });

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const list = event.target.closest('.js-divided-list');
            if (!list) return;

            const pane = list.closest('.tab-pane');
            dividedIncidentId = pane.id.replace('pane-', '');
            setFolioInModal('divided-list-modal', pane);
            await loadDividedList();
        });
        // Ligados: lista de los incidentes ligados con el de la pestaña.
        const linkedTable = new DataTable('#linked-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-danger btn-sm js-unlink" data-id="${value}">Desligar</button>`
                        : '',
                },
                { data: 'folio', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() },
                { data: 'type', render: DataTable.render.text() },
                { data: 'status', render: DataTable.render.text() },
                { data: 'location', render: DataTable.render.text() }],
            createdRow: (tr, row) => {
                tr.className = 'js-linked-row';
                tr.style.cursor = 'pointer';
                tr.dataset.id = row.id;
                tr.dataset.folio = row.folio;
            },
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin incidentes ligados.',
                emptyTable: 'Sin incidentes ligados.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        let linkedIncidentId = null;

        async function loadLinkedList() {
            linkedTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${linkedIncidentId}/ligados`, { headers: { Accept: 'application/json' } });
                linkedTable.rows.add(await response.json());
                linkedTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los incidentes ligados. Revisa la conexión.');
            }
        }

        // Clic en un incidente ligado: abre (o selecciona) su pestaña; el modal sigue abierto.
        // Desligar: quita el vínculo entre el incidente de la pestaña y el ligado; la lista se vuelve a cargar.
        const unlinkIncident = async (otherId) => {
            if (!confirm('¿Desligar este incidente?')) return;

            const body = new URLSearchParams();
            body.set(csrf.name, csrf.hash);

            try {
                const response = await fetch(`${incidentsUrl}/${linkedIncidentId}/ligados/${otherId}/desligar`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo desligar el incidente.');
                    return;
                }

                const counter = document.getElementById(`pane-${linkedIncidentId}`)?.querySelector('.js-linked-count');
                if (counter) counter.textContent = String(data.count);

                notify('Incidente desligado.');
                await loadLinkedList();
            } catch (error) {
                alert('Sin conexión: no se desligó el incidente. Vuelve a intentarlo.');
            }
        };

        document.getElementById('linked-list-table').addEventListener('click', (event) => {
            const unlink = event.target.closest('.js-unlink');

            if (unlink) {
                unlinkIncident(unlink.dataset.id);
                return;
            }

            const row = event.target.closest('.js-linked-row');
            if (!row) return;

            openTab({ id: Number(row.dataset.id), folio: row.dataset.folio }, true, 'ligados');
        });

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const list = event.target.closest('.js-linked-list');
            if (!list) return;

            const pane = list.closest('.tab-pane');
            linkedIncidentId = pane.id.replace('pane-', '');
            setFolioInModal('linked-list-modal', pane);
            await loadLinkedList();
        });

        // Tras guardar o ligar, se recargan las tablas que estén abiertas y se actualizan los botones de ligar.
        function refreshOpenModals() {
            const isOpen = (id) => document.getElementById(id)?.classList.contains('show');

            if (isOpen('missing-list-modal')) loadMissingList();
            if (isOpen('aggressor-list-modal')) loadAggressorList();
            if (isOpen('attachment-list-modal')) loadAttachmentList();
            if (isOpen('extortion-list-modal')) loadExtortionList();
            if (isOpen('injured-list-modal')) loadInjuredList();
            if (isOpen('detained-list-modal')) loadDetainedList();
            if (isOpen('vehicle-list-modal')) loadVehicleList();
            if (isOpen('stolen-list-modal')) loadStolenList();
            if (isOpen('linked-list-modal')) loadLinkedList();
            if (isOpen('divided-list-modal')) loadDividedList();
            if (isOpen('incident-search-modal')) runSearch();

            refreshLinkedIds();
        }

        // Heridos: "+" abre el formulario; "Heridos" abre la tabla de registros del incidente.
        const injuredForm = document.getElementById('injured-form');
        let injuredIncidentId = null;

        injuredForm.querySelectorAll('select').forEach((select) => new TomSelect(select, { maxItems: 1 }));

        const injuredTable = new DataTable('#injured-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-record-edit" data-id="${value}">Editar</button> <button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                { data: 'cause', render: DataTable.render.text() },
                { data: 'name', render: DataTable.render.text() },
                { data: 'age', render: DataTable.render.text() },
                { data: 'sex', render: DataTable.render.text() },
                { data: 'injury', render: DataTable.render.text() },
                { data: 'death', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin heridos.',
                emptyTable: 'Sin heridos.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        async function loadInjuredList() {
            injuredTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${injuredIncidentId}/heridos`, { headers: { Accept: 'application/json' } });
                injuredTable.rows.add(await response.json());
                injuredTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los heridos. Revisa la conexión.');
            }
        }

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-injured-add');
            const list = event.target.closest('.js-injured-list');

            if (add) {
                const pane = add.closest('.tab-pane');
                injuredIncidentId = pane.id.replace('pane-', '');
                injuredForm.reset();
                injuredForm.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                setFolioInModal('injured-form-modal', pane);
            } else if (list) {
                const pane = list.closest('.tab-pane');
                injuredIncidentId = pane.id.replace('pane-', '');
                setFolioInModal('injured-list-modal', pane);
                await loadInjuredList();
            }
        });

        injuredForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = injuredForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(injuredForm.dataset.editUrl || `${incidentsUrl}/${injuredIncidentId}/heridos`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(injuredForm),
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    alert('El servidor no pudo guardar el herido.');
                    return;
                }

                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar el herido.');
                    return;
                }

                const counter = document.getElementById(`pane-${injuredIncidentId}`)?.querySelector('.js-injured-count');
                if (counter) counter.textContent = String(data.count);

                const deceased = document.getElementById(`pane-${injuredIncidentId}`)?.querySelector('.js-deceased-count');
                if (deceased) deceased.textContent = String(data.deceased);

                document.querySelector('#injured-form-modal .btn-close').click();
                notify('Herido guardado.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: el herido no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Detenidos: "+" abre el formulario; "Detenidos" abre la tabla del incidente.
        const detainedForm = document.getElementById('detained-form');
        const detainedBirth = document.getElementById('det-birth_date');
        const detainedAge = document.getElementById('det-age');
        let detainedIncidentId = null;

        // Edad calculada en vivo a partir de la fecha de nacimiento (el servidor la vuelve a calcular al guardar).
        function calculateDetainedAge() {
            if (!detainedBirth.value) {
                detainedAge.value = '';
                return;
            }

            const birth = new Date(`${detainedBirth.value}T00:00:00`);
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }

            detainedAge.value = age >= 0 ? String(age) : '';
        }

        detainedBirth.addEventListener('change', calculateDetainedAge);

        detainedForm.querySelectorAll('select').forEach((select) => new TomSelect(select, { maxItems: 1 }));

        const detainedTable = new DataTable('#detained-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-record-edit" data-id="${value}">Editar</button> <button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                { data: 'name', render: DataTable.render.text() },
                { data: 'unit', render: DataTable.render.text() },
                { data: 'officer', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() },
                { data: 'age', render: DataTable.render.text() },
                { data: 'sex', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin detenidos.',
                emptyTable: 'Sin detenidos.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        async function loadDetainedList() {
            detainedTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${detainedIncidentId}/detenidos`, { headers: { Accept: 'application/json' } });
                detainedTable.rows.add(await response.json());
                detainedTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los detenidos. Revisa la conexión.');
            }
        }

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-detained-add');
            const list = event.target.closest('.js-detained-list');

            if (add) {
                const pane = add.closest('.tab-pane');
                detainedIncidentId = pane.id.replace('pane-', '');
                detainedForm.reset();
                detainedForm.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                calculateDetainedAge();
                setFolioInModal('detained-form-modal', pane);
            } else if (list) {
                const pane = list.closest('.tab-pane');
                detainedIncidentId = pane.id.replace('pane-', '');
                setFolioInModal('detained-list-modal', pane);
                await loadDetainedList();
            }
        });

        detainedForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = detainedForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(detainedForm.dataset.editUrl || `${incidentsUrl}/${detainedIncidentId}/detenidos`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(detainedForm),
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    alert('El servidor no pudo guardar el detenido.');
                    return;
                }

                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar el detenido.');
                    return;
                }

                const counter = document.getElementById(`pane-${detainedIncidentId}`)?.querySelector('.js-detained-count');
                if (counter) counter.textContent = String(data.count);

                document.querySelector('#detained-form-modal .btn-close').click();
                notify('Detenido guardado.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: el detenido no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Vehículos: "+" abre el formulario; "Vehículos" abre la tabla del incidente.
        const stolenForm = document.getElementById('stolen-form');
        stolenForm.querySelectorAll('select').forEach((select) => new TomSelect(select, { maxItems: 1 }));
        let stolenIncidentId = null;

        const stolenTable = new DataTable('#stolen-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-record-edit" data-id="${value}">Editar</button> <button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                { data: 'plate', render: DataTable.render.text() },
                { data: 'state', render: DataTable.render.text() },
                { data: 'vehicle', render: DataTable.render.text() },
                { data: 'color', render: DataTable.render.text() },
                { data: 'type', render: DataTable.render.text() },
                { data: 'last_seen', render: DataTable.render.text() },
                { data: 'violence', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin vehículos robados.',
                emptyTable: 'Sin vehículos robados.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        async function loadStolenList() {
            stolenTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${stolenIncidentId}/vehiculos-robados`, { headers: { Accept: 'application/json' } });
                stolenTable.rows.add(await response.json());
                stolenTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los vehículos robados. Revisa la conexión.');
            }
        }

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-stolen-add');
            const list = event.target.closest('.js-stolen-list');

            if (add) {
                const pane = add.closest('.tab-pane');
                stolenIncidentId = pane.id.replace('pane-', '');
                stolenForm.reset();
                stolenForm.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                setFolioInModal('stolen-form-modal', pane);
            } else if (list) {
                const pane = list.closest('.tab-pane');
                stolenIncidentId = pane.id.replace('pane-', '');
                setFolioInModal('stolen-list-modal', pane);
                await loadStolenList();
            }
        });

        stolenForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = stolenForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(stolenForm.dataset.editUrl || `${incidentsUrl}/${stolenIncidentId}/vehiculos-robados`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(stolenForm),
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    alert('El servidor no pudo guardar el vehículo.');
                    return;
                }

                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar el vehículo.');
                    return;
                }

                const counter = document.getElementById(`pane-${stolenIncidentId}`)?.querySelector('.js-stolen-count');
                if (counter) counter.textContent = String(data.count);

                document.querySelector('#stolen-form-modal .btn-close').click();
                notify('Vehículo robado guardado.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: el vehículo no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Corporación adicional: se agrega al incidente (borrador, o hijo al momento si es administrador en Pendiente).
        const vehicleForm = document.getElementById('vehicle-form');
        vehicleForm.querySelectorAll('select').forEach((select) => new TomSelect(select, { maxItems: 1 }));
        let vehicleIncidentId = null;

        const vehicleTable = new DataTable('#vehicle-list-table', {
            data: [],
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: (value, type) => type === 'display'
                        ? `<button type="button" class="btn btn-primary btn-sm js-record-edit" data-id="${value}">Editar</button> <button type="button" class="btn btn-danger btn-sm js-record-delete" data-id="${value}">Eliminar</button>`
                        : '',
                },
                { data: 'plate', render: DataTable.render.text() },
                { data: 'state', render: DataTable.render.text() },
                { data: 'vehicle', render: DataTable.render.text() },
                { data: 'color', render: DataTable.render.text() },
                { data: 'type', render: DataTable.render.text() },
                { data: 'date', render: DataTable.render.text() }],
            order: [],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Sin vehículos.',
                emptyTable: 'Sin vehículos.',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
        });

        async function loadVehicleList() {
            vehicleTable.clear().draw();

            try {
                const response = await fetch(`${incidentsUrl}/${vehicleIncidentId}/vehiculos`, { headers: { Accept: 'application/json' } });
                vehicleTable.rows.add(await response.json());
                vehicleTable.draw();
            } catch (error) {
                alert('No se pudieron cargar los vehículos. Revisa la conexión.');
            }
        }

        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-vehicle-add');
            const list = event.target.closest('.js-vehicle-list');

            if (add) {
                const pane = add.closest('.tab-pane');
                vehicleIncidentId = pane.id.replace('pane-', '');
                vehicleForm.reset();
                vehicleForm.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                setFolioInModal('vehicle-form-modal', pane);
            } else if (list) {
                const pane = list.closest('.tab-pane');
                vehicleIncidentId = pane.id.replace('pane-', '');
                setFolioInModal('vehicle-list-modal', pane);
                await loadVehicleList();
            }
        });

        vehicleForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = vehicleForm.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(vehicleForm.dataset.editUrl || `${incidentsUrl}/${vehicleIncidentId}/vehiculos`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(vehicleForm),
                });

                let data;
                try {
                    data = await response.json();
                } catch (parseError) {
                    alert('El servidor no pudo guardar el vehículo.');
                    return;
                }

                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar el vehículo.');
                    return;
                }

                const counter = document.getElementById(`pane-${vehicleIncidentId}`)?.querySelector('.js-vehicle-count');
                if (counter) counter.textContent = String(data.count);

                document.querySelector('#vehicle-form-modal .btn-close').click();
                notify('Vehículo guardado.');
                refreshOpenModals();
            } catch (error) {
                alert('Sin conexión: el vehículo no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Corporación adicional: se agrega al incidente (borrador, o hijo al momento si es administrador en Pendiente).
        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const add = event.target.closest('.js-request-add');
            if (!add) return;

            const pane = add.closest('.tab-pane');
            const select = pane.querySelector('.js-request-corp');

            if (!select.value) {
                alert('Elige una corporación.');
                return;
            }

            const body = new URLSearchParams({ corporation_id: select.value });
            body.set(csrf.name, csrf.hash);
            add.disabled = true;

            try {
                const response = await fetch(`${incidentsUrl}/${pane.id.replace('pane-', '')}/corporaciones`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo agregar la corporación.');
                    return;
                }

                notify(data.message);

                // La pestaña se vuelve a abrir para mostrar la corporación agregada.
                const folio = pane.querySelector('.h2')?.textContent.trim() ?? '';
                closeTab(pane);
                await openTab({ id: pane.id.replace('pane-', ''), folio }, true, 'reapertura_corporacion');
            } catch (error) {
                alert('Sin conexión: la corporación no se agregó. Vuelve a intentarlo.');
            } finally {
                add.disabled = false;
            }
        });

        // Editar y eliminar registros de Avisos desde su lista. Editar abre el formulario de la sección ya lleno y el
        // envío va a la URL de edición; eliminar pide confirmación y actualiza el contador de la pestaña.
        const recordEditing = (cfg) => {
            const formModal = document.getElementById(cfg.formModalId);
            const listModal = document.getElementById(cfg.listModalId);
            const titleNode = formModal.querySelector('.modal-title').firstChild;

            const setMode = (editing, editUrl = null) => {
                if (editing) {
                    cfg.form.dataset.editUrl = editUrl;
                } else {
                    cfg.form.removeAttribute('data-edit-url');
                }

                titleNode.textContent = `${editing ? cfg.editTitle : cfg.newTitle} `;
                if (cfg.onMode) cfg.onMode(editing);
            };

            const fill = (values) => {
                Object.entries(values).forEach(([name, value]) => {
                    const field = cfg.form.querySelector(`[name="${name}"]`);
                    if (!field) return;

                    if (field.type === 'checkbox') {
                        field.checked = value === true || value === 1 || value === '1';
                    } else if (field.tomselect) {
                        field.tomselect.setValue(value == null ? '' : String(value), true);
                    } else {
                        field.value = value == null ? '' : String(value);
                    }
                });
            };

            const newButton = listModal.querySelector(cfg.newSelector);

            // El "+" de la pestaña abre el alta igual que "Agregar" dentro de la lista.
            document.getElementById('work-tab-content').addEventListener('click', (event) => {
                const add = event.target.closest(cfg.addSelector);
                if (!add) return;

                cfg.form.reset();
                cfg.form.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                setFolioInModal(cfg.formModalId, add.closest('.tab-pane'));
                setMode(false);
            });

            // Al abrir la lista, el botón de alta sigue el permiso de la sección.
            document.getElementById('work-tab-content').addEventListener('click', (event) => {
                const list = event.target.closest(cfg.listSelector);
                if (!list) return;
                newButton.disabled = list.dataset.can !== '1';
                // Solo lectura (incidente Cerrado o sin permiso de edición): la lista no muestra Editar ni Eliminar.
                listModal.classList.toggle('js-readonly-list', list.dataset.can !== '1');
            });

            listModal.addEventListener('click', async (event) => {
                const create = event.target.closest(cfg.newSelector);

                // "Agregar" abre el formulario en modo de alta.
                if (create) {
                    cfg.form.reset();
                    cfg.form.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                    setFolioInModal(cfg.formModalId, document.getElementById(`pane-${cfg.getIncidentId()}`));
                    setMode(false);
                    return;
                }

                const edit = event.target.closest('.js-record-edit');
                const del = event.target.closest('.js-record-delete');
                if (!edit && !del) return;

                const incidentId = cfg.getIncidentId();
                const pane = document.getElementById(`pane-${incidentId}`);
                const listButton = pane?.querySelector(cfg.listSelector);
                const id = (edit || del).dataset.id;

                if (!listButton || listButton.dataset.can !== '1') {
                    alert('No puedes modificar este registro.');
                    return;
                }

                if (edit) {
                    try {
                        const values = await cfg.fetchValues(incidentId, id, cfg.table.row(edit.closest('tr')).data());
                        newButton.click();
                        cfg.form.reset();
                        cfg.form.querySelectorAll('select').forEach((select) => select.tomselect?.clear(true));
                        fill(values);
                        setMode(true, `${incidentsUrl}/${incidentId}/${cfg.route}/${id}/editar`);
                    } catch (error) {
                        alert('No se pudo cargar el registro. Revisa la conexión.');
                    }
                    return;
                }

                if (!confirm(`¿Eliminar este ${cfg.label}? Esta acción no se puede deshacer.`)) return;

                const body = new URLSearchParams();
                body.set(csrf.name, csrf.hash);

                try {
                    const response = await fetch(`${incidentsUrl}/${incidentId}/${cfg.route}/${id}/eliminar`, {
                        method: 'POST',
                        headers: { Accept: 'application/json' },
                        body,
                    });
                    const data = await response.json();
                    applyCsrf(data);

                    if (!response.ok || !data.ok) {
                        alert(data.error || 'No se pudo eliminar.');
                        return;
                    }

                    const counter = pane?.querySelector(cfg.counter);
                    if (counter) counter.textContent = String(data.count);

                    notify(`${cfg.label.charAt(0).toUpperCase() + cfg.label.slice(1)} eliminado.`);
                    cfg.reload();
                    refreshOpenModals();
                } catch (error) {
                    alert('Sin conexión: no se eliminó. Vuelve a intentarlo.');
                }
            });

        };

        const fetchRecord = (route) => async (incidentId, id) => {
            const response = await fetch(`${incidentsUrl}/${incidentId}/${route}/${id}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('registro no disponible');

            return response.json();
        };

        recordEditing({
            formModalId: 'missing-form-modal', listModalId: 'missing-list-modal', form: missingForm, table: missingTable,
            route: 'desaparecidos', label: 'desaparecido', newTitle: 'Nuevo desaparecido', editTitle: 'Editar desaparecido',
            listSelector: '.js-missing-list', addSelector: '.js-missing-add', newSelector: '.js-missing-new', counter: '.js-missing-count', getIncidentId: () => missingIncidentId,
            fetchValues: fetchRecord('desaparecidos'), reload: loadMissingList,
        });
        recordEditing({
            formModalId: 'aggressor-form-modal', listModalId: 'aggressor-list-modal', form: aggressorForm, table: aggressorTable,
            route: 'agresores', label: 'agresor', newTitle: 'Nuevo agresor', editTitle: 'Editar agresor',
            listSelector: '.js-aggressor-list', addSelector: '.js-aggressor-add', newSelector: '.js-aggressor-new', counter: '.js-aggressor-count', getIncidentId: () => aggressorIncidentId,
            fetchValues: fetchRecord('agresores'), reload: loadAggressorList,
        });

        recordEditing({
            formModalId: 'attachment-form-modal', listModalId: 'attachment-list-modal', form: attachmentForm, table: attachmentTable,
            route: 'adjuntos', label: 'adjunto', newTitle: 'Nuevo adjunto', editTitle: 'Editar adjunto',
            listSelector: '.js-attach-list', addSelector: '.js-attach-add', newSelector: '.js-attach-new', counter: '.js-attach-count', getIncidentId: () => attachmentIncidentId,
            reload: loadAttachmentList,
        });

        recordEditing({
            formModalId: 'extortion-form-modal', listModalId: 'extortion-list-modal', form: extortionForm, table: extortionTable,
            route: 'extorsiones', label: 'extorsión', newTitle: 'Nueva extorsión', editTitle: 'Editar extorsión',
            listSelector: '.js-extortion-list', addSelector: '.js-extortion-add', newSelector: '.js-extortion-new', counter: '.js-extortion-count', getIncidentId: () => extortionIncidentId,
            fetchValues: fetchRecord('extorsiones'), reload: loadExtortionList,
        });

        recordEditing({
            formModalId: 'injured-form-modal', listModalId: 'injured-list-modal', form: injuredForm, table: injuredTable,
            route: 'heridos', label: 'herido', newTitle: 'Nuevo herido', editTitle: 'Editar herido',
            listSelector: '.js-injured-list', addSelector: '.js-injured-add', newSelector: '.js-injured-new', counter: '.js-injured-count', getIncidentId: () => injuredIncidentId,
            fetchValues: fetchRecord('heridos'), reload: loadInjuredList,
        });

        recordEditing({
            formModalId: 'detained-form-modal', listModalId: 'detained-list-modal', form: detainedForm, table: detainedTable,
            route: 'detenidos', label: 'detenido', newTitle: 'Nuevo detenido', editTitle: 'Editar detenido',
            listSelector: '.js-detained-list', addSelector: '.js-detained-add', newSelector: '.js-detained-new', counter: '.js-detained-count', getIncidentId: () => detainedIncidentId,
            fetchValues: fetchRecord('detenidos'), reload: loadDetainedList,
        });

        recordEditing({
            formModalId: 'vehicle-form-modal', listModalId: 'vehicle-list-modal', form: vehicleForm, table: vehicleTable,
            route: 'vehiculos', label: 'vehículo', newTitle: 'Nuevo vehículo', editTitle: 'Editar vehículo',
            listSelector: '.js-vehicle-list', addSelector: '.js-vehicle-add', newSelector: '.js-vehicle-new', counter: '.js-vehicle-count', getIncidentId: () => vehicleIncidentId,
            fetchValues: fetchRecord('vehiculos'), reload: loadVehicleList,
        });
        recordEditing({
            formModalId: 'stolen-form-modal', listModalId: 'stolen-list-modal', form: stolenForm, table: stolenTable,
            route: 'vehiculos-robados', label: 'vehículo robado', newTitle: 'Nuevo vehículo robado', editTitle: 'Editar vehículo robado',
            listSelector: '.js-stolen-list', addSelector: '.js-stolen-add', newSelector: '.js-stolen-new', counter: '.js-stolen-count', getIncidentId: () => stolenIncidentId,
            fetchValues: fetchRecord('vehiculos-robados'), reload: loadStolenList,
        });

        // Quitar una corporación adicional de borrador del incidente.
        document.getElementById('work-tab-content').addEventListener('click', async (event) => {
            const remove = event.target.closest('.js-request-remove');
            if (!remove) return;

            if (!confirm('¿Quitar esta corporación del incidente?')) return;

            const pane = remove.closest('.tab-pane');
            const incidentId = pane.id.replace('pane-', '');
            const body = new URLSearchParams();
            body.set(csrf.name, csrf.hash);
            remove.disabled = true;

            try {
                const response = await fetch(`${incidentsUrl}/${incidentId}/corporaciones/${remove.dataset.id}/quitar`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo quitar la corporación.');
                    return;
                }

                notify(data.message);

                // La pestaña se vuelve a abrir para mostrar la lista actualizada.
                const folio = pane.querySelector('.h2')?.textContent.trim() ?? '';
                closeTab(pane);
                await openTab({ id: incidentId, folio }, true, 'reapertura_lista');
            } catch (error) {
                alert('Sin conexión: la corporación no se quitó. Vuelve a intentarlo.');
            } finally {
                remove.disabled = false;
            }
        });

        // Cancelar o cerrar un despacho (hijo): con su motivo del catálogo; solo afecta a ese hijo.
        dispatchActions.addEventListener('click', async (event) => {
            const button = event.target.closest('.js-dispatch-cancel, .js-dispatch-close');
            if (!button) return;

            const holder = button.closest('[data-pane]');
            const pane = document.getElementById(holder.dataset.pane);
            const isCancel = button.classList.contains('js-dispatch-cancel');
            const select = holder.querySelector(isCancel ? '.js-dispatch-cancel-reason' : '.js-dispatch-close-reason');

            if (!select || !select.value) {
                alert(isCancel ? 'Elige el motivo de cancelación.' : 'Elige el motivo de cierre.');
                return;
            }

            if (!confirm(isCancel ? '¿Cancelar este incidente?' : '¿Cerrar este incidente?')) {
                return;
            }

            const isDuplicate = select.selectedOptions[0]?.textContent.trim() === 'Duplicado';
            let original = '';

            // Duplicado (cancelar o cerrar): la tabla de incidentes pide el original.
            if (isDuplicate) {
                original = await pickOriginal();

                if (!original) return;
            }

            const body = new URLSearchParams({ reason_id: select.value });
            if (isDuplicate) body.set('duplicate_of', original);
            body.set(csrf.name, csrf.hash);
            button.disabled = true;

            try {
                const response = await fetch(`${incidentsUrl}/${pane.id.replace('pane-', '')}/${isCancel ? 'cancelar' : 'cerrar'}`, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo completar la acción.');
                    return;
                }

                notify(data.message);
                refreshBoard();

                // La pestaña se vuelve a abrir para mostrar el nuevo estado del despacho.
                const folio = pane.querySelector('.h2')?.textContent.trim() ?? '';
                closeTab(pane);
                await openTab({ id: pane.id.replace('pane-', ''), folio }, true, 'reapertura_despacho');
            } catch (error) {
                alert('Sin conexión: no se pudo completar la acción. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Unidades asignadas a un despacho (asignar, liberar, nota): se envían sin recargar; la pestaña se vuelve a abrir.
        document.getElementById('work-tab-content').addEventListener('submit', async (event) => {
            const form = event.target.closest('.js-dispatch-unit-form');
            if (!form) return;

            event.preventDefault();

            const pane = form.closest('.tab-pane');
            const submit = form.querySelector('button[type="submit"]');
            const body = new FormData(form);
            body.set(csrf.name, csrf.hash);

            if (submit) submit.disabled = true;

            try {
                const response = await fetch(form.action, { method: 'POST', body, headers: { Accept: 'application/json' } });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo completar la acción.');
                    return;
                }

                notify(data.message);
                const folio = pane.querySelector('.h2')?.textContent.trim() ?? '';
                closeTab(pane);
                await openTab({ id: pane.id.replace('pane-', ''), folio }, true, 'reapertura_guardado');
            } catch (error) {
                alert('Sin conexión: no se pudo completar la acción. Vuelve a intentarlo.');
            } finally {
                if (submit) submit.disabled = false;
            }
        });

        const newButton = document.getElementById('new-incident');

        // El token CSRF cambia en cada envío: se actualiza en todas las pestañas abiertas.
        let csrf = { name: '<?= csrf_token() ?>', hash: '<?= csrf_hash() ?>' };

        const applyCsrf = (data) => {
            if (!data || !data.csrf) return;
            csrf = data.csrf;
            document.querySelectorAll(`input[name="${csrf.name}"]`).forEach((input) => { input.value = csrf.hash; });
        };

        // Notas: se envían sin recargar; la nota nueva se agrega al final de la tabla de su pestaña.
        document.querySelector('#work-tab-content')?.addEventListener('submit', async (event) => {
            const form = event.target.closest('.js-note-form');
            if (!form) return;

            event.preventDefault();

            const textarea = form.querySelector('textarea[name="note"]');
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(form),
                });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo guardar la nota.');
                    return;
                }

                const body = form.closest('.card').querySelector('.js-notes-body');
                body.querySelector('.js-notes-empty')?.remove();
                body.insertAdjacentHTML('beforeend', `<tr>
                    <td class="text-nowrap">${escapeHtml(data.note.date)}</td>
                    <td>${escapeHtml(data.note.user)}</td>
                    <td style="white-space: pre-wrap">${escapeHtml(data.note.text)}</td>
                </tr>`);
                textarea.value = '';
                notify('Nota agregada.');
            } catch (error) {
                alert('Sin conexión: la nota no se guardó. Vuelve a intentarlo.');
            } finally {
                button.disabled = false;
            }
        });

        // Aviso no intrusivo (toast, abajo a la derecha, desaparece solo). Se usa para confirmar acciones correctas.
        function notify(message, type = 'success') {
            let container = document.getElementById('app-toasts');

            if (!container) {
                container = document.createElement('div');
                container.id = 'app-toasts';
                container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                container.style.zIndex = '1080';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.className = `toast show align-items-center text-bg-${type} border-0`;
            toast.setAttribute('role', 'status');
            toast.innerHTML = `<div class="toast-body">${escapeHtml(message)}</div>`;
            container.appendChild(toast);

            setTimeout(() => toast.remove(), 3000);
        }

        const escapeHtml = (text) => {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        };

        // Copia local de la captura (localStorage): cada cambio se guarda en el navegador,
        // sin enviar nada al servidor, hasta que se pulsa "Terminar captura".
        const DRAFT_PREFIX = 'incidentCapture:';

        const loadLocal = (id) => {
            try {
                const raw = localStorage.getItem(DRAFT_PREFIX + id);
                return raw ? JSON.parse(raw) : null;
            } catch (error) {
                return null;
            }
        };

        const saveLocal = (id, data) => {
            try {
                localStorage.setItem(DRAFT_PREFIX + id, JSON.stringify(data));
            } catch (error) {
                // Almacenamiento no disponible (p. ej. modo privado): la captura sigue funcionando.
            }
        };

        const clearLocal = (id) => {
            try {
                localStorage.removeItem(DRAFT_PREFIX + id);
            } catch (error) {
                // Nada que limpiar.
            }
        };

        // Tiempo de captura: se cuenta desde la creación del incidente. La hora del servidor
        // se usa como referencia, para no depender del reloj del equipo.
        const timers = new Map();

        const formatDuration = (seconds) => {
            const total = Math.floor(seconds);
            const h = Math.floor(total / 3600);
            const m = Math.floor((total % 3600) / 60);
            const s = total % 60;
            return [h, m, s].map((n) => String(n).padStart(2, '0')).join(':');
        };

        const startTimer = (pane) => {
            const timer = pane.querySelector('.js-timer');
            if (!timer) return;

            const started = Number(timer.dataset.started);
            const offset = Number(timer.dataset.serverNow) - Math.floor(Date.now() / 1000);

            const tick = () => {
                if (!timer.isConnected) {
                    clearInterval(timers.get(pane.id));
                    timers.delete(pane.id);
                    return;
                }
                const now = Math.floor(Date.now() / 1000) + offset;
                timer.textContent = formatDuration(Math.max(0, now - started));
            };

            tick();
            timers.set(pane.id, setInterval(tick, 1000));
        };

        const stopTimer = (pane, finalLabel) => {
            clearInterval(timers.get(pane.id));
            timers.delete(pane.id);

            const timer = pane.querySelector('.js-timer');
            if (timer && finalLabel) {
                timer.textContent = finalLabel;
                timer.classList.remove('js-timer');
            }
        };

        // Cierra la pestaña y su panel; si era la activa, selecciona una vecina.

        // Cancelar o cerrar un hijo: la tarjeta de la pestaña activa se muestra a la izquierda, fuera del scroll.
        const showDispatchActions = (pane) => {
            updateCaptureFinish(pane);
            dispatchActions.innerHTML = '';
            const template = pane?.querySelector('template.js-dispatch-actions');
            if (!template) return;

            const holder = document.createElement('div');
            holder.dataset.pane = pane.id;
            holder.appendChild(template.content.cloneNode(true));
            dispatchActions.appendChild(holder);
        };

        tabsNav.addEventListener('shown.bs.tab', (event) => {
            showDispatchActions(document.getElementById(event.target.getAttribute('href').replace('#', '')));
        });

        const closeTab = (pane) => {
            const link = tabsNav.querySelector(`a[href="#${pane.id}"]`);
            const item = link ? link.closest('li') : null;
            const wasActive = link ? link.classList.contains('active') : false;
            const neighbour = item ? (item.nextElementSibling || item.previousElementSibling) : null;

            stopTimer(pane, null);
            if (dispatchActions.querySelector(`[data-pane="${pane.id}"]`)) dispatchActions.innerHTML = '';
            updateCaptureFinish(null);
            pane.remove();
            item?.remove();

            if (wasActive && neighbour) {
                neighbour.querySelector('a').click();
            }
            setTimeout(refreshCaptureFinish);
            refreshEmptyState();
        };
        // Solo las pestañas de solo lectura tienen botón para cerrarlas.
        const addCloseButton = (pane) => {
            const form = pane.querySelector('form[data-incident-form]');
            // Las pestañas asignadas al despachador no se cierran: se mantienen abiertas.
            if (!form || form.dataset.readonly !== '1' || form.dataset.assigned === '1') return;

            const item = tabsNav.querySelector(`a[href="#${pane.id}"]`)?.closest('li');
            if (!item || item.querySelector('.js-close-tab')) return;

            item.insertAdjacentHTML('beforeend', `<button type="button" class="btn btn-sm btn-ghost-secondary js-close-tab" data-pane="${pane.id}" aria-label="Cerrar pestaña">×</button>`);
        };

        tabsNav.addEventListener('click', (event) => {
            const close = event.target.closest('.js-close-tab');
            if (!close) return;

            const pane = document.getElementById(close.dataset.pane);
            if (pane) closeTab(pane);
        });

        const refreshEmptyState = () => {
            noTabs.hidden = tabsNav.children.length > 0;
        };

        // Google Maps: se carga una sola vez por página. Devuelve null si no hay clave o no hay conexión.
        const mapsKey = '<?= esc(config('Maps')->apiKey) ?>';
        const mapsCountry = '<?= esc(config('Maps')->countryCode) ?>';
        // Centro de la región (mapa sin punto capturado).
        const regionCenter = <?= json_encode(config('Region')->center()) ?>;
        let mapsPromise = null;

        const loadGoogle = () => {
            if (!mapsPromise) {
                mapsPromise = new Promise((resolve) => {
                    if (!mapsKey) {
                        resolve(null);
                        return;
                    }

                    // Si Google no responde (sin conexión o clave inválida), se considera no disponible.
                    const timeout = setTimeout(() => resolve(null), 10000);
                    window.googleMapsReady = () => {
                        clearTimeout(timeout);
                        resolve(window.google);
                    };

                    const script = document.createElement('script');
                    script.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(mapsKey)}&libraries=places&language=es&region=MX&loading=async&callback=googleMapsReady`;
                    script.onerror = () => {
                        clearTimeout(timeout);
                        resolve(null);
                    };
                    document.head.appendChild(script);
                });
            }

            return mapsPromise;
        };
        const fetchOptions = (url, callback) => {
            fetch(url, { headers: { Accept: 'application/json' } })
                .then((response) => response.json())
                .then(callback)
                .catch(() => callback());
        };

        // Campo de un formulario; si no está en esta versión de la pestaña (p. ej. solo en hijos), se usa un valor vacío.
        const fieldOf = (form, name) => form.querySelector(`[name="${name}"]`) ?? { value: '', checked: false };

        // Corporaciones de la matriz del tipo elegido: se actualiza al cambiar el tipo, sin recargar la pestaña.
        const refreshMatrix = (pane, typeId) => {
            const box = pane.querySelector('.js-matrix');
            if (!box) return;

            if (!typeId) {
                box.innerHTML = '<div class="text-secondary small">Elige un tipo de incidente.</div>';
                return;
            }

            fetchOptions(`${incidentsUrl}/options/matriz?type_id=${encodeURIComponent(typeId)}`, (names) => {
                const list = Array.isArray(names) ? names : [];
                box.innerHTML = list.length === 0
                    ? '<div class="text-secondary small">Sin matriz para este tipo de incidente.</div>'
                    : list.map((name) => `<span class="badge bg-blue-lt me-1 mb-1">${escapeHtml(name)}</span>`).join('');
            });
        };

        // Tipo y subtipo de una pestaña: búsqueda en servidor. El subtipo depende del tipo.
        const initForm = (pane) => {
            const form = pane.querySelector('form[data-incident-form]');
            if (!form) return;

            const typeSelect = form.querySelector('select[name="incident_type_id"]');
            const subtypeSelect = form.querySelector('select[name="incident_subtype_id"]');
            const alertBox = pane.querySelector('.js-alert');

            let lastType = null;

            const subtypes = new TomSelect(subtypeSelect, {
                maxItems: 1,
                valueField: 'value',
                labelField: 'text',
                searchField: ['text'],
                preload: 'focus',
                load(query, callback) {
                    const typeId = types.getValue();
                    if (!typeId) { callback(); return; }
                    fetchOptions(`${incidentsUrl}/options/subtypes?type_id=${encodeURIComponent(typeId)}&q=${encodeURIComponent(query)}`, callback);
                },
            });

            const types = new TomSelect(typeSelect, {
                maxItems: 1,
                valueField: 'value',
                labelField: 'text',
                searchField: ['text'],
                preload: 'focus',
                load(query, callback) {
                    fetchOptions(`${incidentsUrl}/options/types?q=${encodeURIComponent(query)}`, callback);
                },
                onChange(value) {
                    // Cambiar de tipo invalida el subtipo elegido.
                    if (lastType !== null && value !== lastType) {
                        subtypes.clear(true);
                        subtypes.clearOptions();
                    }
                    lastType = value;
                    refreshMatrix(pane, value);
                },
            });
            lastType = types.getValue();

            // Modo de recepción: lista del catálogo, sin búsqueda remota.
            const modes = new TomSelect(form.querySelector('select[name="reception_mode_id"]'), {
                maxItems: 1,
                valueField: 'value',
                labelField: 'text',
                searchField: ['text'],
            });

            // Unidad a asignar en el despacho: lista con búsqueda.
            pane.querySelectorAll('.js-unit-select').forEach((select) => new TomSelect(select, { maxItems: 1 }));

            // Catálogos de la Corporación del incidente (servicio, zona, subzona, ZC): con búsqueda.
            const corpCatalogs = {};
            // Solo los hijos de despacho muestran estos catálogos: en el incidente base no existen.
            ['service_id', 'zone_id', 'subzone_id', 'zc_id'].forEach((name) => {
                const select = form.querySelector(`select[name="${name}"]`);
                if (select) corpCatalogs[name] = new TomSelect(select, { maxItems: 1 });
            });

            // Corporación: catálogo completo, con búsqueda dentro de la lista.
            // El incidente base no tiene este selector (su corporación se pide con "Agregar corporación").
            const corporationSelect = form.querySelector('select[name="corporation_id"]');
            const corporations = corporationSelect ? new TomSelect(corporationSelect, {
                maxItems: 1,
                valueField: 'value',
                labelField: 'text',
                searchField: ['text'],
            }) : null;

            const incidentId = pane.id.replace('pane-', '');
            // Cancelar folio: pide el motivo en un campo de texto y cambia el estado a Cancelado.
            const cancelOpen = pane.querySelector('.js-cancel-open');
            const cancelBox = pane.querySelector('.js-cancel-box');
            const cancelReason = pane.querySelector('.js-cancel-reason');

            const isDuplicateReason = () => cancelReason?.selectedOptions[0]?.textContent.trim() === 'Duplicado';

            cancelOpen?.addEventListener('click', () => {
                cancelBox.hidden = false;
                cancelReason.focus();
            });

            pane.querySelector('.js-cancel-close')?.addEventListener('click', () => {
                cancelBox.hidden = true;
            });

            pane.querySelector('.js-cancel-confirm')?.addEventListener('click', async () => {
                const reason = cancelReason.value;

                if (reason === '') {
                    alertBox.innerHTML = '<div class="alert alert-danger" role="alert">Elige el motivo de la cancelación.</div>';
                    cancelReason.focus();
                    return;
                }

                // Duplicado: la tabla de incidentes pide el original.
                let original = '';

                if (isDuplicateReason()) {
                    original = await pickOriginal();

                    if (!original) return;
                }

                const body = new FormData();
                body.set(csrf.name, csrf.hash);
                body.append('reason_id', reason);
                if (isDuplicateReason()) body.append('duplicate_of', original);

                try {
                    const response = await fetch(`${incidentsUrl}/${incidentId}/cancelar`, {
                        method: 'POST',
                        body,
                        headers: { Accept: 'application/json' },
                    });
                    const data = await response.json();
                    applyCsrf(data);

                    if (!response.ok) {
                        alertBox.innerHTML = `<div class="alert alert-danger" role="alert">${escapeHtml(data.error)}</div>`;
                        return;
                    }

                    clearLocal(incidentId);
                    stopTimer(pane, null);

                    const badge = pane.querySelector('.js-status');
                    if (badge) badge.textContent = data.statusLabel;

                    // El folio cancelado sale de la pantalla: se cierra su pestaña.
                    closeTab(pane);
                } catch (error) {
                    alertBox.innerHTML = '<div class="alert alert-danger" role="alert">No se pudo cancelar (sin conexión o error inesperado).</div>';
                }
            });

            let restoring = false;

            // Valores actuales de la captura, tal como se ven en el formulario.
            const collect = () => {
                const typeValue = types.getValue() || null;
                const subtypeValue = subtypes.getValue() || null;

                return {
                    actual_at: fieldOf(form, 'actual_at').value,
                    location: Object.fromEntries(locationFields.map((name) => [name, form.querySelector(`[name="${name}"]`)?.value ?? ''])),
                    reporter: Object.fromEntries(reporterFields.map((name) => [name, form.querySelector(`[name="${name}"]`)?.value ?? ''])),
                    priority: form.querySelector('input[name="priority"]:checked')?.value ?? null,
                    incident_type_id: typeValue,
                    incident_type_label: typeValue ? (types.options[typeValue]?.text ?? '') : '',
                    incident_subtype_id: subtypeValue,
                    incident_subtype_label: subtypeValue ? (subtypes.options[subtypeValue]?.text ?? '') : '',
                    reception_mode_id: modes.getValue() || null,
                    corporation_id: corporations?.getValue() || null,
                    catalogs: Object.fromEntries(Object.entries(corpCatalogs).map(([name, ts]) => [name, ts?.getValue() || null])),
                    patrol_flag: fieldOf(form, 'patrol_flag').checked,
                    corporation_notice: fieldOf(form, 'corporation_notice').value,
                    relevant: fieldOf(form, 'relevant').checked,
                    reviewed: fieldOf(form, 'reviewed').checked,
                    happening: fieldOf(form, 'happening').checked,
                    notice_flag: fieldOf(form, 'notice_flag').checked,
                    dl_flag: fieldOf(form, 'dl_flag').checked,
                    cameras_flag: fieldOf(form, 'cameras_flag').checked,
                    pel_flag: fieldOf(form, 'pel_flag').checked,
                    avper_flag: fieldOf(form, 'avper_flag').checked,
                    avtel_flag: fieldOf(form, 'avtel_flag').checked,
                    savedAt: new Date().toISOString(),
                };
            };

            const persist = () => {
                if (!restoring) saveLocal(incidentId, collect());
            };

            // Recupera lo capturado antes de un recargo o cierre de la página.
            const readonly = form.dataset.readonly === '1';
            const locationFields = ['location', 'cross_streets', 'municipality', 'neighborhood', 'locality', 'state', 'reference', 'latitude', 'longitude'];
            const reporterFields = [
                'reporter_first_name', 'reporter_second_name', 'reporter_paternal_surname', 'reporter_maternal_surname',
                'reporter_sex', 'reporter_age', 'reporter_phone', 'reporter_contact_phone', 'reporter_address',
                'reporter_city', 'reporter_municipality', 'reporter_state', 'reporter_postal_code',
                'reporter_country', 'reporter_nationality',
            ];
            // Ubicación: texto libre con sugerencias de Google Places, y mapa de Google siempre visible.
            // Sin Google (sin conexión o sin clave) el mapa se oculta y todo se captura a mano.
            const locationInput = fieldOf(form, 'location');
            const latitudeInput = fieldOf(form, 'latitude');
            const longitudeInput = fieldOf(form, 'longitude');
            const suggestBox = pane.querySelector('.js-suggest');
            const mapBox = pane.querySelector('.js-map');
            const geoStatus = pane.querySelector('.js-geo-status');

            let gmaps = null;
            let map = null;
            let marker = null;

            const setGeoStatus = (text) => {
                if (geoStatus) geoStatus.textContent = text;
            };

            const setField = (name, value) => {
                const field = form.querySelector(`[name="${name}"]`);
                if (field && value) field.value = value;
            };

            const toPoint = (latLng) => {
                if (!latLng) return null;
                return {
                    lat: typeof latLng.lat === 'function' ? latLng.lat() : latLng.lat,
                    lng: typeof latLng.lng === 'function' ? latLng.lng() : latLng.lng,
                };
            };

            // Convierte componentes de dirección de Google a los campos de la sección Ubicación.
            const fromComponents = (components, point, formatted) => {
                const pick = (...types) => {
                    for (const type of types) {
                        const found = components.find((component) => component.types.includes(type));
                        if (found) return found.name;
                    }
                    return '';
                };

                const road = pick('route');
                const number = pick('street_number');
                const municipality = pick('administrative_area_level_2') || pick('locality');
                const locality = pick('locality');

                return {
                    location: [road, number].filter(Boolean).join(' ') || (formatted || '').split(',')[0] || '',
                    municipality,
                    neighborhood: pick('neighborhood', 'sublocality_level_1', 'sublocality'),
                    locality,
                    state: pick('administrative_area_level_1'),
                    latitude: point ? point.lat.toFixed(7) : '',
                    longitude: point ? point.lng.toFixed(7) : '',
                };
            };

            // Escribe en la sección lo que se encontró; los campos vacíos no se borran.
            const applyAddress = (data) => {
                Object.entries(data).forEach(([name, value]) => setField(name, value));
                // Los valores escritos por script no disparan input/change: se guardan aquí.
                persist();

                if (data.latitude && data.longitude) {
                    movePoint(Number(data.latitude), Number(data.longitude));
                }
            };

            const movePoint = (lat, lon) => {
                if (!map) return;

                const position = { lat, lng: lon };

                if (!marker) {
                    marker = new gmaps.maps.Marker({ map, position, draggable: !readonly });
                    marker.addListener('dragend', () => {
                        const point = marker.getPosition();
                        setPoint(point.lat(), point.lng());
                    });
                } else {
                    marker.setPosition(position);
                }

                map.panTo(position);
            };

            // Fija el punto: guarda las coordenadas y, si hay Google, busca la dirección de ese punto.
            const setPoint = async (lat, lon) => {
                latitudeInput.value = lat.toFixed(7);
                longitudeInput.value = lon.toFixed(7);
                persist();
                movePoint(lat, lon);

                try {
                    const response = await new gmaps.maps.Geocoder().geocode({ location: { lat, lng: lon }, language: 'es', region: 'MX' });
                    const result = response.results[0];

                    if (!result) {
                        setGeoStatus('No hay dirección para ese punto. Captúrala a mano.');
                        return;
                    }

                    applyAddress(fromComponents(
                        result.address_components.map((component) => ({ name: component.long_name, types: component.types })),
                        null,
                        result.formatted_address,
                    ));
                    setGeoStatus('');
                } catch (error) {
                    setGeoStatus('Coordenadas guardadas. Sin conexión con Google Maps: captura la dirección a mano.');
                }
            };

            const initMap = () => {
                const hasPoint = latitudeInput.value !== '' && longitudeInput.value !== '';

                map = new gmaps.maps.Map(mapBox, {
                    center: hasPoint ? { lat: Number(latitudeInput.value), lng: Number(longitudeInput.value) } : { lat: regionCenter.lat, lng: regionCenter.lng },
                    zoom: hasPoint ? 16 : regionCenter.zoom,
                    mapTypeControl: false,
                    streetViewControl: false,
                });

                if (hasPoint) movePoint(Number(latitudeInput.value), Number(longitudeInput.value));
                if (!readonly) map.addListener('click', (event) => setPoint(event.latLng.lat(), event.latLng.lng()));
            };

            // Si se escriben las coordenadas a mano, el marcador las sigue.
            [latitudeInput, longitudeInput].forEach((input) => input.addEventListener('change', () => {
                // Acepta coma o punto; se guarda siempre con punto.
                input.value = input.value.trim().replace(',', '.');

                if (latitudeInput.value !== '' && longitudeInput.value !== '') {
                    movePoint(Number(latitudeInput.value), Number(longitudeInput.value));
                }
            }));

            // Sugerencias de direcciones mientras se escribe (Google Places).
            const initSuggestions = (google) => {
                const setup = async () => {
                    const places = await google.maps.importLibrary('places');
                    const { AutocompleteSuggestion: Suggestion, AutocompleteSessionToken: SessionToken } = places;
                    let token = new SessionToken();
                    let timer = null;

                    const hideSuggestions = () => {
                        suggestBox.hidden = true;
                        suggestBox.innerHTML = '';
                    };

                    locationInput.addEventListener('input', () => {
                        clearTimeout(timer);
                        const query = locationInput.value.trim();

                        if (query.length < 3) {
                            hideSuggestions();
                            return;
                        }

                        timer = setTimeout(async () => {
                            try {
                                const { suggestions } = await Suggestion.fetchAutocompleteSuggestions({
                                    input: query,
                                    sessionToken: token,
                                    includedRegionCodes: [mapsCountry],
                                    language: 'es',
                                });

                                suggestBox.innerHTML = '';

                                suggestions.forEach((suggestion) => {
                                    const prediction = suggestion.placePrediction;
                                    if (!prediction) return;

                                    const item = document.createElement('button');
                                    item.type = 'button';
                                    item.className = 'list-group-item list-group-item-action bg-body';
                                    item.textContent = prediction.text.text;
                                    // Mantiene el foco en el campo al elegir una sugerencia.
                                    item.addEventListener('mousedown', (event) => event.preventDefault());
                                    item.addEventListener('click', async () => {
                                        hideSuggestions();

                                        try {
                                            const place = prediction.toPlace();
                                            await place.fetchFields({ fields: ['addressComponents', 'location', 'formattedAddress'] });

                                            applyAddress(fromComponents(
                                                place.addressComponents.map((component) => ({ name: component.longText, types: component.types })),
                                                toPoint(place.location),
                                                place.formattedAddress,
                                            ));
                                            setGeoStatus('');
                                            token = new SessionToken();
                                        } catch (error) {
                                            setGeoStatus('No se pudo obtener esa dirección. Captúrala a mano.');
                                        }
                                    });

                                    suggestBox.appendChild(item);
                                });

                                suggestBox.hidden = suggestBox.children.length === 0;
                                setGeoStatus('');
                            } catch (error) {
                                hideSuggestions();
                                setGeoStatus('Sin conexión con Google Maps: captura la ubicación a mano.');
                            }
                        }, 300);
                    });

                    document.addEventListener('click', (event) => {
                        if (!suggestBox.contains(event.target) && event.target !== locationInput) hideSuggestions();
                    });

                    // Dirección escrita a mano (sin elegir sugerencia): el marcador va a esa dirección.
                    // Solo mueve el punto; los demás campos quedan como los escribió quien captura.
                    locationInput.addEventListener('change', async () => {
                        const text = locationInput.value.trim();
                        if (text.length < 5) return;

                        try {
                            const response = await new google.maps.Geocoder().geocode({ address: text, language: 'es', region: 'MX' });
                            const result = response.results[0];

                            if (!result) {
                                setGeoStatus('No se encontró esa dirección en el mapa. Puedes marcar el punto tocando el mapa.');
                                return;
                            }

                            const point = toPoint(result.geometry.location);
                            latitudeInput.value = point.lat.toFixed(7);
                            longitudeInput.value = point.lng.toFixed(7);
                            persist();
                            movePoint(point.lat, point.lng);
                            setGeoStatus('');
                        } catch (error) {
                            setGeoStatus('Sin conexión con Google Maps: el punto no se pudo ubicar en el mapa.');
                        }
                    });
                };

                return setup();
            };

            // Arranque: Google disponible -> mapa siempre visible y sugerencias; si no, todo a mano.
            const bootGoogle = async () => {
                const google = await loadGoogle();

                if (!google) {
                    mapBox.hidden = true;
                    setGeoStatus(mapsKey
                        ? 'Sin conexión con Google Maps: captura la ubicación a mano.'
                        : 'Búsqueda de direcciones no configurada: captura la ubicación a mano.');
                    return;
                }

                gmaps = google;
                initMap();

                if (!readonly) {
                    initSuggestions(google);
                }

                // Una pestaña abierta en segundo plano se dibuja en tamaño cero: se redibuja al mostrarla.
                tabsNav.querySelector(`a[href="#${pane.id}"]`)?.addEventListener('click', () => {
                    setTimeout(() => {
                        if (map) {
                            google.maps.event.trigger(map, 'resize');
                            if (marker) map.panTo(marker.getPosition());
                        }
                    }, 150);
                });
            };

            bootGoogle();
            const draft = readonly ? null : loadLocal(incidentId);
            if (draft) {
                restoring = true;

                fieldOf(form, 'actual_at').value = draft.actual_at || '';
                if (draft.location) {
                    locationFields.forEach((name) => {
                        const field = form.querySelector(`[name="${name}"]`);
                        if (field && draft.location[name] !== undefined) {
                            field.value = draft.location[name];
                        }
                    });
                }

                if (draft.reporter) {
                    reporterFields.forEach((name) => {
                        const field = form.querySelector(`[name="${name}"]`);
                        if (field && draft.reporter[name] !== undefined) {
                            field.value = draft.reporter[name];
                        }
                    });
                }

                form.querySelectorAll('input[name="priority"]').forEach((radio) => {
                    radio.checked = radio.value === String(draft.priority);
                });
                if (draft.reception_mode_id) {
                    modes.setValue(String(draft.reception_mode_id), true);
                }
                if (draft.corporation_id) {
                    corporations?.setValue(String(draft.corporation_id), true);
                }
                if (draft.catalogs) {
                    Object.entries(draft.catalogs).forEach(([name, value]) => {
                        if (value && corpCatalogs[name]) corpCatalogs[name].setValue(String(value), true);
                    });
                }
                if (draft.patrol_flag !== undefined) {
                    fieldOf(form, 'patrol_flag').checked = !!draft.patrol_flag;
                }
                if (draft.corporation_notice !== undefined) {
                    fieldOf(form, 'corporation_notice').value = draft.corporation_notice;
                }
                fieldOf(form, 'relevant').checked = !!draft.relevant;
                fieldOf(form, 'reviewed').checked = !!draft.reviewed;
                fieldOf(form, 'notice_flag').checked = !!draft.notice_flag;
                fieldOf(form, 'dl_flag').checked = !!draft.dl_flag;
                fieldOf(form, 'cameras_flag').checked = !!draft.cameras_flag;
                fieldOf(form, 'pel_flag').checked = !!draft.pel_flag;
                fieldOf(form, 'avper_flag').checked = !!draft.avper_flag;
                fieldOf(form, 'avtel_flag').checked = !!draft.avtel_flag;
                fieldOf(form, 'happening').checked = !!draft.happening;

                if (draft.incident_type_id) {
                    types.addOption({ value: String(draft.incident_type_id), text: draft.incident_type_label || String(draft.incident_type_id) });
                    types.setValue(String(draft.incident_type_id), true);
                    lastType = types.getValue();
                }

                if (draft.incident_subtype_id) {
                    subtypes.addOption({ value: String(draft.incident_subtype_id), text: draft.incident_subtype_label || String(draft.incident_subtype_id) });
                    subtypes.setValue(String(draft.incident_subtype_id), true);
                }

                restoring = false;
            }

            if (!readonly) {
                pane.addEventListener('input', persist);
                pane.addEventListener('change', persist);
            }

            // Incidente Activo (despachador asignado): cada dato base que cambia se guarda en la base de datos.
            if (form.dataset.autosave === '1') {
                let autosaveTimer = null;

                const showAutosaveAlert = (html) => {
                    if (alertBox) alertBox.innerHTML = html;
                };

                const autosave = () => {
                    clearTimeout(autosaveTimer);
                    autosaveTimer = setTimeout(async () => {
                        const body = new FormData(form);
                        body.set(csrf.name, csrf.hash);

                        try {
                            const response = await fetch(form.action, { method: 'POST', body, headers: { Accept: 'application/json' } });
                            const data = await response.json();
                            applyCsrf(data);

                            showAutosaveAlert(response.ok ? '' : `<div class="alert alert-danger" role="alert">${escapeHtml(data.error)}</div>`);
                        } catch (error) {
                            showAutosaveAlert('<div class="alert alert-danger" role="alert">No se guardó el cambio (sin conexión).</div>');
                        }
                    }, 600);
                };

                pane.addEventListener('change', autosave);
            }

            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                // Supervisor: guarda los cambios sin cambiar el estado ni cerrar la captura; el formulario sigue abierto.
                if (form.dataset.supervise === '1') {
                    const superviseButton = form.querySelector('button[type="submit"]');
                    const superviseBody = new FormData(form);
                    superviseBody.set(csrf.name, csrf.hash);
                    superviseButton.disabled = true;

                    try {
                        const response = await fetch(form.action, { method: 'POST', body: superviseBody, headers: { Accept: 'application/json' } });
                        const data = await response.json();
                        applyCsrf(data);

                        alertBox.innerHTML = response.ok
                            ? `<div class="alert alert-success" role="alert">${escapeHtml(data.message)}</div>`
                            : `<div class="alert alert-danger" role="alert">${escapeHtml(data.error)}</div>`;
                        if (response.ok) notify('Cambios guardados.');
                    } catch (error) {
                        alertBox.innerHTML = '<div class="alert alert-danger" role="alert">No se pudo guardar (sin conexión o error inesperado).</div>';
                    } finally {
                        superviseButton.disabled = false;
                    }

                    return;
                }
                // Despachador asignado: guarda solo Corporación y Avisos (el incidente sigue Activo).
                if (form.dataset.assigned === '1') {
                    const dispatchButton = form.querySelector('button[type="submit"]');
                    const dispatchBody = new FormData(form);
                    dispatchBody.set(csrf.name, csrf.hash);
                    dispatchButton.disabled = true;

                    try {
                        const response = await fetch(`${incidentsUrl}/${incidentId}/despacho`, { method: 'POST', body: dispatchBody, headers: { Accept: 'application/json' } });
                        const data = await response.json();
                        applyCsrf(data);

                        alertBox.innerHTML = response.ok
                            ? `<div class="alert alert-success" role="alert">${escapeHtml(data.message)}</div>`
                            : `<div class="alert alert-danger" role="alert">${escapeHtml(data.error)}</div>`;
                        if (response.ok) notify('Despacho guardado.');
                    } catch (error) {
                        alertBox.innerHTML = '<div class="alert alert-danger" role="alert">No se pudo guardar (sin conexión o error inesperado).</div>';
                    } finally {
                        dispatchButton.disabled = false;
                    }

                    return;
                }

                // Campos obligatorios para terminar la captura: se avisa con un toast cuáles faltan.
                if (form.querySelector('button[type="submit"]')?.textContent.trim() === 'Terminar captura') {
                    const missingFields = [];
                    const filled = (name) => (form.querySelector(`[name="${name}"]`)?.value ?? '').trim() !== '';

                    if (!filled('incident_type_id')) missingFields.push('Tipo de incidente');
                    if (!filled('reception_mode_id')) missingFields.push('Modo de recepción');
                    if (!form.querySelector('[name="priority"]:checked')) missingFields.push('Prioridad');

                    [['location', 'Ubicación'], ['neighborhood', 'Colonia'], ['municipality', 'Municipio'], ['locality', 'Localidad'],
                     ['state', 'Entidad'], ['latitude', 'Latitud'], ['longitude', 'Longitud']].forEach(([name, label]) => {
                        if (!filled(name)) missingFields.push(label);
                    });

                    if (missingFields.length > 0) {
                        notify(`Faltan campos obligatorios: ${missingFields.join(', ')}.`, 'danger');
                        return;
                    }
                }

                if (!confirm('¿Terminar la captura de este incidente? Quedará Pendiente.')) {
                    return;
                }

                const submit = form.querySelector('button[type="submit"]');
                const body = new FormData(form);
                body.set(csrf.name, csrf.hash);

                submit.disabled = true;
                try {
                    const response = await fetch(form.action, { method: 'POST', body, headers: { Accept: 'application/json' } });
                    const data = await response.json();
                    applyCsrf(data);

                    if (!response.ok) notify(data.error || 'No se pudo terminar la captura.', 'danger');

                    if (response.ok) {
                        clearLocal(incidentId);
                        stopTimer(pane, data.captureLabel);

                        const badge = pane.querySelector('.js-status');
                        if (badge && data.statusLabel) badge.textContent = data.statusLabel;

                        // Terminada la captura, el incidente no se vuelve a editar desde aquí.
                        submit.dataset.locked = '1';
                        form.querySelectorAll('input, select, textarea, button').forEach((el) => { el.disabled = true; });

                        // La pestaña se vuelve a abrir con los permisos de Pendiente (notas, apoyo y cierre).
                        notify(data.message);
                        const folio = pane.querySelector('.h2')?.textContent.trim() ?? '';
                        closeTab(pane);
                        await openTab({ id: incidentId, folio }, true, 'reapertura_captura');
                        return;
                    }

                    alertBox.innerHTML = response.ok
                        ? `<div class="alert alert-success" role="alert">${escapeHtml(data.message)}</div>`
                        : `<div class="alert alert-danger" role="alert">${escapeHtml(data.error)}</div>`;
                } catch (error) {
                    alertBox.innerHTML = '<div class="alert alert-danger" role="alert">No se pudo guardar (sin conexión o error inesperado). Los datos siguen en el formulario.</div>';
                } finally {
                    if (submit.dataset.locked !== '1') submit.disabled = false;
                }
            });
        };

        // Índice vertical de la pestaña: cada sección (tarjeta con título) es un enlace que lleva a ella.
        const buildIncidentIndex = (pane) => {
            const cards = [...pane.querySelectorAll('.card')].filter((card) => card.querySelector(':scope > .card-header .card-title'));
            if (cards.length === 0) return;

            // Barra horizontal fija arriba de la pestaña: no quita ancho al incidente.
            const nav = document.createElement('nav');
            nav.className = 'incident-index sticky-top d-flex flex-wrap gap-1 pb-2 mb-3 border-bottom';
            // Se pega justo debajo de la barra de pestañas (su altura real), para que ambas vayan juntas al desplazar.
            nav.style.cssText = `top: ${4.5 * 16 + tabsNav.offsetHeight}px; z-index: 5; background: var(--tblr-bg-surface, #fff);`;

            const links = new Map();

            cards.forEach((card, index) => {
                card.id = `${pane.id}-sec-${index}`;
                card.style.scrollMarginTop = '6rem';

                const link = document.createElement('a');
                link.href = `#${card.id}`;
                link.className = 'btn btn-sm btn-ghost-secondary text-nowrap';
                link.textContent = card.querySelector(':scope > .card-header .card-title').textContent.trim();
                link.addEventListener('click', (event) => {
                    event.preventDefault();
                    card.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
                links.set(card, link);
                nav.appendChild(link);
            });

            // Sección actual: la primera tarjeta visible en la parte superior de la pantalla queda resaltada.
            const visible = new Set();
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => (entry.isIntersecting ? visible.add(entry.target) : visible.delete(entry.target)));

                const current = cards.find((card) => visible.has(card));
                if (!current) return;

                links.forEach((link, card) => {
                    const on = card === current;
                    link.classList.toggle('btn-secondary', on);
                    link.classList.toggle('btn-ghost-secondary', !on);
                });
            }, { rootMargin: '-120px 0px -60% 0px' });

            cards.forEach((card) => observer.observe(card));

            pane.prepend(nav);
        };

        // Abre la pestaña de un incidente y carga su formulario sin recargar la página.
        // activate: si la pestaña debe quedar seleccionada.
        const openTab = async (incident, activate, source = 'desconocido') => {
            const paneId = `pane-${incident.id}`;

            // Si ya está abierta, solo se selecciona.
            const existing = tabsNav.querySelector(`a[href="#${paneId}"]`);
            if (existing) {
                if (activate) existing.click();
                return;
            }

            const item = document.createElement('li');
            item.className = 'nav-item d-flex align-items-center';
            item.setAttribute('role', 'presentation');
            item.innerHTML = `<a class="nav-link" href="#${paneId}" data-bs-toggle="tab" role="tab">${escapeHtml(incident.folio)}</a>`;
            tabsNav.appendChild(item);

            const pane = document.createElement('div');
            pane.className = 'tab-pane';
            pane.id = paneId;
            pane.setAttribute('role', 'tabpanel');
            pane.innerHTML = '<div class="text-secondary">Cargando…</div>';
            tabsContent.appendChild(pane);

            refreshEmptyState();

            if (activate) item.querySelector('a').click();

            try {
                const response = await fetch(`${incidentsUrl}/${incident.id}/tab?source=${encodeURIComponent(source)}`, { headers: { Accept: 'text/html' } });
                pane.innerHTML = await response.text();
                buildIncidentIndex(pane);
                initForm(pane);
                startTimer(pane);
                addCloseButton(pane);

                // Si la pestaña ya estaba activa mientras cargaba, la tarjeta de acciones se muestra ahora.
                if (item.querySelector('a').classList.contains('active')) showDispatchActions(pane);
            } catch (error) {
                console.error('No se pudo cargar la pestaña', error);
                pane.innerHTML = '<div class="alert alert-danger" role="alert">No se pudo cargar el incidente.</div>';
            }
        };

        // Al cargar: abre una pestaña por cada incidente en estado Capturando.
        const loadCapturing = async () => {
            try {
                const response = await fetch(`${incidentsUrl}/capturing${serviceQuery}`, { headers: { Accept: 'application/json' } });
                const incidents = await response.json();

                for (const incident of incidents) {
                    await openTab(incident, false, 'capturando_al_cargar');
                }

                const firstTab = tabsNav.querySelector('a.nav-link');
                if (firstTab && !tabsNav.querySelector('a.nav-link.active')) {
                    firstTab.click();
                }
            } catch (error) {
                // Sin conexión: la página abre sin pestañas y el usuario puede crear un incidente nuevo.
            }
            refreshEmptyState();
        };

        newButton?.addEventListener('click', async () => {
            newButton.disabled = true;
            try {
                const body = new FormData();
                body.append(csrf.name, csrf.hash);

                const response = await fetch(`${incidentsUrl}/draft${serviceQuery}`, { method: 'POST', body, headers: { Accept: 'application/json' } });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    throw new Error(data.error || 'No se pudo crear el incidente.');
                }

                await openTab(data, true, 'nuevo');
            } catch (error) {
                alert(error.message || 'No se pudo crear el incidente. Comprueba la conexión e inténtalo de nuevo.');
            } finally {
                newButton.disabled = false;
            }
        });

        // Tomar asignación: el incidente Pendiente queda Activo y asignado a quien lo toma; su pestaña se abre sin botón de cerrar.
        const canDispatch = <?= json_encode((bool) auth()->user()->can('incidents.dispatch')) ?>;

        const takeIncident = async (id, folio) => {
            try {
                const body = new URLSearchParams();
                body.set(csrf.name, csrf.hash);

                const response = await fetch(`${incidentsUrl}/${id}/tomar`, { method: 'POST', headers: { Accept: 'application/json' }, body });
                const data = await response.json();
                applyCsrf(data);

                if (!response.ok || !data.ok) {
                    alert(data.error || 'No se pudo tomar la asignación.');
                    return;
                }

                // Si la pestaña ya estaba abierta (en solo lectura), se vuelve a abrir en modo despacho.
                const pane = document.getElementById(`pane-${id}`);
                if (pane) closeTab(pane);

                await openTab({ id, folio }, true, 'tomar_asignacion');
                notify('Asignación tomada.');
                refreshBoard();
            } catch (error) {
                alert('Sin conexión: no se pudo tomar la asignación. Vuelve a intentarlo.');
            }
        };

        // Tablero: Capturando (abre la pestaña) y Pendiente (abre la ficha en otra pestaña).
        const boardUrl = '<?= site_url('incidents/board') ?>' + serviceQuery;
        const boardCapturing = document.getElementById('board-capturing');
        const boardPending = document.getElementById('board-pending');
        const boardActive = document.getElementById('board-active');
        let boardSignature = '';

        // Color de cada fila según la prioridad: 1 rojo, 2 amarillo, 3 verde (colores claros de Tabler).
        const priorityColors = { 1: 'bg-red text-white', 2: 'bg-yellow text-dark', 3: 'bg-green text-white' };

        const boardRows = (tbody, rows, emptyText, withTake = false) => {
            const showTake = withTake && canDispatch;

            if (rows.length === 0) {
                tbody.innerHTML = `<tr><td colspan="${showTake ? 8 : 7}" class="text-secondary">${escapeHtml(emptyText)}</td></tr>`;
                return;
            }

            tbody.innerHTML = rows.map((row) => `
                <tr class="${priorityColors[row.priority] ?? ''}" data-id="${row.id}" data-folio="${escapeHtml(row.folio)}">
                    <td class="fw-bold">${escapeHtml(row.folio)}</td>
                    <td>${escapeHtml(row.date)}</td>
                    <td>${escapeHtml(row.time)}</td>
                    <td>${escapeHtml(row.type)}</td>
                    <td>${row.priority ?? '—'}</td>
                    <td>${row.since ? `<span class="js-since" data-since="${row.since}">—</span>` : '—'}</td>
                    ${showTake ? '<td><button type="button" class="btn btn-primary btn-sm js-take">Tomar asignación</button></td>' : ''}
                </tr>`).join('');
        };

        // Diferencia entre el reloj del servidor y el de este equipo: el cronómetro usa la hora del servidor.
        let serverOffset = 0;

        const renderBoard = (data) => {
            if (data.now) serverOffset = data.now - Date.now() / 1000;
            if (boardCapturing) boardRows(boardCapturing, data.capturing, 'No hay incidentes en captura.');
            boardRows(boardPending, data.pending, 'No hay incidentes pendientes.', true);
            if (boardActive) boardRows(boardActive, data.active ?? [], 'No hay incidentes activos.');
        };

        // Cronómetro de cada incidente Pendiente en el tablero (se actualiza cada segundo).
        setInterval(() => {
            const now = Date.now() / 1000 + serverOffset;

            document.querySelectorAll('#board-pending .js-since, #board-capturing .js-since, #board-active .js-since').forEach((el) => {
                el.textContent = formatDuration(Math.max(0, now - Number(el.dataset.since)));
            });
        }, 1000);

        boardCapturing?.addEventListener('click', (event) => {
            const row = event.target.closest('tr[data-id]');
            if (!row) return;

            const incident = { id: row.dataset.id, folio: row.dataset.folio };
            const existing = tabsNav.querySelector(`a[href="#pane-${incident.id}"]`);

            if (existing) {
                existing.click();
            } else {
                openTab(incident, true, 'tablero_capturando');
            }
        });

        boardPending.addEventListener('click', (event) => {
            const take = event.target.closest('.js-take');
            if (take) {
                const takeRow = take.closest('tr[data-id]');
                takeIncident(takeRow.dataset.id, takeRow.dataset.folio);
                return;
            }

            const row = event.target.closest('tr[data-id]');
            if (!row) return;

            const incident = { id: row.dataset.id, folio: row.dataset.folio };
            const existing = tabsNav.querySelector(`a[href="#pane-${incident.id}"]`);

            if (existing) {
                existing.click();
            } else {
                openTab(incident, true, 'tablero_pendiente');
            }
        });

        // Tablero: consulta el servidor cada 5 segundos y redibuja solo si algo cambió.
        const refreshBoard = async () => {
            try {
                const response = await fetch(boardUrl, { headers: { Accept: 'application/json' } });
                if (!response.ok) return;

                const data = await response.json();
                const signature = JSON.stringify(data);
                if (signature === boardSignature) return;

                boardSignature = signature;
                renderBoard(data);
            } catch (error) {
                // Sin conexión: se mantiene la última lista mostrada.
            }
        };

        refreshBoard();
        setInterval(refreshBoard, 60000);

        loadCapturing();
    });
</script>
<?= $this->endSection() ?>
