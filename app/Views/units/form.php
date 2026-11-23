<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $unit ? 'Editar unidad' : 'Nueva unidad' ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Unidades<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $unit ? 'Editar ' . esc($unit['code']) : 'Nueva unidad' ?><?= $this->endSection() ?>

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
                <?php if ($unit) : ?>
                    <input type="text" class="form-control" value="<?= esc($unit['code']) ?>" disabled>
                    <div class="form-hint">El código se asigna al crear la unidad y no cambia.</div>
                <?php else : ?>
                    <select id="corporation_id" name="corporation_id" required>
                        <option value="">Selecciona una corporación…</option>
                        <?php foreach ($corporations as $corporation) : ?>
                            <option value="<?= (int) $corporation['id'] ?>"
                                <?= (string) old('corporation_id') === (string) $corporation['id'] ? 'selected' : '' ?>>
                                <?= esc($corporation['code']) ?> · <?= esc($corporation['name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                    <div class="form-hint">El código será el de la corporación, seguido de un consecutivo (por ejemplo, BOM-001).</div>
                <?php endif ?>
            </div>

            <div class="mb-3">
                <label class="form-label" for="name">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" required maxlength="120"
                       value="<?= esc(old('name', $unit['name'] ?? '')) ?>">
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('units') ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $unit ? 'Guardar cambios' : 'Crear unidad' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<?php if (! $unit) : ?>
<script src="<?= base_url('assets/tom-select/tom-select.complete.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new TomSelect('#corporation_id', { maxItems: 1 });
    });
</script>
<?php endif ?>
<?= $this->endSection() ?>
