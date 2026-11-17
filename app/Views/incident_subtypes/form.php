<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $subtype ? 'Editar subtipo de incidente' : 'Nuevo subtipo de incidente' ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Subtipos de incidentes<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $subtype ? 'Editar ' . esc($subtype['code']) : 'Nuevo subtipo de incidente' ?><?= $this->endSection() ?>

<?= $this->section('pageStyles') ?>
<link href="<?= base_url('assets/tom-select/tom-select.bootstrap5.min.css') ?>" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <div class="card" style="max-width: 36rem">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="incident_type_id">Tipo de incidente</label>
                <select class="form-select" id="incident_type_id" name="incident_type_id" required>
                    <option value="">Selecciona un tipo…</option>
                    <?php foreach ($types as $type) : ?>
                        <option value="<?= (int) $type['id'] ?>"
                            <?= (string) old('incident_type_id', $subtype['incident_type_id'] ?? '') === (string) $type['id'] ? 'selected' : '' ?>>
                            <?= esc($type['code']) ?> · <?= esc($type['name']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="code">Código</label>
                <input type="text" class="form-control" id="code" name="code" required
                       maxlength="20" pattern="[0-9]+(\.[0-9]+){3}"
                       value="<?= esc(old('code', $subtype['code'] ?? '')) ?>">
                <div class="form-hint">Máximo 20 caracteres. Debe ser único.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="name">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" required maxlength="100"
                       value="<?= esc(old('name', $subtype['name'] ?? '')) ?>">
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('incident-subtypes') ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $subtype ? 'Guardar cambios' : 'Crear subtipo' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script src="<?= base_url('assets/tom-select/tom-select.complete.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Server search: the list of tipos de incidentes is loaded as the user types.
        new TomSelect('#incident_type_id', {
            maxItems: 1,
            valueField: 'value',
            labelField: 'text',
            searchField: ['text'],
            preload: 'focus',
            placeholder: 'Escribe un código o nombre…',
            load(query, callback) {
                const url = '<?= url_to('incident-types.options') ?>?q=' + encodeURIComponent(query);
                fetch(url, { headers: { Accept: 'application/json' } })
                    .then((response) => response.json())
                    .then(callback)
                    .catch(() => callback());
            },
        });
    });
</script>
<?= $this->endSection() ?>
