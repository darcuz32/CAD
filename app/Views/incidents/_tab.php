<?php
/**
 * Fragmento de la pestaña de un incidente (se inserta en Inicio, sin recargar la página).
 *
 * @var array<string, mixed>      $incident
 * @var array<string, mixed>|null $type
 * @var array<string, mixed>|null $subtype
 * @var array<string, string>     $statuses
 */
$id          = (string) $incident['id'];
$createdAt   = strtotime((string) $incident['created_at']);
$createdDate = region_datetime((string) $incident['created_at'], 'd/m/Y');

// Hora de recepción: es la hora de creación del incidente (zona de la región).
$receptionTime = region_datetime((string) $incident['created_at'], 'H:i');

$actualAt = $incident['actual_at']
    ? region_datetime((string) $incident['actual_at'], 'Y-m-d\TH:i')
    : '';

$capturing = $incident['status'] === 'capturando';
$elapsed   = max(0, time() - $createdAt);
$stored    = (int) ($incident['capture_seconds'] ?? 0);
$format    = static fn (int $s): string => sprintf('%02d:%02d:%02d', intdiv($s, 3600), intdiv($s % 3600, 60), $s % 60);
?>
<div class="row g-3 align-items-end border-bottom pb-3 mb-3">
    <div class="col">
        <div class="text-secondary small">Folio</div>
        <div class="h2 mb-0"><?= esc($incident['folio']) ?></div>
    </div>
    <div class="col">
        <div class="text-secondary small">Servicio de emergencia</div>
        <div class="fw-bold"><?= $service ? esc($service['phone'] . ' · ' . $service['name']) : '—' ?></div>
    </div>
    <div class="col">
        <div class="text-secondary small">Fecha</div>
        <div class="fw-bold"><?= esc($createdDate) ?></div>
    </div>
    <div class="col">
        <div class="text-secondary small">Hora de recepción</div>
        <div class="fw-bold"><?= esc($receptionTime) ?></div>
    </div>
    <div class="col">
        <div class="text-secondary small">Usuario</div>
        <div class="fw-bold"><?= (int) $incident['created_by'] ?></div>
    </div>
    <div class="col">
        <div class="text-secondary small">Tiempo de captura</div>
        <?php if ($capturing) : ?>
            <div class="fw-bold js-timer" data-started="<?= $createdAt ?>" data-server-now="<?= time() ?>"><?= $format($elapsed) ?></div>
        <?php else : ?>
            <div class="fw-bold js-timer-final"><?= $format($stored) ?></div>
        <?php endif ?>
    </div>
    <div class="col-auto">
        <span class="badge bg-yellow-lt js-status"><?= esc($statuses[$incident['status']] ?? $incident['status']) ?></span>
    </div>
</div>

<div class="js-alert">
<?php if (! $editable) : ?>
    <div class="alert alert-info" role="alert">Consulta de solo lectura.</div>
<?php endif ?>
</div>

<form id="incident-form-<?= $id ?>" action="<?= $isDispatch ? url_to('incidents.dispatch.save', $id) : url_to('incidents.update', $id) ?>" method="post" autocomplete="off"
      data-incident-form data-readonly="<?= $editable ? '0' : '1' ?>" data-assigned="<?= $dispatchEditable ? '1' : '0' ?>" data-supervise="<?= $supervisorEdit ? '1' : '0' ?>" class="d-flex flex-column">
    <?= csrf_field() ?>

    <fieldset <?= $editable ? '' : 'disabled' ?> class="m-0 p-0 border-0">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Incidente</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <label class="form-label" for="type-<?= $id ?>">Tipo de incidente</label>
                    <select id="type-<?= $id ?>" name="incident_type_id" placeholder="Escribe un código o nombre…">
                        <?php if ($type) : ?>
                            <option value="<?= (int) $type['id'] ?>" selected><?= esc($type['code'] . ' · ' . $type['name']) ?></option>
                        <?php endif ?>
                    </select>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label" for="subtype-<?= $id ?>">Subtipo de incidente <span class="text-secondary">(opcional)</span></label>
                    <select id="subtype-<?= $id ?>" name="incident_subtype_id" placeholder="Primero elige un tipo…">
                        <?php if ($subtype) : ?>
                            <option value="<?= (int) $subtype['id'] ?>" selected><?= esc($subtype['code'] . ' · ' . $subtype['name']) ?></option>
                        <?php endif ?>
                    </select>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label" for="mode-<?= $id ?>">Modo de recepción</label>
                    <select id="mode-<?= $id ?>" name="reception_mode_id" placeholder="Elige un modo…">
                        <option value="">Elige un modo…</option>
                        <?php foreach ($modes as $mode) : ?>
                            <option value="<?= (int) $mode['id'] ?>" <?= (int) $incident['reception_mode_id'] === (int) $mode['id'] ? 'selected' : '' ?>>
                                <?= esc($mode['code'] . ' · ' . $mode['name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-12 col-lg-5">
                    <label class="form-label" for="actual_at-<?= $id ?>">Fecha y hora real <span class="text-secondary">(opcional)</span></label>
                    <input type="datetime-local" class="form-control" id="actual_at-<?= $id ?>" name="actual_at" step="60"
                           value="<?= esc($actualAt) ?>">
                </div>
                <div class="col-12 col-lg-3">
                    <label class="form-label">Prioridad</label>
                    <style>
                        /* Prioridad: color claro cuando no está elegida; color pleno y texto blanco cuando sí lo está. */
                        .priority-group .btn-check:checked + .priority-1 { background-color: #d63939 !important; color: #fff !important; }
                        .priority-group .btn-check:checked + .priority-2 { background-color: #f59f00 !important; color: #fff !important; }
                        .priority-group .btn-check:checked + .priority-3 { background-color: #2fb344 !important; color: #fff !important; }
                    </style>
                    <div class="btn-group w-100 priority-group" role="group" aria-label="Prioridad">
                        <?php foreach ([1, 2, 3] as $level) : ?>
                            <input type="radio" class="btn-check" name="priority" id="priority-<?= $id ?>-<?= $level ?>"
                                   value="<?= $level ?>" <?= (int) $incident['priority'] === $level ? 'checked' : '' ?>>
                            <label class="btn bg-<?= ['1' => 'red', '2' => 'yellow', '3' => 'green'][$level] ?>-lt text-<?= ['1' => 'red', '2' => 'yellow', '3' => 'green'][$level] ?> priority-<?= $level ?>" for="priority-<?= $id ?>-<?= $level ?>"><?= $level ?></label>
                        <?php endforeach ?>
                    </div>
                </div>

                <div class="col-12 col-lg-4 d-flex align-items-end">
            <div class="d-flex flex-wrap gap-4">
                <label class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="relevant" value="1" <?= $incident['relevant'] ? 'checked' : '' ?>>
                    <span class="form-check-label">Relevante</span>
                </label>
                <label class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="reviewed" value="1" <?= $incident['reviewed'] ? 'checked' : '' ?>>
                    <span class="form-check-label">Revisado</span>
                </label>
                <label class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="happening" value="1" <?= $incident['happening'] ? 'checked' : '' ?>>
                    <span class="form-check-label">Sucediendo</span>
                </label>
            </div>
                </div>
            </div>

        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Ubicación</h3>
        </div>
        <div class="card-body">
            <?php
            $locationFields = [
                'location'      => ['Ubicación', 'col-12 col-md-6', 'text', 255],
                'neighborhood'  => ['Colonia', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'municipality'  => ['Municipio', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'cross_streets' => ['Entre calles', 'col-12 col-md-6', 'text', 255],
                'locality'      => ['Localidad', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'state'         => ['Entidad', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reference'     => ['Referencia', 'col-12 col-lg-6', 'text', 255],
                'latitude'      => ['Latitud', 'col-12 col-md-6 col-lg-3', 'number', 90],
                'longitude'     => ['Longitud', 'col-12 col-md-6 col-lg-3', 'number', 180],
            ];
            ?>
            <div class="row g-3">
                <?php foreach ($locationFields as $name => [$label, $class, $type, $limit]) : ?>
                    <div class="<?= $class ?>">
                        <label class="form-label" for="<?= $name ?>-<?= $id ?>"><?= esc($label) ?></label>
                        <?php if ($type === 'number') : ?>
                            <input type="text" inputmode="decimal" class="form-control" id="<?= $name ?>-<?= $id ?>" name="<?= $name ?>"
                                   pattern="-?[0-9]+([.,][0-9]+)?" placeholder="Ej. 25.4362589" autocomplete="off"
                                   value="<?= esc((string) ($incident[$name] ?? '')) ?>">
                        <?php else : ?>
                            <?php if ($name === 'location') : ?>
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="location-<?= $id ?>" name="location" autocomplete="off"
                                           maxlength="<?= $limit ?>" placeholder="Escribe una dirección…"
                                           value="<?= esc((string) ($incident[$name] ?? '')) ?>">
                                    <div class="list-group position-absolute w-100 shadow bg-body js-suggest" style="z-index: 1050;" hidden></div>
                                </div>
                            <?php else : ?>
                                <input type="text" class="form-control" id="<?= $name ?>-<?= $id ?>" name="<?= $name ?>"
                                       maxlength="<?= $limit ?>" value="<?= esc((string) ($incident[$name] ?? '')) ?>">
                            <?php endif ?>
                        <?php endif ?>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="mt-3">
                <div class="js-map rounded border mb-1" style="height: 320px;"></div>
                <div class="form-hint">Escribe la dirección para ver sugerencias, o toca el mapa para fijar el punto.</div>
                <div class="small text-warning mt-1 js-geo-status"></div>
            </div>
        </div>
    </div>
    </fieldset>

    <?php /* Corporación y Avisos: son las únicas secciones que modifica el despachador asignado. */ ?>
    <fieldset <?= ($editable || $dispatchEditable || $canRequest) ? '' : 'disabled' ?> class="m-0 p-0 border-0">
    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Corporación</h3>
        </div>
        <div class="card-body">
            <label class="form-label" for="corporation-<?= $id ?>">Corporación</label>
            <?php if ($isDispatch) : ?>
            <label class="form-label" for="dispatch-corp-<?= $id ?>">Corporación de este despacho</label>
            <input type="text" class="form-control" id="dispatch-corp-<?= $id ?>" value="<?= esc((string) $dispatchCorporationName) ?>" disabled>

            <div class="row g-2 mt-1">
                <?php
                $corpSelects = ['service_id' => 'Servicio', 'zone_id' => 'Zona', 'subzone_id' => 'Subzona', 'zc_id' => 'ZC'];
                foreach ($corpSelects as $field => $label) :
                ?>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="<?= $field ?>-<?= $id ?>"><?= esc($label) ?></label>
                        <select id="<?= $field ?>-<?= $id ?>" name="<?= $field ?>">
                            <option value="">—</option>
                            <?php foreach ($corpLists[$field] as $option) : ?>
                                <option value="<?= (int) $option['id'] ?>" <?= (int) ($incident[$field] ?? 0) === (int) $option['id'] ? 'selected' : '' ?>>
                                    <?= esc($option['name']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                <?php endforeach ?>
                <div class="col-6 col-md-3">
                    <label class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="patrol_flag" value="1" <?= $incident['patrol_flag'] ? 'checked' : '' ?>>
                        <span class="form-check-label">Rondín</span>
                    </label>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="corporation_notice-<?= $id ?>">Notificación de servicio a corporación</label>
                    <input type="text" class="form-control" id="corporation_notice-<?= $id ?>" name="corporation_notice" maxlength="255"
                           value="<?= esc((string) ($incident['corporation_notice'] ?? '')) ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="cancel_reason-<?= $id ?>">Motivo de cancelación</label>
                    <input type="text" class="form-control" id="cancel_reason-<?= $id ?>" value="<?= esc((string) $cancelReasonName) ?>" disabled>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="close_reason-<?= $id ?>">Motivo de cierre</label>
                    <input type="text" class="form-control" id="close_reason-<?= $id ?>" value="<?= esc((string) $closeReasonName) ?>" disabled>
                </div>
            </div>
            <?php endif ?>

            <?php if (! $isDispatch) : ?>
            <div class="mt-3">
                <div class="form-label mb-1">Corporaciones de la matriz</div>
                <div class="js-matrix">
                <?php if ($matrix === []) : ?>
                    <div class="text-secondary small">Sin matriz para este tipo de incidente.</div>
                <?php endif ?>
                <?php foreach ($matrix as $name) : ?>
                    <span class="badge bg-blue-lt me-1 mb-1"><?= esc($name) ?></span>
                <?php endforeach ?>
                </div>

                <div class="form-label mb-1 mt-2">Corporaciones adicionales</div>
                <?php if ($requests === []) : ?>
                    <div class="text-secondary small">Ninguna.</div>
                <?php endif ?>
                <?php foreach ($requests as $request) : ?>
                    <span class="badge bg-yellow-lt me-1 mb-1">
                        <?= esc($request['code'] . ' · ' . $request['name']) ?>
                        — <?= $request['status'] === 'dispatched' ? 'Despachada ' . esc((string) $request['dispatch_folio']) : 'Borrador' ?>
                        <?php if ($canRequest && $request['status'] === 'draft') : ?>
                            <button type="button" class="btn-close btn-close-white ms-1 js-request-remove" data-id="<?= (int) $request['id'] ?>" aria-label="Quitar corporación" title="Quitar"></button>
                        <?php endif ?>
                    </span>
                <?php endforeach ?>

                <?php if ($canRequest) : ?>
                    <div class="input-group mt-2">
                        <select class="form-select js-request-corp">
                            <option value="">Agregar corporación…</option>
                            <?php foreach ($corporations as $corporation) : ?>
                                <option value="<?= (int) $corporation['id'] ?>"><?= esc($corporation['code']) ?> · <?= esc($corporation['name']) ?></option>
                            <?php endforeach ?>
                        </select>
                        <button type="button" class="btn btn-primary js-request-add">Agregar</button>
                    </div>
                <?php endif ?>
            </div>
            <?php endif ?>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Avisos</h3>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-4 mb-3">
                <label class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="notice_flag" value="1" <?= $incident['notice_flag'] ? 'checked' : '' ?>>
                    <span class="form-check-label">Avisos</span>
                </label>
                <label class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="dl_flag" value="1" <?= $incident['dl_flag'] ? 'checked' : '' ?>>
                    <span class="form-check-label">DL</span>
                </label>
                <label class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="cameras_flag" value="1" <?= $incident['cameras_flag'] ? 'checked' : '' ?>>
                    <span class="form-check-label">Cámaras</span>
                </label>
            </div>
            <div class="row g-2">
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-missing-count" id="missing-persons-<?= $id ?>"
                               readonly aria-label="Número de desaparecidos" value="<?= (int) $missingCount ?>">
                        <button type="button" class="btn btn-primary js-missing-add" aria-label="Agregar desaparecido"
                                data-bs-toggle="modal" data-bs-target="#missing-form-modal" <?= $canMissing ? '' : 'disabled' ?>>+</button>
                        <button type="button" class="btn btn-primary js-missing-list"
                                data-bs-toggle="modal" data-bs-target="#missing-list-modal">Desaparecidos</button>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-attach-count" id="attachments-<?= $id ?>"
                               readonly aria-label="Número de adjuntos" value="<?= (int) $attachmentCount ?>">
                        <button type="button" class="btn btn-primary js-attach-add" aria-label="Agregar adjunto"
                                data-bs-toggle="modal" data-bs-target="#attachment-form-modal" <?= $canAttach ? '' : 'disabled' ?>>+</button>
                        <button type="button" class="btn btn-primary js-attach-list"
                                data-bs-toggle="modal" data-bs-target="#attachment-list-modal">Adjuntos</button>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-extortion-count" id="extortions-<?= $id ?>"
                               readonly aria-label="Número de extorsiones" value="<?= (int) $extortionCount ?>">
                        <button type="button" class="btn btn-primary js-extortion-add" aria-label="Agregar extorsión"
                                data-bs-toggle="modal" data-bs-target="#extortion-form-modal" <?= $canExtortion ? '' : 'disabled' ?>>+</button>
                        <button type="button" class="btn btn-primary js-extortion-list"
                                data-bs-toggle="modal" data-bs-target="#extortion-list-modal">Extorsiones</button>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-linked-count" id="linked-<?= $id ?>"
                               readonly aria-label="Número de incidentes ligados" value="<?= (int) $linkedCount ?>">
                        <button type="button" class="btn btn-primary js-linked-list"
                                data-bs-toggle="modal" data-bs-target="#linked-list-modal">Ligados</button>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-divided-count" id="divided-<?= $id ?>"
                               readonly aria-label="Número de divididos" value="<?= (int) $dividedCount ?>">
                        <button type="button" class="btn btn-primary js-divided-list"
                                data-bs-toggle="modal" data-bs-target="#divided-list-modal">Divididos</button>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-injured-count" id="injured-<?= $id ?>"
                               readonly aria-label="Número de heridos" value="<?= (int) $injuredCount ?>">
                        <button type="button" class="btn btn-primary js-injured-add" aria-label="Agregar herido"
                                data-bs-toggle="modal" data-bs-target="#injured-form-modal" <?= $canInjured ? '' : 'disabled' ?>>+</button>
                        <button type="button" class="btn btn-primary js-injured-list"
                                data-bs-toggle="modal" data-bs-target="#injured-list-modal">Heridos</button>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-deceased-count" id="deceased-<?= $id ?>"
                               readonly aria-label="Número de fallecidos" value="<?= (int) $deceasedCount ?>">
                        <span class="input-group-text">Fallecidos</span>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-detained-count" id="detained-<?= $id ?>"
                               readonly aria-label="Número de detenidos" value="<?= (int) $detainedCount ?>">
                        <button type="button" class="btn btn-primary js-detained-add" aria-label="Agregar detenido"
                                data-bs-toggle="modal" data-bs-target="#detained-form-modal" <?= $canDetained ? '' : 'disabled' ?>>+</button>
                        <button type="button" class="btn btn-primary js-detained-list"
                                data-bs-toggle="modal" data-bs-target="#detained-list-modal">Detenidos</button>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group">
                        <input type="text" inputmode="numeric" class="form-control text-center js-vehicle-count" id="vehicles-<?= $id ?>"
                               readonly aria-label="Número de vehículos" value="<?= (int) $vehicleCount ?>">
                        <button type="button" class="btn btn-primary js-vehicle-add" aria-label="Agregar vehículo"
                                data-bs-toggle="modal" data-bs-target="#vehicle-form-modal" <?= $canVehicle ? '' : 'disabled' ?>>+</button>
                        <button type="button" class="btn btn-primary js-vehicle-list"
                                data-bs-toggle="modal" data-bs-target="#vehicle-list-modal">Vehículos</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </fieldset>

    <fieldset <?= $editable ? '' : 'disabled' ?> class="m-0 p-0 border-0">
    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Persona reportante</h3>
        </div>
        <div class="card-body">
            <?php
            $reporterFields = [
                'reporter_first_name'       => ['Nombre', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reporter_second_name'      => ['Segundo nombre', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reporter_paternal_surname' => ['Apellido paterno', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reporter_maternal_surname' => ['Apellido materno', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reporter_sex'              => ['Sexo', 'col-12 col-md-6 col-lg-3', 'select', 0],
                'reporter_age'              => ['Edad', 'col-12 col-md-6 col-lg-3', 'number', 120],
                'reporter_phone'            => ['Teléfono', 'col-12 col-md-6 col-lg-3', 'text', 20],
                'reporter_contact_phone'    => ['Teléfono de contacto', 'col-12 col-md-6 col-lg-3', 'text', 20],
                'reporter_address'          => ['Domicilio', 'col-12 col-lg-6', 'text', 255],
                'reporter_city'             => ['Ciudad', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reporter_municipality'     => ['Municipio', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reporter_state'            => ['Entidad', 'col-12 col-md-6 col-lg-3', 'text', 120],
                'reporter_postal_code'      => ['Código postal', 'col-12 col-md-6 col-lg-3', 'text', 10],
                'reporter_country'          => ['País', 'col-12 col-md-6 col-lg-3', 'text', 80],
                'reporter_nationality'      => ['Nacionalidad', 'col-12 col-md-6 col-lg-3', 'text', 80],
            ];
            $sexes = ['Masculino', 'Femenino', 'No especificado'];
            ?>
            <div class="row g-3">
                <?php foreach ($reporterFields as $name => [$label, $class, $type, $limit]) : ?>
                    <?php $value = (string) ($incident[$name] ?? ''); ?>
                    <div class="<?= $class ?>">
                        <label class="form-label" for="<?= $name ?>-<?= $id ?>"><?= esc($label) ?></label>
                        <?php if ($type === 'select') : ?>
                            <select class="form-select" id="<?= $name ?>-<?= $id ?>" name="<?= $name ?>">
                                <option value="">Selecciona…</option>
                                <?php foreach ($sexes as $sex) : ?>
                                    <option value="<?= esc($sex) ?>" <?= $value === $sex ? 'selected' : '' ?>><?= esc($sex) ?></option>
                                <?php endforeach ?>
                            </select>
                        <?php elseif ($type === 'number') : ?>
                            <input type="number" class="form-control" id="<?= $name ?>-<?= $id ?>" name="<?= $name ?>"
                                   min="0" max="<?= $limit ?>" step="1" value="<?= esc($value) ?>">
                        <?php else : ?>
                            <input type="text" class="form-control" id="<?= $name ?>-<?= $id ?>" name="<?= $name ?>"
                                   maxlength="<?= $limit ?>" value="<?= esc($value) ?>">
                        <?php endif ?>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
    </fieldset>

    <div class="d-flex justify-content-between align-items-center mt-3 gap-2">
        <?php if ($canCancel) : ?>
            <button type="button" class="btn btn-danger js-cancel-open">Cancelar folio</button>
        <?php else : ?>
            <span></span>
        <?php endif ?>
        <?php if ($creatorEditable) : ?>
            <button type="submit" class="btn btn-primary">Terminar captura</button>
        <?php elseif ($supervisorEdit) : ?>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        <?php elseif ($dispatchEditable) : ?>
            <button type="submit" class="btn btn-primary">Guardar despacho</button>
        <?php endif ?>
    </div>
</form>

<?php if ($isDispatch) : ?>
<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Unidades asignadas</h3>
    </div>
    <div class="card-body">
        <?php if ($canAssignUnits) : ?>
            <form class="js-dispatch-unit-form mb-3" action="<?= url_to('incidents.units.assign', $id) ?>" method="post" autocomplete="off">
                <?= csrf_field() ?>
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label" for="unit-select-<?= $id ?>">Unidad</label>
                        <select class="js-unit-select" id="unit-select-<?= $id ?>" name="unit_id" required>
                            <option value="">Elige una unidad…</option>
                            <?php foreach ($units as $unit) : ?>
                                <option value="<?= (int) $unit['id'] ?>"><?= esc($unit['code']) ?> · <?= esc($unit['name']) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label" for="unit-start-<?= $id ?>">Inicio</label>
                        <input type="datetime-local" class="form-control" id="unit-start-<?= $id ?>" name="starts_at" value="<?= esc($defaultStart) ?>" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label" for="unit-end-<?= $id ?>">Fin (opcional)</label>
                        <input type="datetime-local" class="form-control" id="unit-end-<?= $id ?>" name="ends_at">
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Asignar</button>
                    </div>
                </div>
                <div class="form-hint">Sin fin, la unidad queda ocupada hasta que la liberes.</div>
            </form>
        <?php endif ?>

        <?php if ($unitAssignments === []) : ?>
            <div class="text-secondary small">Sin unidades asignadas.</div>
        <?php endif ?>

        <?php foreach ($unitAssignments as $assignment) : ?>
            <div class="border rounded p-2 mb-2">
                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                    <div>
                        <strong><?= esc($assignment['unit']) ?></strong>
                        <div class="small text-secondary">
                            Inicio <?= esc($assignment['start']) ?> · Fin <?= $assignment['end'] !== null ? esc($assignment['end']) : 'sin definir' ?>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge <?= $assignment['released'] ? 'bg-secondary-lt' : 'bg-green-lt' ?>"><?= $assignment['released'] ? 'Liberada' : 'Asignada' ?></span>
                        <?php if ($canAssignUnits && ! $assignment['released']) : ?>
                            <form class="js-dispatch-unit-form" action="<?= url_to('incidents.units.release', $id, $assignment['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-primary">Liberar</button>
                            </form>
                        <?php endif ?>
                    </div>
                </div>

                <?php if ($assignment['notes'] !== []) : ?>
                    <ul class="small mt-2 mb-1 ps-3">
                        <?php foreach ($assignment['notes'] as $note) : ?>
                            <li><?= esc(region_datetime((string) $note['created_at'], 'd/m/Y H:i')) ?> · <?= esc((string) $note['username']) ?>: <?= esc($note['note']) ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>

                <?php if ($canAssignUnits) : ?>
                    <form class="js-dispatch-unit-form mt-2" action="<?= url_to('incidents.units.note', $id, $assignment['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="input-group">
                            <input type="text" class="form-control" name="note" maxlength="2000" placeholder="Agregar una nota a esta asignación…" required>
                            <button type="submit" class="btn btn-primary">Agregar nota</button>
                        </div>
                    </form>
                <?php endif ?>
            </div>
        <?php endforeach ?>
    </div>
</div>
<?php endif ?>

<?php if ($isDispatchChild && ($dispatchCancelable || $dispatchClosable)) : ?>
    <div class="card mt-3 border-danger">
        <div class="card-body">
            <p class="text-secondary small mb-3">Estas acciones solo afectan a este despacho de corporación.</p>
            <div class="row g-2 align-items-end">
                <?php if ($dispatchCancelable) : ?>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="dispatch-cancel-<?= $id ?>">Motivo de cancelación</label>
                        <select class="form-select js-dispatch-cancel-reason" id="dispatch-cancel-<?= $id ?>">
                            <option value="">Elige un motivo…</option>
                            <?php foreach ($cancelReasons as $reason) : ?>
                                <option value="<?= (int) $reason['id'] ?>"><?= esc($reason['name']) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 text-end">
                        <button type="button" class="btn btn-danger js-dispatch-cancel">Cancelar despacho</button>
                    </div>
                <?php endif ?>
                <?php if ($dispatchClosable) : ?>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="dispatch-close-<?= $id ?>">Motivo de cierre</label>
                        <select class="form-select js-dispatch-close-reason" id="dispatch-close-<?= $id ?>">
                            <option value="">Elige un motivo…</option>
                            <?php foreach ($closeReasons as $reason) : ?>
                                <option value="<?= (int) $reason['id'] ?>"><?= esc($reason['name']) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 text-end">
                        <button type="button" class="btn btn-danger js-dispatch-close">Cerrar despacho</button>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>
<?php endif ?>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Notas</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive mb-3">
            <table class="table table-sm table-vcenter mb-0">
                <thead>
                    <tr>
                        <th>Fecha y hora</th>
                        <th>Usuario</th>
                        <th>Nota</th>
                    </tr>
                </thead>
                <tbody class="js-notes-body">
                    <?php if ($notes === []) : ?>
                        <tr class="js-notes-empty">
                            <td colspan="3" class="text-secondary">Sin notas.</td>
                        </tr>
                    <?php endif ?>
                    <?php foreach ($notes as $note) : ?>
                        <tr>
                            <td class="text-nowrap"><?= esc(region_datetime((string) $note['created_at'], 'd/m/Y H:i')) ?></td>
                            <td><?= esc((string) $note['username']) ?></td>
                            <td style="white-space: pre-wrap"><?= esc((string) $note['note']) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <?php if ($canNote) : ?>
            <form class="js-note-form" action="<?= url_to('incidents.notes', $id) ?>" method="post" autocomplete="off">
                <?= csrf_field() ?>
                <label class="form-label" for="note-<?= $id ?>">Nueva nota</label>
                <textarea class="form-control" id="note-<?= $id ?>" name="note" rows="2" maxlength="2000" required></textarea>
                <div class="text-end mt-2">
                    <button type="submit" class="btn btn-primary">Agregar nota</button>
                </div>
            </form>
        <?php endif ?>
    </div>
</div>

<?php if ($canCancel) : ?>
    <div class="card mt-3 border-danger js-cancel-box" hidden>
        <div class="card-body">
            <label class="form-label" for="cancel-reason-<?= $id ?>">Motivo de la cancelación</label>
            <textarea class="form-control js-cancel-reason" id="cancel-reason-<?= $id ?>" rows="2" maxlength="255"></textarea>
            <div class="d-flex justify-content-end gap-2 mt-2">
                <button type="button" class="btn btn-link js-cancel-close">Volver</button>
                <button type="button" class="btn btn-danger js-cancel-confirm">Confirmar cancelación</button>
            </div>
        </div>
    </div>
<?php endif ?>
