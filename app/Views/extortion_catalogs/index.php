<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Catálogos<?= $this->endSection() ?>

<?= $this->section('pageActions') ?>
<?php if ($canCreate) : ?>
    <a href="<?= url_to('extortion-catalogs.new', $key) ?>" class="btn btn-primary">Nuevo registro</a>
<?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('message')) : ?>
    <div class="alert alert-success" role="alert"><?= esc(session('message')) ?></div>
<?php endif ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<div class="card">
    <div class="card-body">
        <?php if ($rows === []) : ?>
            <p class="text-secondary mb-0">Sin registros todavía.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table id="catalog-table" class="table table-vcenter card-table w-100">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th class="w-1">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row) : ?>
                            <tr>
                                <td><?= esc($row['name']) ?></td>
                                <td class="text-nowrap">
                                    <?php if ($canEdit) : ?>
                                        <a href="<?= url_to('extortion-catalogs.edit', $key, $row['id']) ?>" class="btn btn-sm btn-primary me-1">Editar</a>
                                    <?php endif ?>
                                    <?php if ($canDelete) : ?>
                                        <form action="<?= url_to('extortion-catalogs.delete', $key, $row['id']) ?>" method="post" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este registro?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
