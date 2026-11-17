<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Usuarios<?= $this->endSection() ?>

<?= $this->section('pageActions') ?>
<?php if ($canCreate) : ?>
    <a href="<?= url_to('users.new') ?>" class="btn btn-primary">Nuevo usuario</a>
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
        <table id="users-table" class="table table-vcenter table-striped w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Roles</th>
                    <th>Estado</th>
                    <th>Último acceso</th>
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
        const usersUrl = '<?= site_url('users') ?>';
        const currentUserId = <?= (int) $currentUserId ?>;
        const canEdit = <?= $canEdit ? 'true' : 'false' ?>;
        const canAssign = <?= $canAssign ? 'true' : 'false' ?>;
        const canDelete = <?= $canDelete ? 'true' : 'false' ?>;

        const table = new DataTable('#users-table', {
            serverSide: true,
            processing: true,
            ajax: '<?= url_to('users.data') ?>',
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
            columnDefs: [{ targets: '_all', className: 'dt-left' }], // DataTables right-aligns numbers/dates by default
            columns: [
                { data: 'id', width: '60px' },
                { data: 'username', render: text },
                { data: 'groups', render: text, defaultContent: '<span class="text-secondary">—</span>' },
                {
                    data: 'active',
                    render: (active, type) => type !== 'display'
                        ? active
                        : (active
                            ? '<span class="badge bg-success-lt">Activo</span>'
                            : '<span class="badge bg-secondary-lt">Inactivo</span>'),
                },
                { data: 'last_login', defaultContent: '<span class="text-secondary">Nunca</span>' },
                { data: 'created_at' },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    className: 'dt-right text-nowrap',
                    render: (id, type, row) => {
                        if (type !== 'display') return id;

                        let html = '';
                        if (canEdit) {
                            html += `<a href="${usersUrl}/${id}/edit" class="btn btn-sm btn-outline-primary me-1">Editar</a>`;
                        }
                        if (canAssign) {
                            html += `<a href="${usersUrl}/${id}/access" class="btn btn-sm btn-outline-secondary me-1">Accesos</a>`;
                        }
                        // The superadmin user and your own account cannot be deleted (the server checks it too).
                        if (canDelete && !row.is_superadmin && id !== currentUserId) {
                            html += '<button type="button" class="btn btn-sm btn-outline-danger js-delete">Eliminar</button>';
                        }
                        return html;
                    },
                },
            ],
        });

        // Delete: confirm, then POST with a CSRF token (the action is logical, the user is kept in the database).
        document.querySelector('#users-table').addEventListener('click', (event) => {
            const button = event.target.closest('.js-delete');
            if (!button) return;

            const row = table.row(button.closest('tr')).data();
            if (!confirm(`¿Eliminar al usuario ${row.username}? No podrá iniciar sesión y dejará de aparecer en la lista.`)) return;

            const form = document.createElement('form');
            form.method = 'post';
            form.action = `${usersUrl}/${row.id}/delete`;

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
