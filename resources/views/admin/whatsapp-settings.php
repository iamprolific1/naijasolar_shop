<section class="admin-settings-workspace" aria-labelledby="settings-title">
    <div class="admin-page-heading"><div><span class="eyebrow green">WEBSITE CONFIGURATION</span><h1 id="settings-title">Website settings</h1><p>Manage customer-facing contact details and product price visibility.</p></div><a class="admin-public-link" href="<?= e(url('/')) ?>">View storefront ↗</a></div>
    <?php if (!empty($notice)): ?><p class="admin-alert success" role="status"><?= e($notice) ?></p><?php endif; ?>
    <?php if (!empty($error)): ?><p class="admin-alert error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form class="admin-settings-card" method="post" action="<?= e(url('/admin/settings/whatsapp')) ?>">
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <label for="whatsapp-number">Business WhatsApp number</label>
        <p id="whatsapp-number-help">Enter an international number, for example +234 803 123 4567. The number is stored in normalized international format and used for future quote requests.</p>
        <input id="whatsapp-number" name="whatsapp_number" type="tel" inputmode="tel" autocomplete="tel" maxlength="40" value="<?= e($whatsappNumber) ?>" aria-describedby="whatsapp-number-help" required>
        <button class="button button-yellow" type="submit">Save WhatsApp number</button>
    </form>
    <div class="admin-settings-section-heading"><span class="eyebrow green">STOREFRONT DISPLAY</span><h2>Product prices</h2><p>Choose whether listed product prices are visible to public visitors.</p></div>
    <?php if (!empty($priceNotice)): ?><p class="admin-alert success" role="status"><?= e($priceNotice) ?></p><?php endif; ?>
    <?php if (!empty($priceError)): ?><p class="admin-alert error" role="alert"><?= e($priceError) ?></p><?php endif; ?>
    <form class="admin-settings-card admin-price-visibility-form" method="post" action="<?= e(url('/admin/settings/prices')) ?>">
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="product_price_visibility" value="0">
        <label for="product-price-visibility">Product Price Visibility</label>
        <p id="product-price-visibility-help">Control whether product prices are displayed publicly across NaijaSolarShop. Prices remain available in the admin panel regardless of this setting.</p>
        <label class="admin-setting-switch" for="product-price-visibility">
            <input id="product-price-visibility" name="product_price_visibility" type="checkbox" value="1" role="switch" aria-describedby="product-price-visibility-help"<?= !empty($productPricesVisible) ? ' checked' : '' ?>>
            <span class="admin-setting-switch-track" aria-hidden="true"><span></span></span>
            <span class="admin-setting-switch-state"><?= !empty($productPricesVisible) ? 'Prices visible publicly' : 'Prices hidden publicly' ?></span>
        </label>
        <button class="button button-yellow" type="submit">Save price visibility</button>
    </form>
</section>
