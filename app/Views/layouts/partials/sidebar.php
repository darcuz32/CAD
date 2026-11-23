<?php
/**
 * Sidebar navigation.
 *
 * The entries come from App\Libraries\SidebarMenu (permissions and emergency service decide them).
 * `active` is a url_is() pattern (defaults to the item's url). Items with `service_id` are active
 * when the page shows that emergency service. Items with `children` render as a dropdown.
 */
helper('url');

$menu = \App\Libraries\SidebarMenu::items();

$isActive = static function (array $item): bool {
    if (isset($item['service_id'])) {
        return (string) service('request')->getGet('service') === (string) $item['service_id'];
    }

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
                            <a class="nav-link" href="<?= $item['href'] ?? site_url($item['url']) ?>">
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
