<?php
$title = 'Frequently Asked Questions';
$faqs = require BASE_PATH . '/resources/data/faqs.php';
$groups = [
    'solar-systems' => ['Solar Systems & Reliability', [0, 6]],
    'choosing-systems' => ['Choosing the Right System', [2, 5]],
    'pricing-payments' => ['Pricing & Payments', [3]],
    'delivery-support' => ['Delivery, Installation & Support', [1, 4, 7]],
];
?>
<section class="faq-page-hero" aria-labelledby="faq-page-title">
    <div class="faq-page-hero-shell"><span class="eyebrow green faq-page-eyebrow"><span aria-hidden="true"></span>HELP &amp; SUPPORT</span><h1 id="faq-page-title">Frequently Asked Questions</h1><p>Find clear answers to common questions about our solar packages, system selection, pricing, delivery, installation, and the support available through NaijaSolarShop.</p></div>
</section>
<section class="faq-page-content" aria-label="Frequently asked questions by topic">
    <nav class="faq-category-nav" aria-label="Frequently asked question categories">
        <?php foreach($groups as $id=>[$label,$indices]): ?><a href="#faq-category-<?= e($id) ?>"><?= e($label) ?><span aria-hidden="true">↓</span></a><?php endforeach; ?>
    </nav>
    <div class="faq-page-list" data-faq-accordion>
        <?php $categoryNumber=0; foreach($groups as $id=>[$label,$indices]): $categoryNumber++; ?>
            <section class="faq-category" id="faq-category-<?= e($id) ?>" aria-labelledby="faq-category-title-<?= e($id) ?>">
                <header class="faq-category-heading"><span><?= e(str_pad((string)$categoryNumber,2,'0',STR_PAD_LEFT)) ?></span><h2 id="faq-category-title-<?= e($id) ?>"><?= e($label) ?></h2></header>
                <div class="faq-category-items">
                    <?php foreach($indices as $index): [$question,$answer]=$faqs[$index]; $panelId='faq-page-answer-'.$index; ?>
                        <article class="home-faq-item">
                            <h3><button class="home-faq-trigger" id="faq-page-question-<?= $index ?>" type="button" aria-expanded="false" aria-controls="<?= e($panelId) ?>"><span class="home-faq-number" aria-hidden="true"><?= e(str_pad((string)($index+1),2,'0',STR_PAD_LEFT)) ?></span><span class="home-faq-question-text"><?= e($question) ?></span><span class="home-faq-indicator" aria-hidden="true"><span></span><span></span></span></button></h3>
                            <div class="home-faq-panel" id="<?= e($panelId) ?>" role="region" aria-labelledby="faq-page-question-<?= $index ?>" hidden><div class="home-faq-answer"><p><?= e($answer) ?></p></div></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</section>
<section class="faq-page-help" aria-labelledby="faq-page-help-title"><div><span class="eyebrow green">NEED MORE CLARITY?</span><h2 id="faq-page-help-title">Still have questions about going solar?</h2><p>Choosing the right solar solution is an important decision. Speak with our team for guidance on your energy needs, suitable packages, and the next steps.</p></div><div class="faq-page-actions"><a class="button button-yellow" href="<?= e(url('/inquiry')) ?>">Request customize design <span aria-hidden="true">→</span></a><a href="<?= e(url('/shop')) ?>">Explore Solar Packages <span aria-hidden="true">↗</span></a></div></section>
<script src="<?= e(url('/assets/faq-accordion.js')) ?>" defer></script>
