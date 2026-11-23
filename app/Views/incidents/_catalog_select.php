<?php
/**
 * Lista desplegable de un catálogo (valor = id, texto = nombre).
 *
 * @var string $name  campo (name e id del select)
 * @var string $label etiqueta visible
 * @var string $table tabla del catálogo
 * @var string $cols  clases de columna de Bootstrap
 */
?>
<div class="<?= esc($cols) ?>">
    <label class="form-label" for="inj-<?= esc($name) ?>"><?= esc($label) ?></label>
    <select id="inj-<?= esc($name) ?>" name="<?= esc($name) ?>">
        <option value="">—</option>
        <?php foreach (db_connect()->table($table)->orderBy('name', 'ASC')->get()->getResultArray() as $option) : ?>
            <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
        <?php endforeach ?>
    </select>
</div>
