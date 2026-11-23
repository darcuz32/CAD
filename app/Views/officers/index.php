<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Oficiales<?= $this->endSection() ?>

<?= $this->section('pageActions') ?>
<?php if ($canCreate) : ?>
    <a href="<?= url_to('officers.new') ?>" class="btn btn-primary">Nuevo oficial</a>
<?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('pageStyles') ?>
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap5.min.css') ?>" rel="stylesheet">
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
        <table id="officers-table" class="table table-vcenter table-striped w-100">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Cargo</th>
                    <th>Corporación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row) : ?>
                    <tr>
                        <td><?= esc(trim($row['first_name'] . ' ' . $row['paternal_surname'] . ' ' . $row['maternal_surname'])) ?></td>
                        <td><?= esc($row['charge']) ?></td>
                        <td><?= esc($row['corporation_code'] . ' · ' . $row['corporation_name']) ?></td>
                        <td class="text-nowrap">
                            <?php if ($canEdit) : ?>
                                <a href="<?= url_to('officers.edit', $row['id']) ?>" class="btn btn-sm btn-primary me-1">Editar</a>
                            <?php endif ?>
                            <?php if ($canDelete) : ?>
                                <form action="<?= url_to('officers.delete', $row['id']) ?>" method="post" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este oficial?');">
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
</div>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script src="<?= base_url('assets/datatables/js/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap5.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new DataTable('#officers-table', {
            pageLength: 25,
            order: [[0, 'asc']],
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'No se encontraron registros',
                emptyTable: 'No hay datos disponibles',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
            columnDefs: [{ targets: 3, orderable: false, searchable: false }],
        });
    });
</script>
<?= $this->endSection() ?>
