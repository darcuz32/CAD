<?php
/**
 * Top header: theme switcher + user menu.
 */
$user     = auth()->user();
$name     = $user?->username ?: ($user?->email ?? 'Usuario');
$email    = $user?->email ?? '';
$initials = strtoupper(mb_substr(preg_replace('/[^\p{L}\p{N}]/u', '', (string) strtok($name, '@')) ?: 'U', 0, 2));
?>
<header class="navbar navbar-expand-md d-print-none">
    <div class="container-xl">
        <div class="navbar-nav flex-row order-md-last ms-auto">
            <!-- Región de esta instalación -->
            <div class="nav-item d-flex align-items-center me-3">
                <span class="badge bg-azure-lt"><?= esc(config('Region')->name) ?></span>
            </div>

            <!-- Theme switcher: changes the theme in place and keeps the URL (and its ?service=) unchanged.
                 The choice is saved under the key that tabler-theme.js reads on the next page load. -->
            <div class="nav-item d-flex me-3">
                <a href="#" data-theme-value="dark" class="nav-link px-0 hide-theme-dark" title="Modo oscuro" aria-label="Activar modo oscuro">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"/></svg>
                </a>
                <a href="#" data-theme-value="light" class="nav-link px-0 hide-theme-light" title="Modo claro" aria-label="Activar modo claro">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"/></svg>
                </a>
            </div>
            <script>
                // Cambio de tema sin recargar ni tocar la URL. Tabler lee la preferencia guardada en localStorage (tabler-theme).
                document.querySelectorAll('[data-theme-value]').forEach((link) => link.addEventListener('click', (event) => {
                    event.preventDefault();
                    const value = link.dataset.themeValue;
                    try {
                        localStorage.setItem('tabler-theme', value);
                    } catch (error) {
                        // Sin almacenamiento: el cambio dura solo hasta recargar.
                    }
                    document.documentElement.setAttribute('data-bs-theme', value);
                }));
            </script>

            <!-- User menu -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Abrir menú de usuario">
                    <span class="avatar avatar-sm"><?= esc($initials) ?></span>
                    <div class="d-none d-xl-block ps-2">
                        <div><?= esc($name) ?></div>
                        <?php if ($email !== '' && $email !== $name) : ?>
                            <div class="mt-1 small text-secondary"><?= esc($email) ?></div>
                        <?php endif ?>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="<?= url_to('logout') ?>" class="dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/><path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/></svg>
                        Cerrar sesión
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
