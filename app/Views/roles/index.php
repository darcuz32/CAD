<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Roles<?= $this->endSection() ?>

<?= $this->section('pageActions') ?>
<a href="<?= url_to('roles.new') ?>" class="btn btn-primary">Nuevo rol</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('message')) : ?>
    <div class="alert alert-success" role="alert"><?= esc(session('message')) ?></div>
<?php endif ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Rol</th>
                    <th>Descripción</th>
                    <th class="text-center">Permisos</th>
                    <th class="text-center">Usuarios</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role) : ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= esc($role['title']) ?></div>
                            <div class="text-secondary small">
                                <code><?= esc($role['name']) ?></code>
                                <?php if ($role['is_system']) : ?>
                                    <span class="badge bg-blue-lt ms-1">sistema</span>
                                <?php endif ?>
                            </div>
                        </td>
                        <td class="text-secondary"><?= esc($role['description'] ?? '') ?></td>
                        <td class="text-center"><?= count($role['permissions']) ?></td>
                        <td class="text-center"><?= $role['members'] ?></td>
                        <td>
                            <div class="btn-list flex-nowrap">
                                <a href="<?= url_to('roles.edit', $role['id']) ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <?php if (! $role['is_system']) : ?>
                                    <form action="<?= url_to('roles.delete', $role['id']) ?>" method="post"
                                          onsubmit="return confirm('¿Eliminar el rol <?= esc($role['title'], 'js') ?>? Los usuarios con este rol lo perderán.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                <?php endif ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
