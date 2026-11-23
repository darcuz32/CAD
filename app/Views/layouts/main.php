<?php
/**
 * Main application layout (sidebar + header). Used by every page except auth screens.
 *
 * Sections a view can fill:
 *   title        <title> text (also used as page heading if `pageTitle` is empty)
 *   pagePretitle small text above the page heading
 *   pageTitle    page heading
 *   pageActions  buttons on the right of the page heading
 *   content      page body
 *   pageStyles   extra <link>/<style> in <head>
 *   pageScripts  extra <script> before </body>
 */
$title     = trim($this->renderSection('title', true));
$pageTitle = trim($this->renderSection('pageTitle', true));
$pretitle  = trim($this->renderSection('pagePretitle', true));
$actions   = trim($this->renderSection('pageActions', true));
$fluid     = trim($this->renderSection('fluid', true)) !== '';
?>
<!doctype html>
<!-- navbar-position="combined": Tabler 1.7 hides the sidebar when a top header is also present unless this is set -->
<html lang="<?= esc(service('request')->getLocale()) ?>" data-bs-navbar-position="combined">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?= $title !== '' ? esc($title) . ' · ' : '' ?><?= esc(config('Region')->name) ?></title>

    <link rel="icon" href="<?= base_url('favicon.ico') ?>">
    <link href="<?= base_url('assets/tabler/css/tabler.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/tabler/css/tabler-vendors.min.css') ?>" rel="stylesheet">

    <style>
        /* Sidebar toggle arrow points left when expanded, right when folded */
        .sidebar-toggle .icon { transition: transform .2s; }
        html[data-bs-sidebar^="folded"] .sidebar-toggle .icon { transform: scaleX(-1); }
        /* Tabler only shows the in-sidebar toggle on hover; keep it always visible */
        .navbar-vertical .sidebar-toggle[data-bs-toggle="sidebar-folded"] { opacity: 1; }
        /* Folded (and not hovered): show the expand button in place of the brand text */
        @media (min-width: 992px) {
            html[data-bs-sidebar^="folded"] .navbar-vertical:not(:hover):not(:has(:focus-visible)) .navbar-brand > a { display: none; }
            html[data-bs-sidebar^="folded"] .navbar-vertical:not(:hover):not(:has(:focus-visible)) .sidebar-toggle { display: inline-flex !important; margin-inline: auto; }
        }
    </style>

    <?= $this->renderSection('pageStyles') ?>
</head>

<body>
    <!-- Applies the saved light/dark theme before paint -->
    <script src="<?= base_url('assets/tabler/js/tabler-theme.min.js') ?>"></script>

    <div class="page">
        <?php if (\App\Libraries\SidebarMenu::showSidebar()) : ?>
            <?= $this->include('layouts/partials/sidebar') ?>
        <?php endif ?>

        <?= $this->include('layouts/partials/header') ?>

        <div class="page-wrapper">
            <?php if ($pageTitle !== '' || $title !== '' || $actions !== '') : ?>
                <div class="page-header d-print-none">
                    <div class="<?= $fluid ? 'container-fluid' : 'container-xl' ?>">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                <?php if ($pretitle !== '') : ?>
                                    <div class="page-pretitle"><?= $pretitle ?></div>
                                <?php endif ?>
                                <?php if ($pageTitle !== '' || $title !== '') : ?><h2 class="page-title"><?= $pageTitle !== '' ? $pageTitle : $title ?></h2><?php endif ?>
                            </div>
                            <?php if ($actions !== '') : ?>
                                <div class="col-auto ms-auto d-print-none">
                                    <div class="btn-list"><?= $actions ?></div>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            <?php endif ?>

            <div class="page-body">
                <div class="<?= $fluid ? 'container-fluid' : 'container-xl' ?>">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>

            <?= $this->include('layouts/partials/footer') ?>
        </div>
    </div>

    <script src="<?= base_url('assets/tabler/js/tabler.min.js') ?>" defer></script>
    <?= $this->renderSection('pageScripts') ?>
</body>
</html>
