<?php
$old=$formOld??[];$current=static fn(string $key,mixed $default='')=>$old[$key]??($product[$key]??$default);
$jsonText=static function(string $key)use($old,$product): string {if(isset($old[$key])&&is_string($old[$key]))return $old[$key];$value=$product[$key]??($key==='specifications'?new \stdClass():[]);return json_encode($value,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)?:'';};
$postUrl=$product?'/admin/products/'.rawurlencode($product['id']):'/admin/products';
$image=(string)($product['image_url']??'');$imageUrl=$image===''?'':(str_starts_with($image,'/')?url($image):$image);
?>
<section aria-labelledby="product-form-title">
    <div class="admin-page-heading"><div><span class="eyebrow green">STORE MANAGEMENT</span><h1 id="product-form-title"><?= $product?'Edit product':'Add new product' ?></h1><p>Product changes are saved to the catalogue used by the storefront.</p></div><a class="text-link" href="<?= e(url('/admin/products')) ?>">← Back to products</a></div>
    <?php if (!empty($error)): ?><p class="admin-alert error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form class="admin-product-form" method="post" action="<?= e(url($postUrl)) ?>" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <section class="admin-form-section"><h2>Product information</h2><p>Required fields are marked in the labels.</p><div class="admin-form-grid">
            <label>Product name *<input name="name" required maxlength="190" value="<?= e($current('name')) ?>"></label>
            <label>Product slug *<input name="slug" maxlength="120" value="<?= e($current('slug')) ?>" placeholder="elitepower-5-kva" aria-describedby="product-slug-help"><small id="product-slug-help">Used in product URLs; must be unique.</small></label>
            <label>Package series *<select name="brand" required><?php foreach($brands as $brand=>$tier): ?><option value="<?= e($brand) ?>"<?= $current('brand')===$brand?' selected':'' ?>><?= e($brand) ?></option><?php endforeach; ?></select></label>
            <label>Capacity / model *<div class="admin-inline-fields"><input name="capacity_value" type="number" min="0.01" step="0.01" required value="<?= e($current('capacity_value')) ?>"><select name="capacity_unit" required><?php foreach(['kVA','kW','W','Ah','kWh','Model'] as $unit): ?><option value="<?= e($unit) ?>"<?= $current('capacity_unit','kVA')===$unit?' selected':'' ?>><?= e($unit) ?></option><?php endforeach; ?></select></div></label>
            <label class="wide">Short description *<input name="summary" required maxlength="500" value="<?= e($current('summary')) ?>"></label>
            <label class="wide">Full description *<textarea name="description" required maxlength="12000" rows="5"><?= e($current('description')) ?></textarea></label>
            <label class="wide">Inverter model<input name="inverter_model" maxlength="255" value="<?= e($current('inverter_model')) ?>"></label>
        </div></section>
        <section class="admin-form-section"><h2>Technical details</h2><p>Enter valid JSON using the existing product data format. Leave array fields as [] when there are no entries.</p><div class="admin-form-grid">
            <?php foreach(['specifications'=>'Specifications JSON','included'=>'Included JSON array','powers'=>'What it can power JSON array','requirements'=>'Requirements JSON array','limitations'=>'Limitations JSON array'] as $key=>$label): ?><label class="wide"><?= e($label) ?><textarea class="json-field" name="<?= e($key) ?>" rows="6" spellcheck="false"><?= e($jsonText($key)) ?></textarea></label><?php endforeach; ?>
            <label>Monitoring<textarea name="monitoring" rows="3"><?= e($current('monitoring')) ?></textarea></label><label>Generator support<textarea name="generator_support" rows="3"><?= e($current('generator_support')) ?></textarea></label><label class="wide">Parallel expansion<textarea name="parallel_expansion" rows="3"><?= e($current('parallel_expansion')) ?></textarea></label>
        </div></section>
        <section class="admin-form-section"><h2>Price and product image</h2><p>Leave price blank when the customer must request a quote. Package-series details and specs are maintained in the same central product record.</p><div class="admin-form-grid">
            <label>Current listed price (NGN)<input type="number" name="price_ngn" min="0" step="1" value="<?= e($current('price_ngn')) ?>" placeholder="Blank = Price on request"></label>
            <label>Pricing status<select name="pricing_status"><?php foreach(['provided'=>'Provided business price','verified'=>'Verified market price','indicative'=>'Indicative researched price','price_on_request'=>'Price on request'] as $key=>$label): ?><option value="<?= e($key) ?>"<?= $current('pricing_status',$product?'provided':'price_on_request')===$key?' selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
            <label>Research date<input type="date" name="pricing_researched_at" max="<?= e(date('Y-m-d')) ?>" value="<?= e($current('pricing_researched_at')) ?>"></label>
            <label>Pricing sources JSON array<textarea class="json-field" name="pricing_sources" rows="4" spellcheck="false"><?= e($jsonText('pricing_sources')) ?></textarea><small>Example: ["https://source.example/price", "Supplier quotation · 20 Nov 2026"]</small></label>
            <label class="wide">Pricing assumptions / notes<textarea name="pricing_notes" rows="3" maxlength="2000"><?= e($current('pricing_notes')) ?></textarea></label>
            <label class="wide">Product image <?= $product?'(leave blank to keep current image)':'*' ?><input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-input data-preview-target="#admin-image-preview" <?= $product?'':'required' ?>><small>JPEG, PNG or WebP; maximum 5 MB.</small></label>
            <?php if($imageUrl!==''): ?><div class="wide"><img id="admin-image-preview" class="admin-image-preview" src="<?= e($imageUrl) ?>" alt="Current product image"></div><?php else: ?><div class="wide"><img id="admin-image-preview" class="admin-image-preview" alt="Selected product image preview" hidden></div><?php endif; ?>
        </div></section>
        <div class="admin-form-actions"><button class="button button-yellow" type="submit" data-loading-text="Saving product…"><?= $product?'Save changes':'Create product' ?></button><a class="button button-outline-dark" href="<?= e(url('/admin/products')) ?>">Cancel</a></div>
    </form>
</section>
