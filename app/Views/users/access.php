<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Accesos · <?= esc($user->username) ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Acceso de usuario<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= esc($user->username) ?><?= $this->endSection() ?>

<?= $this->section('pageActions') ?>
<a href="<?= url_to('users') ?>" class="btn btn-outline-secondary">Volver a usuarios</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$selectedRoles = old('roles') ?? $assignedRoles;
$selectedPerms = old('permissions') ?? $directPermissions;

// Permissions granted through roles, for display (they are not stored on the user)
$viaRole = [];
foreach ($roles as $role) {
    if (! in_array($role['name'], $selectedRoles, true)) {
        continue;
    }
    foreach ($role['permissions'] as $perm) {
        $viaRole[$perm][] = $role['title'];
    }
}

$groups = [];
foreach ($catalogue as $key => $description) {
    $groups[strstr($key, '.', true) ?: $key][$key] = $description;
}
?>

<?php if (session('message')) : ?>
    <div class="alert alert-success" role="alert"><?= esc(session('message')) ?></div>
<?php endif ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= url_to('users.access.save', $user->id) ?>" method="post">
    <?= csrf_field() ?>

    <div class="row row-cards">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Roles</h3></div>
                <div class="card-body">
                    <?php foreach ($roles as $role) : ?>
                        <label class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="<?= esc($role['name']) ?>"
                                   <?= in_array($role['name'], $selectedRoles, true) ? 'checked' : '' ?>>
                            <span class="form-check-label">
                                <span class="fw-bold"><?= esc($role['title']) ?></span>
                                <span class="text-secondary small"> <code><?= esc($role['name']) ?></code></span>
                                <?php if ($role['description']) : ?>
                                    <div class="text-secondary small"><?= esc($role['description']) ?></div>
                                <?php endif ?>
                            </span>
                        </label>
                    <?php endforeach ?>
                    <div class="form-hint mt-2">Los roles se gestionan en la <a href="<?= url_to('roles') ?>">página de Roles</a>.</div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header"><h3 class="card-title">Permisos efectivos</h3></div>
                <div class="card-body">
                    <?php $effective = array_values(array_unique(array_merge($selectedPerms, array_keys($viaRole)))); ?>
                    <?php if ($effective === []) : ?>
                        <span class="text-secondary">Sin permisos.</span>
                    <?php else : ?>
                        <?php sort($effective); foreach ($effective as $perm) : ?>
                            <span class="badge bg-azure-lt me-1 mb-1"><?= esc($perm) ?></span>
                        <?php endforeach ?>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Permisos adicionales para este usuario</h3>
                </div>
                <div class="card-body">
                    <p class="text-secondary small">
                        Concedidos solo a este usuario, además de sus roles. Los permisos que ya da un rol se muestran
                        con el nombre del rol y no se pueden quitar aquí.
                    </p>
                    <?php foreach ($groups as $prefix => $items) : ?>
                        <div class="mb-4">
                            <div class="text-secondary text-uppercase small fw-bold mb-2"><?= esc($prefix) ?></div>
                            <?php foreach ($items as $key => $description) : ?>
                                <?php $fromRoles = $viaRole[$key] ?? []; ?>
                                <label class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= esc($key) ?>"
                                           <?= in_array($key, $selectedPerms, true) ? 'checked' : '' ?>>
                                    <span class="form-check-label">
                                        <code><?= esc($key) ?></code>
                                        <span class="text-secondary"> — <?= esc($description) ?></span>
                                        <?php if ($fromRoles !== []) : ?>
                                            <span class="badge bg-green-lt ms-1">vía <?= esc(implode(', ', $fromRoles)) ?></span>
                                        <?php endif ?>
                                    </span>
                                </label>
                            <?php endforeach ?>
                        </div>
                    <?php endforeach ?>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Guardar accesos</button>
                </div>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
