<section class="admin-settings-workspace" aria-labelledby="settings-title">
    <div class="admin-page-heading"><div><span class="eyebrow green">BUSINESS CONTACT</span><h1 id="settings-title">WhatsApp settings</h1><p>Choose the number customers reach when they request a product quote.</p></div><a class="admin-public-link" href="<?= e(url('/')) ?>">View storefront ↗</a></div>
    <?php if (!empty($notice)): ?><p class="admin-alert success" role="status"><?= e($notice) ?></p><?php endif; ?>
    <?php if (!empty($error)): ?><p class="admin-alert error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form class="admin-settings-card" method="post" action="<?= e(url('/admin/settings/whatsapp')) ?>">
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <label for="whatsapp-number">Business WhatsApp number</label>
        <p id="whatsapp-number-help">Enter an international number, for example +234 803 123 4567. The number is stored in normalized international format and used for future quote requests.</p>
        <input id="whatsapp-number" name="whatsapp_number" type="tel" inputmode="tel" autocomplete="tel" maxlength="40" value="<?= e($whatsappNumber) ?>" aria-describedby="whatsapp-number-help" required>
        <button class="button button-yellow" type="submit">Save WhatsApp number</button>
    </form>
</section>
