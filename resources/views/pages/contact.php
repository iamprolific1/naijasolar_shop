<?php
$title = 'Talk to a solar expert';
$old = is_array($inquiryOld ?? null) ? $inquiryOld : [];
$errors = is_array($inquiryErrors ?? null) ? $inquiryErrors : [];
$selectedImage = !empty($selectedProduct) ? (series_image((string)($selectedProduct['tier'] ?? '')) ?? (string)($selectedProduct['image_url'] ?? '')) : '';
if ($selectedImage === '' || str_contains($selectedImage, 'placehold.co')) $selectedImage = url('/assets/image6-cop-DmjOFYnP.jpeg');
$propertyLabels = ['residential' => 'Residential', 'commercial' => 'Commercial'];
?>
<section class="section page-section inquiry-page">
    <div class="inquiry-intro">
        <span class="eyebrow green">SOLAR ADVISOR</span>
        <h1>Let's find the right solar solution for you.</h1>
        <p class="lead">Tell us a little about your property and energy needs. Our team will help you understand the options and next steps.</p>
    </div>

    <div class="inquiry-layout">
        <div class="inquiry-main">
            <?php if (!empty($inquiryNotice)): ?>
                <div class="inquiry-success" role="status"><strong>Your enquiry is with our team.</strong><p><?= e($inquiryNotice) ?></p><a class="text-link" href="<?= e(url('/shop')) ?>">Explore solar packages <span aria-hidden="true">→</span></a></div>
            <?php else: ?>
                <?php if (!empty($errors['form'])): ?><p class="inquiry-alert" role="alert"><?= e($errors['form']) ?></p><?php endif; ?>
                <?php if (!empty($productSelectionInvalid)): ?><p class="inquiry-alert" role="status">The selected package could not be found. You can still send a general enquiry below.</p><?php endif; ?>
                <?php if (!empty($errors['product_id'])): ?><p class="inquiry-alert" role="alert"><?= e($errors['product_id']) ?></p><?php endif; ?>
                <p class="inquiry-alert" data-inquiry-feedback role="status" aria-live="polite" hidden></p>

                <?php if (!empty($selectedProduct)): ?>
                    <article class="inquiry-product-summary">
                        <img src="<?= e($selectedImage) ?>" alt="<?= e($selectedProduct['name']) ?> solar package" width="130" height="100">
                        <div><span class="eyebrow green">PACKAGE YOU'RE ASKING ABOUT</span><h2><?= e($selectedProduct['name']) ?></h2><p><?= e($selectedProduct['brand']) ?> · <?= e(format_capacity($selectedProduct['capacity_value'])) ?> <?= e($selectedProduct['capacity_unit']) ?></p><?php if (!empty($showProductPrices)): ?><strong><?= $selectedProduct['price_ngn'] === null ? 'Price on request' : '₦' . number_format((int) $selectedProduct['price_ngn']) ?></strong><?php endif; ?></div>
                    </article>
                <?php endif; ?>

                <form class="form-card inquiry-form" method="post" action="<?= e(url('/inquiry')) ?>" data-inquiry-form>
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="_inquiry_request_token" value="<?= e($inquiryRequestToken) ?>">
                    <?php if (!empty($selectedProduct)): ?><input type="hidden" name="product_id" value="<?= e($selectedProduct['id']) ?>"><?php endif; ?>
                    <div class="inquiry-fields">
                        <label>Full name <span class="required-mark">*</span><input name="customer_name" autocomplete="name" maxlength="190" required value="<?= e($old['customer_name'] ?? '') ?>" aria-invalid="<?= isset($errors['customer_name']) ? 'true' : 'false' ?>"><?php if (isset($errors['customer_name'])): ?><small class="field-error"><?= e($errors['customer_name']) ?></small><?php endif; ?></label>
                        <label>Phone number <span class="required-mark">*</span><input name="customer_phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="32" required value="<?= e($old['customer_phone'] ?? '') ?>" aria-invalid="<?= isset($errors['customer_phone']) ? 'true' : 'false' ?>"><?php if (isset($errors['customer_phone'])): ?><small class="field-error"><?= e($errors['customer_phone']) ?></small><?php endif; ?></label>
                        <label>Email address <span class="optional-mark">Optional</span><input name="customer_email" type="email" autocomplete="email" maxlength="254" value="<?= e($old['customer_email'] ?? '') ?>" aria-invalid="<?= isset($errors['customer_email']) ? 'true' : 'false' ?>"><?php if (isset($errors['customer_email'])): ?><small class="field-error"><?= e($errors['customer_email']) ?></small><?php endif; ?></label>
                        <label>State <span class="required-mark">*</span><select name="customer_state" required aria-invalid="<?= isset($errors['customer_state']) ? 'true' : 'false' ?>"><option value="">Select a state</option><?php foreach ($inquiryStates as $state): ?><option value="<?= e($state) ?>"<?= ($old['customer_state'] ?? '') === $state ? ' selected' : '' ?>><?= e($state) ?></option><?php endforeach; ?></select><?php if (isset($errors['customer_state'])): ?><small class="field-error"><?= e($errors['customer_state']) ?></small><?php endif; ?></label>
                        <label>City or area <span class="required-mark">*</span><input name="customer_city" autocomplete="address-level2" maxlength="120" required value="<?= e($old['customer_city'] ?? '') ?>" aria-invalid="<?= isset($errors['customer_city']) ? 'true' : 'false' ?>"><?php if (isset($errors['customer_city'])): ?><small class="field-error"><?= e($errors['customer_city']) ?></small><?php endif; ?></label>
                        <label>Property type <span class="required-mark">*</span><select name="property_type" required aria-invalid="<?= isset($errors['property_type']) ? 'true' : 'false' ?>"><option value="">Choose one</option><?php foreach ($propertyLabels as $value => $label): ?><option value="<?= e($value) ?>"<?= ($old['property_type'] ?? '') === $value ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><?php if (isset($errors['property_type'])): ?><small class="field-error"><?= e($errors['property_type']) ?></small><?php endif; ?></label>
                        <label class="inquiry-field-wide">What would you like help with? <span class="required-mark">*</span><select name="enquiry_type" required aria-invalid="<?= isset($errors['enquiry_type']) ? 'true' : 'false' ?>"><option value="">Choose a topic</option><?php foreach ($inquiryTypes as $value => $label): ?><option value="<?= e($value) ?>"<?= ($old['enquiry_type'] ?? '') === $value ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><?php if (isset($errors['enquiry_type'])): ?><small class="field-error"><?= e($errors['enquiry_type']) ?></small><?php endif; ?></label>
                        <label class="inquiry-field-wide">Your requirements or questions <span class="required-mark">*</span><textarea name="customer_message" rows="5" maxlength="5000" required placeholder="For example, the appliances you use and how many hours of backup you need." aria-invalid="<?= isset($errors['customer_message']) ? 'true' : 'false' ?>"><?= e($old['customer_message'] ?? '') ?></textarea><?php if (isset($errors['customer_message'])): ?><small class="field-error"><?= e($errors['customer_message']) ?></small><?php endif; ?></label>
                    </div>
                    <button class="button button-yellow inquiry-submit" type="submit">Send enquiry</button>
                    <p class="inquiry-privacy-note">Your details are used by our team to respond to this enquiry.</p>
                </form>
            <?php endif; ?>
        </div>

        <aside class="inquiry-contact-card"><span class="eyebrow green">PREFER TO TALK?</span><h2>Our team can help you choose.</h2><p>Share your location, appliances and preferred backup hours to help us understand your needs.</p><a href="mailto:support@naijasolarshop.com">Email support@naijasolarshop.com</a><?php if (!empty($whatsappNumber)): ?><a href="<?= e('https://wa.me/' . $whatsappNumber) ?>" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a><?php endif; ?></aside>
    </div>
</section>
