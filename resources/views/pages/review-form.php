<?php $errors = is_array($reviewErrors ?? null) ? $reviewErrors : []; $old = is_array($reviewOld ?? null) ? $reviewOld : []; ?>
<section class="section page-section narrow review-page" aria-labelledby="review-heading">
    <span class="eyebrow green">YOUR EXPERIENCE MATTERS</span>
    <h1 id="review-heading">Share your experience</h1>
    <p class="lead">Honest feedback—positive, neutral or critical—helps us improve the way we serve Nigerian homes and businesses.</p>

    <?php if (!empty($reviewNotice)): ?><div class="review-notice" role="status"><?= e($reviewNotice) ?></div><?php endif; ?>
    <?php if (isset($errors['form'])): ?><div class="review-error-summary" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>

    <form class="review-submission-form" method="post" action="<?= e(url('/reviews')) ?>" novalidate>
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <div class="review-honeypot" aria-hidden="true"><label for="company-website">Leave this field empty</label><input id="company-website" name="company_website" type="text" tabindex="-1" autocomplete="off"></div>

        <div class="review-form-grid">
            <div class="review-field">
                <label for="review-name">Name to display if your review is approved <span aria-hidden="true">*</span></label>
                <input id="review-name" name="customer_name" type="text" maxlength="190" autocomplete="name" required value="<?= e($old['customer_name'] ?? '') ?>" aria-describedby="review-name-help<?= isset($errors['customer_name']) ? ' review-name-error' : '' ?>">
                <small id="review-name-help">Use the name you are comfortable showing publicly.</small>
                <?php if (isset($errors['customer_name'])): ?><small class="review-field-error" id="review-name-error"><?= e($errors['customer_name']) ?></small><?php endif; ?>
            </div>
            <div class="review-field">
                <label for="review-email">Email address <span class="review-optional">Optional</span></label>
                <input id="review-email" name="customer_email" type="email" maxlength="254" autocomplete="email" value="<?= e($old['customer_email'] ?? '') ?>" aria-describedby="review-email-help<?= isset($errors['customer_email']) ? ' review-email-error' : '' ?>">
                <small id="review-email-help">Kept private; used only if we need to follow up about your feedback.</small>
                <?php if (isset($errors['customer_email'])): ?><small class="review-field-error" id="review-email-error"><?= e($errors['customer_email']) ?></small><?php endif; ?>
            </div>
        </div>

        <fieldset class="review-rating-field" aria-describedby="review-rating-help<?= isset($errors['rating']) ? ' review-rating-error' : '' ?>">
            <legend>Your rating <span aria-hidden="true">*</span></legend>
            <div class="review-rating-options">
                <?php for ($stars = 1; $stars <= 5; $stars++): ?>
                    <input class="review-rating-input" id="review-rating-<?= $stars ?>" type="radio" name="rating" value="<?= $stars ?>" required<?= (string)($old['rating'] ?? '') === (string)$stars ? ' checked' : '' ?>>
                    <label for="review-rating-<?= $stars ?>" aria-label="<?= $stars ?> star<?= $stars === 1 ? '' : 's' ?>">★</label>
                <?php endfor; ?>
            </div>
            <small id="review-rating-help">Choose from 1 to 5 stars. Any honest rating is welcome.</small>
            <?php if (isset($errors['rating'])): ?><small class="review-field-error" id="review-rating-error"><?= e($errors['rating']) ?></small><?php endif; ?>
        </fieldset>

        <div class="review-form-grid">
            <div class="review-field">
                <label for="review-product">Product or package <span class="review-optional">Optional</span></label>
                <select id="review-product" name="product_id" aria-describedby="review-product-help<?= isset($errors['product_id']) ? ' review-product-error' : '' ?>">
                    <option value="">General service feedback</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= e($product['id']) ?>"<?= (string)($old['product_id'] ?? '') === (string)$product['id'] ? ' selected' : '' ?>><?= e($product['name']) ?> · <?= e($product['brand']) ?> · <?= e($product['capacity_value']) ?> <?= e($product['capacity_unit']) ?></option>
                    <?php endforeach; ?>
                </select>
                <small id="review-product-help">Choose a package only if it relates to your experience.</small>
                <?php if (isset($errors['product_id'])): ?><small class="review-field-error" id="review-product-error"><?= e($errors['product_id']) ?></small><?php endif; ?>
            </div>
            <div class="review-field">
                <label for="review-order-reference">Order reference <span class="review-optional">Optional</span></label>
                <input id="review-order-reference" name="order_reference_submitted" type="text" maxlength="40" autocomplete="off" value="<?= e($old['order_reference_submitted'] ?? '') ?>" aria-describedby="review-order-help<?= isset($errors['order_reference_submitted']) ? ' review-order-error' : '' ?>">
                <small id="review-order-help">Helps us check your experience. It does not automatically verify a review.</small>
                <?php if (isset($errors['order_reference_submitted'])): ?><small class="review-field-error" id="review-order-error"><?= e($errors['order_reference_submitted']) ?></small><?php endif; ?>
            </div>
        </div>

        <div class="review-field">
            <label for="review-title">Short title <span class="review-optional">Optional</span></label>
            <input id="review-title" name="title" type="text" maxlength="160" value="<?= e($old['title'] ?? '') ?>" aria-describedby="review-title-help<?= isset($errors['title']) ? ' review-title-error' : '' ?>">
            <small id="review-title-help">A short summary, if you like.</small>
            <?php if (isset($errors['title'])): ?><small class="review-field-error" id="review-title-error"><?= e($errors['title']) ?></small><?php endif; ?>
        </div>

        <div class="review-field">
            <label for="review-comment">Your feedback <span aria-hidden="true">*</span></label>
            <textarea id="review-comment" name="comment" rows="6" minlength="10" maxlength="3000" required aria-describedby="review-comment-help<?= isset($errors['comment']) ? ' review-comment-error' : '' ?>"><?= e($old['comment'] ?? '') ?></textarea>
            <small id="review-comment-help">What went well, what could be better, or what you learned. 10–3,000 characters.</small>
            <?php if (isset($errors['comment'])): ?><small class="review-field-error" id="review-comment-error"><?= e($errors['comment']) ?></small><?php endif; ?>
        </div>

        <div class="review-consent-field">
            <input id="review-consent" name="publication_consent" type="checkbox" value="1" required<?= ($old['publication_consent'] ?? '') === '1' ? ' checked' : '' ?> aria-describedby="review-consent-help<?= isset($errors['publication_consent']) ? ' review-consent-error' : '' ?>">
            <div><label for="review-consent">I understand my name, rating and comment may be shown if the review is approved.</label><small id="review-consent-help">Your email address and submitted order reference remain private.</small>
            <?php if (isset($errors['publication_consent'])): ?><small class="review-field-error" id="review-consent-error"><?= e($errors['publication_consent']) ?></small><?php endif; ?></div>
        </div>

        <p class="review-pending-note">All feedback is received as pending and unverified. Supplying an order reference does not change that status.</p>
        <button class="button button-yellow review-submit-button" type="submit">Send feedback <span aria-hidden="true">→</span></button>
    </form>
</section>
