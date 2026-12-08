<?php $seriesImage=series_image((string)($product['tier']??''));$cardImage=$seriesImage??(string)($product['image_url']??'');$cardImageIsPlaceholder=$cardImage===''||str_contains($cardImage,'placehold.co');if($cardImageIsPlaceholder)$cardImage=url('/assets/image6-cop-DmjOFYnP.jpeg'); ?>
<article class="product-card">
  <a href="<?= e(url('/product/' . rawurlencode($product['slug'] ?? $product['id']))) ?>" class="product-picture">
    <img src="<?= e($cardImage) ?>" alt="<?= e($product['_card_image_alt'] ?? ($cardImageIsPlaceholder?'Solar installation reference':($product['name'] ?? 'Solar system'))) ?>" loading="lazy" width="600" height="450">
    <span class="tag"><?= e($product['tier'] ?? '') ?> · <?= e($product['brand'] ?? '') ?></span>
  </a>
  <div class="product-copy">
    <div class="meta"><?= e(format_capacity($product['capacity_value'] ?? '')) ?> <?= e($product['capacity_unit'] ?? '') ?></div>
    <h3><a href="<?= e(url('/product/' . rawurlencode($product['slug'] ?? $product['id']))) ?>"><?= e($product['name'] ?? 'Solar package') ?></a></h3>
    <p><?= e($product['summary'] ?? '') ?></p>
    <?php if (!empty($showProductPrices)): ?><div class="product-price-lockup"><span>PACKAGE PRICE</span><strong><?= ($product['price_ngn'] ?? null) === null ? 'Price on request' : '₦' . number_format((int)$product['price_ngn']) ?></strong></div><?php endif; ?>
    <div class="product-card-actions">
      <a class="button button-yellow product-quote-action" href="<?= e(url('/inquiry?product=' . rawurlencode($product['slug'] ?? $product['id']))) ?>" data-quote-trigger data-quote-product="<?= e($product['slug'] ?? $product['id']) ?>" data-quote-endpoint="<?= e(url('/quote/whatsapp')) ?>" data-product-show-price="<?= !empty($showProductPrices) ? '1' : '0' ?>" data-product-name="<?= e($product['name'] ?? 'Solar package') ?>" data-product-brand="<?= e($product['brand'] ?? '') ?>" data-product-capacity="<?= e(format_capacity($product['capacity_value'] ?? '') . ' ' . ($product['capacity_unit'] ?? '')) ?>"<?= !empty($showProductPrices) ? ' data-product-price="' . e(($product['price_ngn'] ?? null) === null ? 'Price on request' : '₦' . number_format((int) $product['price_ngn'])) . '"' : '' ?> data-product-image="<?= e($cardImage) ?>">Request a Quote</a>
      <a class="button button-outline-dark product-advisor-action" href="<?= e(url('/inquiry?product=' . rawurlencode($product['slug'] ?? $product['id']))) ?>">Request customize design</a>
      <a class="text-link product-details-action" href="<?= e(url('/product/' . rawurlencode($product['slug'] ?? $product['id']))) ?>">View details <span aria-hidden="true">→</span></a>
    </div>
  </div>
</article>
