<?php $title = 'About NaijaSolarShop and SolarCAD'; ?>
<section class="about-hero" aria-labelledby="about-hero-title">
    <div class="about-hero-shell">
        <div class="about-hero-copy">
            <span class="eyebrow green about-hero-eyebrow"><span aria-hidden="true"></span>ABOUT US</span>
            <p class="about-hero-overline">A retail experience grounded in solar engineering</p>
            <h1 id="about-hero-title">NaijaSolarShop <span>powered by</span> SolarCAD</h1>
            <p class="about-hero-intro">NaijaSolarShop is the official retail storefront of SolarCAD Technology Limited, created for discerning homeowners, businesses, and investors who demand reliable, high-performance power solutions without compromise.</p>
            <p class="about-hero-positioning">We position solar not just as an alternative, but as a premium energy upgrade that delivers independence, stability, and long-term value.</p>
            <a class="button button-yellow about-hero-cta" href="<?= e(url('/shop')) ?>">Explore Packages <span aria-hidden="true">→</span></a>
            <div class="about-hero-roles" aria-label="How our companies work together">
                <div><span>ENGINEERING FOUNDATION</span><strong>SolarCAD Technology Limited</strong><p>Provides the engineering and technology foundation.</p></div>
                <span class="about-hero-roles-arrow" aria-hidden="true">→</span>
                <div><span>CUSTOMER-FACING STOREFRONT</span><strong>NaijaSolarShop</strong><p>Brings curated solar packages and transparent pricing to customers.</p></div>
            </div>
        </div>
        <figure class="about-hero-visual">
            <img src="<?= e(asset('FAQImage-BN3im1c3.jpg')) ?>" alt="Solar installation professional working beside a rooftop solar panel array" width="1365" height="1706" fetchpriority="high" decoding="async">
            <figcaption class="about-relationship-label"><span class="about-relationship-brands">SolarCAD Technology <span aria-hidden="true">×</span> NaijaSolarShop</span><span>SolarCAD engineers the systems. NaijaSolarShop delivers them with curated kits and transparent pricing.</span></figcaption>
        </figure>
    </div>
</section>
<?php require BASE_PATH . '/resources/views/partials/about-solarcad.php'; ?>
<?php require BASE_PATH . '/resources/views/partials/about-naijasolarshop.php'; ?>
<?php require BASE_PATH . '/resources/views/partials/about-values.php'; ?>
<?php require BASE_PATH . '/resources/views/partials/about-journey.php'; ?>
