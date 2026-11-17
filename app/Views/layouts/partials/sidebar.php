<?php
/**
 * Sidebar navigation.
 *
 * Add entries to $menu. `active` is a url_is() pattern (defaults to the item's url).
 * Items with `children` render as a dropdown.
 */
helper('url');

$menu = [
    [
        'label'      => 'Inicio',
        'url'        => '/',
        'permission' => 'home.view',
        'icon'       => '<path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/>',
    ],
    [
        'label'      => 'Usuarios',
        'url'        => 'users',
        'active'     => 'users*',
        'permission' => 'users.view',
        'icon'   => '<path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>',
    ],
    [
        'label'      => 'Roles',
        'url'        => 'roles',
        'active'     => 'roles*',
        'permission' => 'roles.view',
        'icon'       => '<path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9l8 -4.5"/><path d="M12 12l8 -4.5"/><path d="M12 12v9"/><path d="M12 12l-8 -4.5"/>',
    ],
    [
        'label'      => 'Tipos de incidentes',
        'url'        => 'incident-types',
        'active'     => 'incident-types*',
        'permission' => 'incident_types.view',
        'icon'       => '<path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/><path d="M12 16h.01"/>',
    ],
    [
        'label'      => 'Subtipos de incidentes',
        'url'        => 'incident-subtypes',
        'active'     => 'incident-subtypes*',
        'permission' => 'incident_subtypes.view',
        'icon'       => '<path d="M4 6h16"/><path d="M4 12h10"/><path d="M4 18h6"/><path d="M18 15l3 3l-3 3"/>',
    ],
    [
        'label'      => 'Corporaciones',
        'url'        => 'corporations',
        'active'     => 'corporations*',
        'permission' => 'corporations.view',
        'icon'       => '<path d="M3 21h18"/><path d="M5 21v-14l8 -4v18"/><path d="M19 21v-10l-6 -4"/><path d="M9 9l0 .01"/><path d="M9 12l0 .01"/><path d="M9 15l0 .01"/><path d="M9 18l0 .01"/>',
    ],
];

$isActive = static function (array $item): bool {
    $pattern = $item['active'] ?? ltrim($item['url'] ?? '', '/');

    return url_is($pattern === '' ? '/' : $pattern);
};

$icon = static fn (string $paths): string => '<span class="nav-link-icon d-md-none d-lg-inline-block">'
    . '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    . $paths . '</svg></span>';
?>
<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                aria-controls="sidebar-menu" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="navbar-brand navbar-brand-autodark">
            <a href="<?= base_url('/') ?>" class="text-decoration-none">
                <span class="h2 mb-0 fw-bold">CAD</span>
            </a>

            <!-- Collapse toggle (desktop only; handled by tabler.js, state saved in localStorage).
                 When folded, hovering the sidebar expands it and reveals this button to unfold. -->
            <button type="button" class="btn btn-ghost-secondary btn-icon btn-sm d-none d-lg-inline-flex sidebar-toggle"
                    data-bs-toggle="sidebar-folded" aria-pressed="false" aria-label="Alternar barra lateral" title="Alternar barra lateral">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"/><path d="M9 4v16"/><path d="M15 10l-2 2l2 2"/></svg>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                <?php foreach ($menu as $i => $item) : ?>
                    <?php if (isset($item['permission']) && ! auth()->user()->can($item['permission'])) : ?>
                        <?php continue ?>
                    <?php endif ?>
                    <?php if (! empty($item['children'])) : ?>
                        <?php $open = array_filter($item['children'], $isActive) !== []; ?>
                        <li class="nav-item dropdown<?= $open ? ' active' : '' ?>">
                            <a class="nav-link dropdown-toggle<?= $open ? ' show' : '' ?>" href="#navbar-<?= $i ?>"
                               data-bs-toggle="dropdown" data-bs-auto-close="false" role="button"
                               aria-expanded="<?= $open ? 'true' : 'false' ?>">
                                <?= $icon($item['icon'] ?? '') ?>
                                <span class="nav-link-title"><?= esc($item['label']) ?></span>
                            </a>
                            <div class="dropdown-menu<?= $open ? ' show' : '' ?>">
                                <?php foreach ($item['children'] as $child) : ?>
                                    <a class="dropdown-item<?= $isActive($child) ? ' active' : '' ?>" href="<?= site_url($child['url']) ?>">
                                        <?= esc($child['label']) ?>
                                    </a>
                                <?php endforeach ?>
                            </div>
                        </li>
                    <?php else : ?>
                        <li class="nav-item<?= $isActive($item) ? ' active' : '' ?>">
                            <a class="nav-link" href="<?= site_url($item['url']) ?>">
                                <?= $icon($item['icon'] ?? '') ?>
                                <span class="nav-link-title"><?= esc($item['label']) ?></span>
                            </a>
                        </li>
                    <?php endif ?>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</aside>
