<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Servicios de emergencia<?= $this->endSection() ?>

<?= $this->section('pageActions') ?>
<?php if ($canCreate) : ?>
    <a href="<?= url_to('emergency-services.new') ?>" class="btn btn-primary">Nuevo servicio</a>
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
        <table id="emergency-services-table" class="table table-vcenter table-striped w-100">
            <thead>
                <tr>
                    <th>Teléfono</th>
                    <th>Nombre</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script src="<?= base_url('assets/datatables/js/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap5.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const text = DataTable.render.text(); // HTML-escapes values
        const baseUrl = '<?= site_url('servicios-emergencia') ?>';
        const canEdit = <?= $canEdit ? 'true' : 'false' ?>;
        const canDelete = <?= $canDelete ? 'true' : 'false' ?>;

        const table = new DataTable('#emergency-services-table', {
            serverSide: true,
            processing: true,
            ajax: '<?= url_to('emergency-services.data') ?>',
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Mostrando 0 a 0 de 0 registros',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'No se encontraron registros',
                emptyTable: 'No hay datos disponibles',
                loadingRecords: 'Cargando...',
                processing: 'Procesando...',
                paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
            },
            order: [[0, 'asc']],
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            columnDefs: [{ targets: '_all', className: 'dt-left' }],
            columns: [
                { data: 'phone', render: text },
                { data: 'name', render: text },
                { data: 'created_at' },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    className: 'dt-right text-nowrap',
                    render: (id, type) => {
                        if (type !== 'display') return id;

                        let html = '';
                        if (canEdit) {
                            html += `<a href="${baseUrl}/${id}/edit" class="btn btn-sm btn-primary me-1">Editar</a>`;
                        }
                        if (canDelete) {
                            html += '<button type="button" class="btn btn-sm btn-danger js-delete">Eliminar</button>';
                        }
                        return html;
                    },
                },
            ],
        });

        // Delete: confirm, then POST with a CSRF token.
        document.querySelector('#emergency-services-table').addEventListener('click', (event) => {
            const button = event.target.closest('.js-delete');
            if (!button) return;

            const row = table.row(button.closest('tr')).data();
            if (!confirm(`¿Eliminar el servicio ${row.phone} (${row.name})?`)) return;

            const form = document.createElement('form');
            form.method = 'post';
            form.action = `${baseUrl}/${row.id}/delete`;

            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '<?= csrf_token() ?>';
            token.value = '<?= csrf_hash() ?>';
            form.appendChild(token);

            document.body.appendChild(form);
            form.submit();
        });
    });
</script>
<?= $this->endSection() ?>
