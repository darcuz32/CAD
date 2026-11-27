<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $user ? 'Editar usuario' : 'Nuevo usuario' ?><?= $this->endSection() ?>

<?= $this->section('pagePretitle') ?>Usuarios<?= $this->endSection() ?>
<?= $this->section('pageTitle') ?><?= $user ? 'Editar ' . esc($user->username) : 'Nuevo usuario' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
// On a validation error, keep what the user typed; otherwise show the stored values.
$hasOld = session()->getFlashdata('_ci_old_input') !== null;
$activeChecked = $hasOld ? old('active') !== null : (bool) ($user?->isActivated() ?? true);
?>

<?php if (session('error')) : ?>
    <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
<?php endif ?>

<form action="<?= $action ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <div class="card" style="max-width: 36rem">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="username">Usuario</label>
                <input type="text" class="form-control" id="username" name="username" required
                       minlength="3" maxlength="30" pattern="[a-zA-Z0-9.]+"
                       value="<?= esc(old('username', $user->username ?? '')) ?>">
                <div class="form-hint">Entre 3 y 30 caracteres: letras, números y puntos.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password"
                       minlength="8" autocomplete="new-password" <?= $user ? '' : 'required' ?>
                       placeholder="<?= $user ? 'Déjalo vacío para no cambiarla' : '' ?>">
                <div class="form-hint">Mínimo 8 caracteres.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="emergency_service_id">Servicio de emergencia</label>
                <select class="form-select" id="emergency_service_id" name="emergency_service_id">
                    <option value="">Sin servicio</option>
                    <?php foreach ($services as $service) : ?>
                        <option value="<?= (int) $service['id'] ?>"
                            <?= (string) old('emergency_service_id', (string) ($serviceId ?? '')) === (string) $service['id'] ? 'selected' : '' ?>>
                            <?= esc($service['phone']) ?> · <?= esc($service['name']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <div class="form-hint">Obligatorio para el rol Operador. Los incidentes que cree el usuario serán de este servicio.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="corporation_id">Corporación</label>
                <select class="form-select" id="corporation_id" name="corporation_id">
                    <option value="">Sin corporación</option>
                    <?php foreach ($corporations as $corporation) : ?>
                        <option value="<?= (int) $corporation['id'] ?>"
                            <?= (string) old('corporation_id', (string) ($corporationId ?? '')) === (string) $corporation['id'] ? 'selected' : '' ?>>
                            <?= esc($corporation['code']) ?> · <?= esc($corporation['name']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <div class="form-hint">Obligatoria para el rol Despachador: el despachador ve solo los despachos de su corporación.</div>
            </div>

            <?php if ($user) : ?>
                <label class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="active" value="1" <?= $activeChecked ? 'checked' : '' ?>>
                    <span class="form-check-label">Usuario activo (puede iniciar sesión)</span>
                </label>
            <?php endif ?>
        </div>
        <div class="card-footer text-end">
            <a href="<?= url_to('users') ?>" class="btn btn-link">Volver</a>
            <button type="submit" class="btn btn-primary"><?= $user ? 'Guardar cambios' : 'Crear usuario' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
