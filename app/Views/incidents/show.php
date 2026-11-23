<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Incidente <?= esc($incident['folio']) ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Incidentes<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?>Folio <?= esc($incident['folio']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$duration = (int) ($incident['capture_seconds'] ?? 0);
$durationLabel = sprintf('%02d:%02d:%02d', intdiv($duration, 3600), intdiv($duration % 3600, 60), $duration % 60);
?>
<div class="card" style="max-width: 48rem">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">Folio</dt>
            <dd class="col-sm-8 fw-bold"><?= esc($incident['folio']) ?></dd>

            <dt class="col-sm-4">Estado</dt>
            <dd class="col-sm-8"><?= esc($statuses[$incident['status']] ?? $incident['status']) ?></dd>

            <?php if ($incident['status'] === 'cancelado') : ?>
                <dt class="col-sm-4">Motivo de cancelación</dt>
                <dd class="col-sm-8"><?= esc((string) $incident['cancel_reason']) ?></dd>

                <dt class="col-sm-4">Cancelado el</dt>
                <dd class="col-sm-8"><?= esc(region_datetime((string) $incident['cancelled_at'], 'd/m/Y H:i')) ?></dd>
            <?php endif ?>

            <dt class="col-sm-4">Fecha de creación</dt>
            <dd class="col-sm-8"><?= esc(region_datetime((string) $incident['created_at'], 'd/m/Y')) ?></dd>

            <dt class="col-sm-4">Hora de recepción</dt>
            <dd class="col-sm-8"><?= $incident['called_at'] ? esc(region_datetime((string) $incident['called_at'], 'H:i')) : '—' ?></dd>

            <dt class="col-sm-4">Fecha y hora real</dt>
            <dd class="col-sm-8"><?= $incident['actual_at'] ? esc(region_datetime((string) $incident['actual_at'], 'd/m/Y H:i')) : '—' ?></dd>

            <dt class="col-sm-4">Tiempo de captura</dt>
            <dd class="col-sm-8"><?= $incident['capture_seconds'] !== null ? $durationLabel : '—' ?></dd>

            <dt class="col-sm-4">Tipo de incidente</dt>
            <dd class="col-sm-8"><?= $type ? esc($type['code'] . ' · ' . $type['name']) : '—' ?></dd>

            <dt class="col-sm-4">Subtipo de incidente</dt>
            <dd class="col-sm-8"><?= $subtype ? esc($subtype['code'] . ' · ' . $subtype['name']) : '—' ?></dd>

            <dt class="col-sm-4">Modo de recepción</dt>
            <dd class="col-sm-8"><?= $mode ? esc($mode['code'] . ' · ' . $mode['name']) : '—' ?></dd>

            <dt class="col-sm-4">Prioridad</dt>
            <dd class="col-sm-8"><?= $incident['priority'] !== null ? (int) $incident['priority'] : '—' ?></dd>

            <dt class="col-sm-4">Relevante</dt>
            <dd class="col-sm-8"><?= $incident['relevant'] ? 'Sí' : 'No' ?></dd>

            <dt class="col-sm-4">Revisado</dt>
            <dd class="col-sm-8"><?= $incident['reviewed'] ? 'Sí' : 'No' ?></dd>

            <dt class="col-sm-4">Sucediendo</dt>
            <dd class="col-sm-8"><?= $incident['happening'] ? 'Sí' : 'No' ?></dd>

            <?php foreach (['location' => 'Ubicación', 'cross_streets' => 'Entre calles', 'municipality' => 'Municipio', 'neighborhood' => 'Colonia', 'locality' => 'Localidad', 'state' => 'Entidad', 'reference' => 'Referencia', 'latitude' => 'Latitud', 'longitude' => 'Longitud'] as $name => $label) : ?>
                <dt class="col-sm-4"><?= esc($label) ?></dt>
                <dd class="col-sm-8"><?= ($incident[$name] ?? null) !== null && $incident[$name] !== '' ? esc((string) $incident[$name]) : '—' ?></dd>
            <?php endforeach ?>
            <?php foreach (['reporter_first_name' => 'Nombre', 'reporter_second_name' => 'Segundo nombre', 'reporter_paternal_surname' => 'Apellido paterno', 'reporter_maternal_surname' => 'Apellido materno', 'reporter_sex' => 'Sexo', 'reporter_age' => 'Edad', 'reporter_phone' => 'Teléfono', 'reporter_contact_phone' => 'Teléfono de contacto', 'reporter_address' => 'Domicilio', 'reporter_city' => 'Ciudad', 'reporter_municipality' => 'Municipio', 'reporter_state' => 'Entidad', 'reporter_postal_code' => 'Código postal', 'reporter_country' => 'País', 'reporter_nationality' => 'Nacionalidad'] as $name => $label) : ?>
                <dt class="col-sm-4"><?= esc($label) ?></dt>
                <dd class="col-sm-8"><?= ($incident[$name] ?? null) !== null && $incident[$name] !== '' ? esc((string) $incident[$name]) : '—' ?></dd>
            <?php endforeach ?>
            <dt class="col-sm-4">Corporación</dt>
            <dd class="col-sm-8"><?= $corporation ? esc($corporation['code'] . ' · ' . $corporation['name']) : '—' ?></dd>

            <dt class="col-sm-4">Avisos</dt>
            <dd class="col-sm-8"><?= $incident['notice_flag'] ? 'Sí' : 'No' ?></dd>

            <dt class="col-sm-4">DL</dt>
            <dd class="col-sm-8"><?= $incident['dl_flag'] ? 'Sí' : 'No' ?></dd>

            <dt class="col-sm-4">Cámaras</dt>
            <dd class="col-sm-8"><?= $incident['cameras_flag'] ? 'Sí' : 'No' ?></dd>

            <dt class="col-sm-4">Desaparecidos</dt>
            <dd class="col-sm-8"><?= (int) $missingCount ?></dd>

            <dt class="col-sm-4">Servicio de emergencia</dt>
            <dd class="col-sm-8"><?= $service ? esc($service['phone'] . ' · ' . $service['name']) : '—' ?></dd>

            <dt class="col-sm-4">Registrado por</dt>
            <dd class="col-sm-8">Usuario <?= (int) $incident['created_by'] ?></dd>
        </dl>
    </div>
</div>
<?= $this->endSection() ?>
