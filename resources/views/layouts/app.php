<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1f2a38">
    <title><?= e($title ?? 'NaijaSolarShop') ?> | NaijaSolarShop</title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/overrides.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/product-commerce.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/why-naijasolarshop.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/review-form.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/customer-stories.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/home-faq.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/newsletter-footer.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/about-hero.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/about-solarcad.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/about-naijasolarshop.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/about-values-journey.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/faq-page.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/terms-page.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/product-reviews.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/customer-stories-cta.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/public-reviews.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/public-review-filters.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/quote-enquiry.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/inquiries.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/page-loader.css')) ?>">
    <script src="<?= e(url('/assets/navigation.js')) ?>" defer></script>
    <script src="<?= e(url('/assets/review-rating.js')) ?>" defer></script>
    <script src="<?= e(url('/assets/quote-enquiry.js')) ?>" defer></script>
    <script src="<?= e(url('/assets/newsletter.js')) ?>" defer></script>
    <script src="<?= e(url('/assets/inquiry-submission.js')) ?>" defer></script>
    <script src="<?= e(url('/assets/page-loader.js')) ?>" defer></script>
</head>
<body>
<div class="site-loader" id="site-loader" role="status" aria-live="polite" aria-label="Loading page" hidden>
    <div class="site-loader-content"><svg class="loader-sun" viewBox="0 0 64 64" aria-hidden="true"><circle class="loader-sun-core" cx="32" cy="32" r="13"/><path class="loader-sun-ray" d="M32 3v8M32 53v8M3 32h8M53 32h8M11.5 11.5l5.7 5.7m29.6 29.6 5.7 5.7m0-41-5.7 5.7m-29.6 29.6-5.7 5.7"/></svg><strong>NaijaSolarShop</strong><i><b></b></i></div>
</div>
<?php require BASE_PATH . '/resources/views/partials/header.php'; ?>
<main><?= $content ?></main>
<?php require BASE_PATH . '/resources/views/partials/footer.php'; ?>
<?php if (!empty($whatsappNumber)): ?><a class="whatsapp-float" href="<?= e('https://wa.me/' . $whatsappNumber) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with NaijaSolarShop on WhatsApp" title="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20.5 3.5A11.9 11.9 0 0 0 12.04 0C5.45 0 .09 5.36.09 11.95c0 2.1.55 4.16 1.59 5.97L0 24l6.24-1.64a11.9 11.9 0 0 0 5.8 1.48h.01C18.64 23.84 24 18.48 24 11.89c0-3.18-1.24-6.17-3.5-8.39ZM12.05 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.7.97.99-3.6-.24-.37a9.85 9.85 0 0 1-1.52-5.26c0-5.47 4.45-9.92 9.93-9.92a9.86 9.86 0 0 1 7.02 2.91 9.85 9.85 0 0 1 2.9 7.03c0 5.47-4.45 9.92-9.92 9.92Zm5.45-7.43c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.76-1.67-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.75-.72 2-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z"/></svg>
</a><?php endif; ?>
<dialog class="quote-dialog" id="quote-dialog" aria-labelledby="quote-dialog-title" aria-describedby="quote-dialog-description">
    <div class="quote-dialog-header"><span class="eyebrow green">PRODUCT ENQUIRY</span><button class="quote-dialog-close" type="button" data-quote-close aria-label="Close quote request">×</button></div>
    <h2 id="quote-dialog-title">Let's discuss your solar package</h2>
    <p id="quote-dialog-description">You're about to continue your enquiry with our team on WhatsApp. We'll help you discuss your requirements, package configuration and any customisations you may need. WhatsApp will open with a draft for you to review and send; we will not send it on your behalf.</p>
    <article class="quote-product-summary" aria-label="Selected solar package">
        <img data-quote-image src="" alt="" width="112" height="88">
        <div><strong data-quote-name></strong><span data-quote-brand></span><span data-quote-capacity></span><?php if (!empty($showProductPrices)): ?><strong class="quote-product-price" data-quote-price></strong><?php endif; ?></div>
    </article>
    <p class="quote-dialog-error" data-quote-error role="status" aria-live="polite" hidden></p>
    <a class="quote-dialog-fallback" data-quote-fallback href="#" target="_blank" rel="noopener noreferrer" hidden>If WhatsApp doesn't open, continue here</a>
    <div class="quote-dialog-actions"><button class="button button-outline-dark" type="button" data-quote-close>Cancel</button><button class="button button-yellow" type="button" data-quote-continue>Continue to WhatsApp</button></div>
</dialog>
</body>
</html>
