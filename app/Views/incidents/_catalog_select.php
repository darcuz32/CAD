<?php
/**
 * Lista desplegable de un catálogo (valor = id, texto = nombre).
 *
 * @var string $name  campo (name e id del select)
 * @var string $label etiqueta visible
 * @var array<int, array<string, mixed>> $options opciones (id y name)
 * @var string $cols  clases de columna de Bootstrap
 */
?>
<div class="<?= esc($cols) ?>">
    <label class="form-label" for="inj-<?= esc($name) ?>"><?= esc($label) ?></label>
    <select id="inj-<?= esc($name) ?>" name="<?= esc($name) ?>">
        <option value="">—</option>
        <?php foreach ($options as $option) : ?>
            <option value="<?= (int) $option['id'] ?>"><?= esc($option['name']) ?></option>
        <?php endforeach ?>
    </select>
</div>
