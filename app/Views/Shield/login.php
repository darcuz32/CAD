<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?><?= lang('Auth.login') ?><?= $this->endSection() ?>

<?= $this->section('main') ?>

<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4"><?= lang('Auth.login') ?></h2>

        <?php if (session('error') !== null) : ?>
            <div class="alert alert-danger" role="alert">
                <div class="alert-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                </div>
                <div><?= esc(session('error')) ?></div>
            </div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="alert alert-danger" role="alert">
                <div class="alert-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                </div>
                <div>
                    <?php if (is_array(session('errors'))) : ?>
                        <?php foreach (session('errors') as $error) : ?>
                            <div><?= esc($error) ?></div>
                        <?php endforeach ?>
                    <?php else : ?>
                        <?= esc(session('errors')) ?>
                    <?php endif ?>
                </div>
            </div>
        <?php endif ?>

        <?php if (session('message') !== null) : ?>
            <div class="alert alert-success" role="alert">
                <div class="alert-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
                </div>
                <div><?= esc(session('message')) ?></div>
            </div>
        <?php endif ?>

        <form action="<?= url_to('login') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <!-- Username -->
            <div class="mb-3">
                <label class="form-label" for="username"><?= lang('Auth.username') ?></label>
                <input type="text" class="form-control" id="username" name="username" inputmode="text"
                       autocomplete="username" placeholder="<?= lang('Auth.username') ?>"
                       value="<?= esc(old('username')) ?>" required autofocus>
            </div>

            <!-- Password -->
            <div class="mb-2">
                <label class="form-label" for="password">
                    <?= lang('Auth.password') ?>
                    <?php if (setting('Auth.allowMagicLinkLogins')) : ?>
                        <span class="form-label-description">
                            <a href="<?= url_to('magic-link') ?>"><?= lang('Auth.forgotPassword') ?></a>
                        </span>
                    <?php endif ?>
                </label>
                <div class="input-group input-group-flat">
                    <input type="password" class="form-control" id="password" name="password"
                           autocomplete="current-password" placeholder="<?= lang('Auth.password') ?>" required>
                    <span class="input-group-text">
                        <a href="#" class="link-secondary" id="toggle-password" aria-label="Mostrar contraseña">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye-off d-none" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/><path d="M3 3l18 18"/></svg>
                        </a>
                    </span>
                </div>
            </div>

            <!-- Remember me -->
            <?php if (setting('Auth.sessionConfig')['allowRemembering']) : ?>
                <div class="mb-2">
                    <label class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" <?php if (old('remember')) : ?>checked<?php endif ?>>
                        <span class="form-check-label"><?= lang('Auth.rememberMe') ?></span>
                    </label>
                </div>
            <?php endif ?>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100"><?= lang('Auth.login') ?></button>
            </div>
        </form>
    </div>
</div>

<?php if (setting('Auth.allowRegistration')) : ?>
    <div class="text-center text-secondary mt-3">
        <?= lang('Auth.needAccount') ?> <a href="<?= url_to('register') ?>" tabindex="-1"><?= lang('Auth.register') ?></a>
    </div>
<?php endif ?>

<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
    document.getElementById('toggle-password').addEventListener('click', function (e) {
        e.preventDefault();
        const input = document.getElementById('password');
        const show  = input.type === 'password';
        input.type  = show ? 'text' : 'password';
        this.querySelector('.icon-eye').classList.toggle('d-none', show);
        this.querySelector('.icon-eye-off').classList.toggle('d-none', !show);
        this.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
</script>
<?= $this->endSection() ?>
