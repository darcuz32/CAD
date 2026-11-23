<!doctype html>
<html lang="<?= esc(service('request')->getLocale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?= $this->renderSection('title') ?> · <?= esc(config('Region')->name) ?></title>

    <link rel="icon" href="<?= base_url('favicon.ico') ?>">
    <link href="<?= base_url('assets/tabler/css/tabler.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/tabler/css/tabler-vendors.min.css') ?>" rel="stylesheet">

    <?= $this->renderSection('pageStyles') ?>
</head>

<body class="d-flex flex-column">
    <!-- Applies the saved light/dark theme before paint -->
    <script src="<?= base_url('assets/tabler/js/tabler-theme.min.js') ?>"></script>

    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <a href="<?= base_url('/') ?>" class="navbar-brand navbar-brand-autodark">
                    <span class="h1 mb-0 fw-bold">CAD</span>
                </a>
            </div>

            <?= $this->renderSection('main') ?>
        </div>
    </div>

    <script src="<?= base_url('assets/tabler/js/tabler.min.js') ?>" defer></script>
    <?= $this->renderSection('pageScripts') ?>
</body>
</html>
