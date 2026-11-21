<section class="admin-login-panel" aria-labelledby="admin-login-title">
    <span class="eyebrow green">SECURE WORKSPACE</span>
    <h1 id="admin-login-title">Admin sign in</h1>
    <p class="lead">Sign in to manage products, customer enquiries and website feedback.</p>
    <?php if (!empty($loginError)): ?><p class="admin-alert error" role="alert"><?= e($loginError) ?></p><?php endif; ?>
    <?php if (strlen((string) (getenv('APP_KEY') ?: '')) < 32): ?><p class="admin-alert setup" role="status">Admin sign-in is not configured yet. Add a random APP_KEY of at least 32 characters to your server environment before signing in.</p><?php endif; ?>
    <form method="post" action="<?= e(url('/admin/login')) ?>" class="admin-login-form">
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <label for="admin-email">Email address</label><input id="admin-email" name="email" type="email" maxlength="254" autocomplete="username" required value="<?= e($loginEmail ?? '') ?>">
        <label for="admin-password">Password</label><input id="admin-password" name="password" type="password" autocomplete="current-password" required>
        <button class="button button-dark" type="submit">Sign in</button>
    </form>
    <p class="admin-login-footnote">Admin accounts are provisioned locally by an authorized operator.</p>
</section>
