<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Acceso denegado<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="empty">
    <div class="empty-header">403</div>
    <p class="empty-title">No tienes acceso a esta página</p>
    <p class="empty-subtitle text-secondary">
        <?= esc(session('error') ?? 'Pide a un administrador que te dé acceso si lo necesitas.') ?>
    </p>
</div>
<?= $this->endSection() ?>
