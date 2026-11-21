<?php
$headerPhoneDigits = is_string($whatsappNumber ?? null) ? preg_replace('/\\D+/', '', $whatsappNumber) : '';
$headerPhoneDisplay = strlen($headerPhoneDigits) === 13 && str_starts_with($headerPhoneDigits, '234')
    ? '+234 ' . substr($headerPhoneDigits, 3, 3) . ' ' . substr($headerPhoneDigits, 6, 3) . ' ' . substr($headerPhoneDigits, 9, 4)
    : $headerPhoneDigits;
?>
<header class="site-header">
    <div class="header-inner">
        <div class="header-brand-group">
            <a class="brand" href="<?= e(url('/')) ?>" aria-label="NaijaSolarShop home"><span class="brand-mark" aria-hidden="true">☀</span><span>Naija<span class="brand-accent">Solar</span>Shop</span></a>
            <?php if ($headerPhoneDigits !== ''): ?>
                <a class="header-contact-number" href="<?= e('tel:+' . $headerPhoneDigits) ?>" aria-label="Call NaijaSolarShop at <?= e($headerPhoneDisplay) ?>">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M6.2 2.8h2.1l1.1 3.8-1.7 1.5a12 12 0 0 0 4.2 4.2l1.5-1.7 3.8 1.1v2.1a2 2 0 0 1-2.2 2A13.5 13.5 0 0 1 4.2 5a2 2 0 0 1 2-2.2Z"/></svg>
                    <span><small>Speak with our team</small><strong><?= e($headerPhoneDisplay) ?></strong></span>
                </a>
            <?php endif; ?>
        </div>
        <nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
            <?php
            $links = [
                'Home' => '/',
                'Shop' => '/shop',
                'About' => '/about',
                'FAQ' => '/faq',
                'Contact' => '/contact',
            ];
            $activePath = ($currentPath ?? '') === '/inquiry' ? '/contact' : ($currentPath ?? '');
            foreach ($links as $label => $path):
                $active = $activePath === $path || ($path === '/contact' && $activePath === '/inquiry');
            ?>
                <a href="<?= e(url($path)) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="header-actions">
            <button class="mobile-menu-toggle" id="mobile-menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
