<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Matriz de atención<?= $this->endSection() ?>

<?= $this->section('pageActions') ?>
<?php if ($canCreate) : ?>
    <a href="<?= url_to('attention-matrix.new') ?>" class="btn btn-primary">Nueva matriz</a>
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
        <?php if ($groups === []) : ?>
            <p class="text-secondary mb-0">Aún no hay tipos de incidente con corporaciones asignadas.</p>
        <?php else : ?>
            <div class="row g-2 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="filter-type">Tipo de incidente</label>
                    <select class="form-select" id="filter-type">
                        <option value="">Todos los tipos</option>
                        <?php foreach ($groups as $group) : ?>
                            <option value="<?= (int) $group['id'] ?>"><?= esc($group['code'] . ' · ' . $group['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="filter-corporation">Corporación</label>
                    <select class="form-select" id="filter-corporation">
                        <option value="">Todas las corporaciones</option>
                        <?php foreach ($corporationOptions as $corpId => $label) : ?>
                            <option value="<?= (int) $corpId ?>"><?= esc($label) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table id="attention-matrix-table" class="table table-vcenter card-table w-100">
                    <thead>
                        <tr>
                            <th>Tipo de incidente</th>
                            <th>Corporaciones</th>
                            <th class="w-1">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groups as $group) : ?>
                            <tr data-type-id="<?= (int) $group['id'] ?>" data-corporation-ids="<?= esc(implode(',', $group['corporationIds'])) ?>">
                                <td class="fw-medium"><?= esc($group['code'] . ' · ' . $group['name']) ?></td>
                                <td>
                                    <?php foreach ($group['corporations'] as $corporation) : ?>
                                        <span class="badge bg-blue-lt me-1 mb-1"><?= esc($corporation) ?></span>
                                    <?php endforeach ?>
                                </td>
                                <td class="text-nowrap">
                                    <?php if ($canEdit) : ?>
                                        <a href="<?= url_to('attention-matrix.edit', $group['id']) ?>" class="btn btn-sm btn-primary me-1">Editar</a>
                                    <?php endif ?>
                                    <?php if ($canDelete) : ?>
                                        <form action="<?= url_to('attention-matrix.delete', $group['id']) ?>" method="post" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar la matriz de este tipo de incidente?');">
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

<?= $this->section('pageScripts') ?>
<script src="<?= base_url('assets/datatables/js/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap5.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const table = document.querySelector('#attention-matrix-table');
        if (!table) return;

        // Búsqueda, orden y paginación en el navegador: el catálogo es pequeño.
        const dt = new DataTable(table, {
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'No se encontraron registros',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
            order: [[0, 'asc']],
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            columnDefs: [{ targets: 2, orderable: false, searchable: false }],
        });

        // Filtros por tipo y por corporación: comparan los identificadores guardados en cada fila.
        const typeFilter = document.querySelector('#filter-type');
        const corporationFilter = document.querySelector('#filter-corporation');

        DataTable.ext.search.push((settings, data, index) => {
            if (settings.nTable !== table) return true;

            const row = dt.row(index).node();
            if (!row) return true;

            if (typeFilter.value && row.dataset.typeId !== typeFilter.value) return false;

            if (corporationFilter.value) {
                const ids = (row.dataset.corporationIds || '').split(',');
                if (!ids.includes(corporationFilter.value)) return false;
            }

            return true;
        });

        [typeFilter, corporationFilter].forEach((select) => select.addEventListener('change', () => dt.draw()));
    });
</script>
<?= $this->endSection() ?>
