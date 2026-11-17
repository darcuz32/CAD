<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $role ? 'Editar rol' : 'Nuevo rol' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
// Group the permission catalogue by its prefix (home, users, roles, ...)
$groups = [];
foreach ($catalogue as $key => $description) {
    $groups[strstr($key, '.', true) ?: $key][$key] = $description;
}
$selectedNow = old('permissions') ?? $selected;
$allPermissions = (bool) ($role['all_permissions'] ?? false);
$disabled = ! $canEdit ? 'disabled' : '';
?>

<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post">
    <?= csrf_field() ?>

    <div class="row row-cards">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Datos</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="name">Nombre (identificador)</label>
                        <?php if ($role) : ?>
                            <input type="text" class="form-control" id="name" value="<?= esc($role['name']) ?>" disabled>
                            <div class="form-hint">El identificador no se puede cambiar.</div>
                        <?php else : ?>
                            <input type="text" class="form-control" id="name" name="name" value="<?= esc(old('name')) ?>"
                                   maxlength="64" pattern="[a-z][a-z0-9_\-]{1,63}" required>
                            <div class="form-hint">Letras minúsculas, números, "_" o "-". Debe empezar por una letra. No se puede cambiar después.</div>
                        <?php endif ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="title">Título</label>
                        <input type="text" class="form-control" id="title" name="title" maxlength="100" required <?= $disabled ?>
                               value="<?= esc(old('title', $role['title'] ?? '')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Descripción</label>
                        <textarea class="form-control" id="description" name="description" rows="3" maxlength="255" <?= $disabled ?>><?= esc(old('description', $role['description'] ?? '')) ?></textarea>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="<?= url_to('roles') ?>" class="btn btn-link">Volver</a>
                    <?php if ($canEdit) : ?>
                        <button type="submit" class="btn btn-primary"><?= $role ? 'Guardar cambios' : 'Crear rol' ?></button>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Permisos</h3></div>
                <div class="card-body">
                    <?php if ($allPermissions) : ?>
                        <div class="alert alert-info mb-0">
                            Este rol tiene todos los permisos, incluidos los que se añadan en el futuro.
                        </div>
                    <?php else : ?>
                        <?php foreach ($groups as $prefix => $items) : ?>
                            <div class="mb-4">
                                <div class="text-secondary text-uppercase small fw-bold mb-2"><?= esc($prefix) ?></div>
                                <?php foreach ($items as $key => $description) : ?>
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= esc($key) ?>"
                                               <?= in_array($key, $selectedNow, true) ? 'checked' : '' ?> <?= $disabled ?>>
                                        <span class="form-check-label">
                                            <code><?= esc($key) ?></code>
                                            <span class="text-secondary"> — <?= esc($description) ?></span>
                                        </span>
                                    </label>
                                <?php endforeach ?>
                            </div>
                        <?php endforeach ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
