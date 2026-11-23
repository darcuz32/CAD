<?= $this->extend('layouts/main') ?>

<?php
$editing = $typeId !== null;
$currentType = $editing ? $types[0] : null;
?>

<?= $this->section('title') ?><?= $editing ? 'Editar matriz de atención' : 'Nueva matriz de atención' ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Matriz de atención<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $editing ? 'Editar ' . esc($currentType['code']) : 'Nueva matriz de atención' ?><?= $this->endSection() ?>

<?= $this->section('pageStyles') ?>
<link href="<?= base_url('assets/tom-select/tom-select.bootstrap5.min.css') ?>" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="incident_type_id">Tipo de incidente</label>
                <?php if ($editing) : ?>
                    <input type="hidden" name="incident_type_id" value="<?= (int) $typeId ?>">
                    <input type="text" class="form-control" value="<?= esc($currentType['code'] . ' · ' . $currentType['name']) ?>" disabled>
                <?php else : ?>
                    <select class="form-select" id="incident_type_id" name="incident_type_id" required>
                        <option value="">Selecciona un tipo…</option>
                        <?php foreach ($types as $type) : ?>
                            <option value="<?= (int) $type['id'] ?>"
                                <?= (string) old('incident_type_id') === (string) $type['id'] ? 'selected' : '' ?>>
                                <?= esc($type['code']) ?> · <?= esc($type['name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                    <div class="form-hint">Cada tipo tiene una sola matriz. Si ya existe, edítala desde la lista.</div>
                <?php endif ?>
            </div>

            <div class="mb-3">
                <label class="form-label" for="corporations">Corporaciones que lo atienden</label>
                <select id="corporations" name="corporations[]" multiple required>
                    <?php foreach ($selected as $corporation) : ?>
                        <option value="<?= (int) $corporation['id'] ?>" selected><?= esc($corporation['code'] . ' · ' . $corporation['name']) ?></option>
                    <?php endforeach ?>
                </select>
                <div class="form-hint">Escribe un código o nombre para buscar. Puedes elegir varias.</div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('attention-matrix') ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Guardar cambios' : 'Crear matriz' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script src="<?= base_url('assets/tom-select/tom-select.complete.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Búsqueda en servidor de corporaciones; las ya elegidas se muestran al cargar.
        const select = new TomSelect('#corporations', {
            plugins: ['remove_button'],
            valueField: 'value',
            labelField: 'text',
            searchField: ['text'],
            preload: 'focus',
            placeholder: 'Escribe un código o nombre…',
            load(query, callback) {
                const url = '<?= url_to('attention-matrix.options.corporations') ?>?q=' + encodeURIComponent(query);
                fetch(url, { headers: { Accept: 'application/json' } })
                    .then((response) => response.json())
                    .then(callback)
                    .catch(() => callback());
            },
        });
    });
</script>
<?= $this->endSection() ?>
