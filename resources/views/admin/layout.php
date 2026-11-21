<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow"><meta name="theme-color" content="#1f2a38">
    <title><?= e($title ?? 'Admin') ?> | NaijaSolarShop Admin</title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/admin.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/admin-shell.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/admin-crm.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/admin-history.css')) ?>"><link rel="stylesheet" href="<?= e(url('/assets/css/admin-activity.css')) ?>"><link rel="stylesheet" href="<?= e(url('/assets/css/admin-settings.css')) ?>"><link rel="stylesheet" href="<?= e(url('/assets/css/admin-inquiries.css')) ?>"><link rel="stylesheet" href="<?= e(url('/assets/css/admin-newsletter.css')) ?>">
</head>
<body class="admin-body<?= !empty($admin) ? ' has-admin-shell' : ' admin-auth-page' ?>">
<?php if (!empty($admin)): ?>
    <div class="admin-shell">
        <div class="admin-drawer-backdrop" data-admin-backdrop hidden></div>
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Administration" aria-hidden="false">
            <a class="admin-brand" href="<?= e(url('/admin/dashboard')) ?>"><span class="admin-brand-mark" aria-hidden="true">N</span><span>NaijaSolarShop<small>ADMIN CONSOLE</small></span></a>
            <nav class="admin-sidebar-nav">
                <span class="admin-nav-label">OVERVIEW</span>
                <a href="<?= e(url('/admin/dashboard')) ?>"<?= ($currentPath ?? '')==='/admin/dashboard'?' aria-current="page"':'' ?>><span aria-hidden="true">◫</span>Dashboard</a>
                <span class="admin-nav-label">STORE MANAGEMENT</span>
                <a href="<?= e(url('/admin/products')) ?>"<?= str_starts_with(($currentPath ?? ''),'/admin/products')?' aria-current="page"':'' ?>><span aria-hidden="true">▦</span>Products</a>
                <a href="<?= e(url('/admin/inquiries')) ?>"<?= ($currentPath ?? '')==='/admin/inquiries'?' aria-current="page"':'' ?>><span aria-hidden="true">✉</span>Customer enquiries</a>
                <span class="admin-nav-label">WEBSITE</span>
                <a href="<?= e(url('/admin/reviews')) ?>"<?= ($currentPath ?? '')==='/admin/reviews'?' aria-current="page"':'' ?>><span aria-hidden="true">☆</span>Reviews</a>
                <a href="<?= e(url('/admin/activity')) ?>"<?= ($currentPath ?? '')==='/admin/activity'?' aria-current="page"':'' ?>><span aria-hidden="true">◷</span>Activity log</a>
                <a href="<?= e(url('/admin/newsletter')) ?>"<?= ($currentPath ?? '')==='/admin/newsletter'?' aria-current="page"':'' ?>><span aria-hidden="true">◎</span>Newsletter</a>
                <span class="admin-nav-label">SYSTEM</span>
                <a href="<?= e(url('/admin/settings')) ?>"<?= ($currentPath ?? '')==='/admin/settings'?' aria-current="page"':'' ?>><span aria-hidden="true">⚙</span>Settings</a>
            </nav>
            <div class="admin-sidebar-foot"><a href="<?= e(url('/')) ?>" target="_blank" rel="noopener">View storefront ↗</a></div>
        </aside>
        <section class="admin-workspace">
            <header class="admin-topbar">
                <button class="admin-menu-toggle" type="button" data-admin-toggle aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open administration menu"><span></span><span></span><span></span></button>
                <div class="admin-topbar-title"><span>NaijaSolarShop / Admin</span><strong><?= e($title ?? 'Admin') ?></strong></div>
                <div class="admin-account"><span class="admin-avatar" aria-hidden="true"><?= e(strtoupper(substr((string)($admin['display_name']??'A'),0,1))) ?></span><span class="admin-account-name"><?= e($admin['display_name']??'Administrator') ?></span><form method="post" action="<?= e(url('/admin/logout')) ?>"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><button type="submit">Sign out</button></form></div>
            </header>
            <main class="admin-main"><?= $content ?></main>
        </section>
    </div>
    <script src="<?= e(url('/assets/admin-shell.js')) ?>" defer></script>
    <script src="<?= e(url('/assets/admin-interactions.js')) ?>" defer></script>
<?php else: ?>
    <header class="admin-auth-topbar"><a class="admin-brand" href="<?= e(url('/')) ?>">NaijaSolarShop <span>ADMIN</span></a></header>
    <main class="admin-main admin-auth-main"><?= $content ?></main>
<?php endif; ?>
</body>
</html>
