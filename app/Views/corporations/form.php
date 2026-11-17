<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $corporation ? 'Editar corporación' : 'Nueva corporación' ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Corporaciones<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $corporation ? 'Editar ' . esc($corporation['code']) : 'Nueva corporación' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <div class="card" style="max-width: 36rem">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="code">Código</label>
                <input type="text" class="form-control" id="code" name="code" required maxlength="20"
                       value="<?= esc(old('code', $corporation['code'] ?? '')) ?>">
                <div class="form-hint">Máximo 20 caracteres. Debe ser único.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="name">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" required maxlength="100"
                       value="<?= esc(old('name', $corporation['name'] ?? '')) ?>">
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('corporations') ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $corporation ? 'Guardar cambios' : 'Crear corporación' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
