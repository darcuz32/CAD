<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $service ? 'Editar servicio de emergencia' : 'Nuevo servicio de emergencia' ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Servicios de emergencia<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $service ? 'Editar ' . esc($service['name']) : 'Nuevo servicio de emergencia' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <div class="card" style="max-width: 36rem">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="phone">Teléfono</label>
                <input type="text" class="form-control" id="phone" name="phone" required maxlength="20"
                       placeholder="Ej. 911" value="<?= esc(old('phone', $service['phone'] ?? '')) ?>">
                <div class="form-hint">Número de marcado de emergencias, por ejemplo 911.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="name">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" required maxlength="120"
                       value="<?= esc(old('name', $service['name'] ?? '')) ?>">
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('emergency-services') ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $service ? 'Guardar cambios' : 'Crear servicio' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
