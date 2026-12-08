<?php $title = 'Expertly designed solar systems, delivered anywhere in Nigeria'; ?>
<section class="hero hero-redesign">
    <div class="hero-shell">
        <div class="hero-main">
            <div class="hero-copy">
                <span class="eyebrow hero-eyebrow"><span aria-hidden="true"></span>POWER WITHOUT COMPROMISE</span>
                <h1><span>Expertly designed</span><span>solar systems,</span><span class="hero-heading-accent">delivered
                        anywhere</span><span class="hero-heading-accent">in Nigeria.</span></h1>
                <p>Naijasolarshop designs reliable solar systems for Nigerian homes and businesses. From consultation to
                    full installation, we make the transition to clean energy simple and transparent.</p>
                <div class="hero-actions">
                    <a class="button button-yellow hero-primary" href="<?= e(url('/shop')) ?>">Shop Solar Packages <span
                            aria-hidden="true">→</span></a>
                    <a class="hero-secondary" href="<?= !empty($whatsappNumber) ? e('tel:+' . $whatsappNumber) : e(url('/inquiry')) ?>"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M6.2 2.8h2.1l1.1 3.8-1.7 1.5a12 12 0 0 0 4.2 4.2l1.5-1.7 3.8 1.1v2.1a2 2 0 0 1-2.2 2A13.5 13.5 0 0 1 4.2 5a2 2 0 0 1 2-2.2Z"/></svg>Talk to an advisor</a>
                </div>
                <div class="hero-metrics" aria-label="NaijaSolarShop service metrics">
                    <div><strong>23+</strong><span>Systems delivered</span></div>
                    <div><strong>3 days</strong><span>Average install</span></div>
                    <div><strong>4.9/5</strong><span>Support rating</span></div>
                </div>
            </div>
            <figure class="hero-visual">
                <img src="<?= e(asset('solar-homeowner-hero.webp')) ?>"
                    alt="A Nigerian homeowner beside his solar-powered home and solar equipment" fetchpriority="high" width="1536" height="1024">
                <figcaption><span class="hero-visual-mark" aria-hidden="true">↗</span><span>Designed around the way you
                        use power</span></figcaption>
            </figure>
        </div>
        <div class="hero-value-strip" aria-label="What you can expect from NaijaSolarShop">
            <article class="hero-value-item">
                <span class="hero-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg></span>
                <div>
                    <h2>Nationwide delivery</h2>
                    <p>We deliver and coordinate installs in all 36 states.</p>
                </div>
            </article>
            <article class="hero-value-item">
                <span class="hero-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                        <path d="M4 19V5m0 14h16M7 15l4-4 3 2 5-6" />
                        <path d="M16 7h3v3" />
                    </svg></span>
                <div>
                    <h2>Smart sizing</h2>
                    <p>Right-sized systems based on your actual load profile.</p>
                </div>
            </article>
            <article class="hero-value-item hero-brand-item">
                <span class="hero-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg></span>
                <div>
                    <h2>Trusted brands</h2>
                    <p>Quality solar equipment from trusted brands and tier-1 partners.</p>
                    <div class="hero-brand-list" aria-label="ElitePower, PrimePower, CorePower, and other tier-1 partners">
                        <span>ElitePower</span><span>PrimePower</span><span>CorePower</span><span>Tier-1 partners</span></div>
                </div>
            </article>
        </div>
    </div>
</section>
<?php require BASE_PATH . '/resources/views/partials/solar-packages.php'; ?>
<?php require BASE_PATH . '/resources/views/partials/why-naijasolarshop.php'; ?>
<?php require BASE_PATH . '/resources/views/partials/customer-stories.php'; ?>
<?php require BASE_PATH . '/resources/views/partials/faq-section.php'; ?>
<?php require BASE_PATH . '/resources/views/partials/newsletter.php'; ?>
<!-- <section class="trust-band">
    <div><strong>Thoughtfully designed</strong><span>Systems sized for real household needs</span></div>
    <div><strong>Quality components</strong><span>Trusted brands and carefully selected parts</span></div>
    <div><strong>Here to guide you</strong><span>Talk with our solar support team</span></div>
</section> -->
