<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $row ? 'Editar registro' : 'Nuevo registro' ?> · <?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?><?= esc($title) ?><?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $row ? 'Editar ' . esc($row['name']) : 'Nuevo registro' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <div class="card" style="max-width: 36rem">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="name">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" required maxlength="120"
                       value="<?= esc(old('name', $row['name'] ?? '')) ?>">
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('extortion-catalogs', $key) ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $row ? 'Guardar cambios' : 'Crear registro' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
