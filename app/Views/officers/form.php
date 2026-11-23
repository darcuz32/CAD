<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $officer ? 'Editar oficial' : 'Nuevo oficial' ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Oficiales<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $officer ? 'Editar ' . esc($officer['first_name']) : 'Nuevo oficial' ?><?= $this->endSection() ?>

<?= $this->section('pageStyles') ?>
<link href="<?= base_url('assets/tom-select/tom-select.bootstrap5.min.css') ?>" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <div class="card" style="max-width: 36rem">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="corporation_id">Corporación</label>
                <?php if ($officer) : ?>
                    <input type="text" class="form-control" disabled
                           value="<?php foreach ($corporations as $c) { if ((int) $c['id'] === (int) $officer['corporation_id']) { echo esc($c['code'] . ' · ' . $c['name']); } } ?>">
                    <div class="form-hint">La corporación no cambia una vez asignada.</div>
                <?php else : ?>
                    <select id="corporation_id" name="corporation_id" required>
                        <option value="">Selecciona una corporación…</option>
                        <?php foreach ($corporations as $corporation) : ?>
                            <option value="<?= (int) $corporation['id'] ?>"><?= esc($corporation['code']) ?> · <?= esc($corporation['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                <?php endif ?>
            </div>

            <div class="mb-3">
                <label class="form-label" for="first_name">Nombre</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required maxlength="120"
                       value="<?= esc(old('first_name', $officer['first_name'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="paternal_surname">Apellido paterno</label>
                <input type="text" class="form-control" id="paternal_surname" name="paternal_surname" maxlength="120"
                       value="<?= esc(old('paternal_surname', $officer['paternal_surname'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="maternal_surname">Apellido materno</label>
                <input type="text" class="form-control" id="maternal_surname" name="maternal_surname" maxlength="120"
                       value="<?= esc(old('maternal_surname', $officer['maternal_surname'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="charge">Cargo</label>
                <input type="text" class="form-control" id="charge" name="charge" required maxlength="120"
                       value="<?= esc(old('charge', $officer['charge'] ?? '')) ?>">
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('officers') ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $officer ? 'Guardar cambios' : 'Crear oficial' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<?php if (! $officer) : ?>
<script src="<?= base_url('assets/tom-select/tom-select.complete.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new TomSelect('#corporation_id', { maxItems: 1 });
    });
</script>
<?php endif ?>
<?= $this->endSection() ?>
