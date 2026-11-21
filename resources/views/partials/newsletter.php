<section class="newsletter-section" aria-labelledby="newsletter-title">
    <div class="newsletter-shell">
        <div class="newsletter-copy"><span class="eyebrow green">STAY INFORMED</span><h2 id="newsletter-title">Stay informed. <span>Make smarter solar decisions.</span></h2><p>Get practical solar tips, product updates and expert insights to help you make better energy decisions.</p></div>
        <form class="newsletter-form" data-newsletter-form method="post" action="<?= e(url('/newsletter/subscribe')) ?>" novalidate>
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><label class="newsletter-email-label" for="newsletter-email">Email address</label>
            <div class="newsletter-input-row"><input id="newsletter-email" type="email" name="email" placeholder="Enter your email address" autocomplete="email" maxlength="254" required aria-describedby="newsletter-feedback newsletter-privacy"><button type="submit"><span data-submit-label>Subscribe</span><span aria-hidden="true">→</span></button></div>
            <label class="newsletter-consent"><input type="checkbox" name="consent" value="1" required><span>I agree to receive practical solar tips, product updates and expert insights by email.</span></label>
            <label class="newsletter-honeypot" aria-hidden="true">Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label><p id="newsletter-feedback" class="newsletter-feedback" data-newsletter-feedback role="status" aria-live="polite"></p><p class="newsletter-privacy" id="newsletter-privacy">No spam. Just useful solar insights and updates. Unsubscribe whenever you choose.</p>
        </form>
    </div>
</section>
