<?php $seriesImage=series_image((string)($package['tier']??''));$packageImage=$seriesImage??(string)($package['image_url']??'');$packageImageIsPlaceholder=$packageImage===''||str_contains($packageImage,'placehold.co');if($packageImageIsPlaceholder)$packageImage=url('/assets/image6-cop-DmjOFYnP.jpeg'); ?>
<article class="solar-package-card">
    <div class="solar-package-image">
        <img src="<?= e($packageImage) ?>" alt="<?= $packageImageIsPlaceholder?'Solar installation reference':e($package['name']) ?>" loading="lazy" width="640" height="480">
        <span class="solar-package-collection"><?= e($collection['name']) ?> Series</span>
    </div>
    <div class="solar-package-copy">
        <span class="solar-package-index"><?= e($package['brand']) ?> · <?= e(format_capacity($package['capacity_value'])) ?> <?= e($package['capacity_unit']) ?></span>
        <h3><a href="<?= e(url('/product/'.$package['slug'])) ?>"><?= e($package['name']) ?></a></h3>
        <p><?= e($package['summary']) ?></p>
        <?php if (!empty($showProductPrices)): ?><div class="solar-package-price"><span>PACKAGE PRICE</span><strong><?= $package['price_ngn']===null?'Price on request':'₦'.number_format((int)$package['price_ngn']) ?></strong></div><?php endif; ?>
        <div class="solar-package-actions">
            <a class="button button-yellow product-quote-action" href="<?= e(url('/inquiry?product=' . rawurlencode($package['slug']))) ?>" data-quote-trigger data-quote-product="<?= e($package['slug']) ?>" data-quote-endpoint="<?= e(url('/quote/whatsapp')) ?>" data-product-show-price="<?= !empty($showProductPrices) ? '1' : '0' ?>" data-product-name="<?= e($package['name']) ?>" data-product-brand="<?= e($package['brand']) ?>" data-product-capacity="<?= e(format_capacity($package['capacity_value']) . ' ' . $package['capacity_unit']) ?>"<?= !empty($showProductPrices) ? ' data-product-price="' . e($package['price_ngn'] === null ? 'Price on request' : '₦' . number_format((int) $package['price_ngn'])) . '"' : '' ?> data-product-image="<?= e($packageImage) ?>">Request a Quote</a>
            <a class="button button-outline-dark product-advisor-action" href="<?= e(url('/inquiry?product=' . rawurlencode($package['slug']))) ?>">Request customize design</a>
            <a class="text-link product-details-action" href="<?= e(url('/product/'.$package['slug'])) ?>">View details <span aria-hidden="true">→</span></a>
        </div>
    </div>
</article>
