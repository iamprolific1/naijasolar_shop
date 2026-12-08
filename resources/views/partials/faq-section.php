<?php
 $homeFaqs = require BASE_PATH . '/resources/data/faqs.php';
?>
<section class="home-faq" aria-labelledby="home-faq-title" data-faq-accordion>
    <div class="home-faq-shell">
        <header class="home-faq-heading">
            <span class="eyebrow green"><span aria-hidden="true"></span>FREQUENTLY ASKED QUESTIONS</span>
            <h2 id="home-faq-title">Everything you need to know <span>before going solar.</span></h2>
            <p>Our experts answer the most common questions about system sizing, delivery, and support.</p>
        </header>

        <div class="home-faq-list" aria-label="Frequently asked questions">
            <?php foreach ($homeFaqs as $index => [$question, $answer]): $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); $panelId = 'home-faq-answer-' . ($index + 1); ?>
                <article class="home-faq-item<?= $index === 0 ? ' is-open' : '' ?>">
                    <h3>
                        <button class="home-faq-trigger" id="home-faq-question-<?= $index + 1 ?>" type="button" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="<?= e($panelId) ?>">
                            <span class="home-faq-number" aria-hidden="true"><?= e($number) ?></span>
                            <span class="home-faq-question-text"><?= e($question) ?></span>
                            <span class="home-faq-indicator" aria-hidden="true"><span></span><span></span></span>
                        </button>
                    </h3>
                    <div class="home-faq-panel<?= $index === 0 ? ' is-visible' : '' ?>" id="<?= e($panelId) ?>" role="region" aria-labelledby="home-faq-question-<?= $index + 1 ?>"<?= $index === 0 ? '' : ' hidden' ?>>
                        <div class="home-faq-answer"><p><?= e($answer) ?></p></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <aside class="home-faq-help" aria-labelledby="home-faq-help-title">
            <div><span class="home-faq-help-kicker">PERSONALISED GUIDANCE</span><h3 id="home-faq-help-title">Still have questions about going solar?</h3><p>Every home and business has different energy needs. Talk to our team for guidance on choosing a system that works for you.</p></div>
            <div class="home-faq-actions"><a class="button button-yellow" href="<?= e(url('/inquiry')) ?>">Request customize design <span aria-hidden="true">→</span></a><a class="home-faq-shop-link" href="<?= e(url('/shop')) ?>">Explore Solar Packages <span aria-hidden="true">↗</span></a></div>
        </aside>
    </div>
</section>
<script src="<?= e(url('/assets/faq-accordion.js')) ?>" defer></script>
