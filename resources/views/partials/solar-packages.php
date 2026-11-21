<section class="solar-packages" aria-labelledby="solar-packages-heading">
    <div class="solar-packages-shell">
        <header class="solar-packages-header">
            <div class="solar-packages-intro">
                <span class="eyebrow green solar-packages-eyebrow"><span aria-hidden="true"></span>PACKAGE COLLECTIONS</span>
                <h2 id="solar-packages-heading">Premium Solar Packages</h2>
                <p>Choose from curated systems across our top brands. Every package is engineered for Nigerian energy realities and delivered installation-ready.</p>
            </div>
            <div class="solar-package-tabs-wrap">
                <span class="solar-package-tabs-label">Explore collections</span>
                <div class="solar-package-tabs" role="tablist" aria-label="Solar package collections">
                    <?php $isFirstCollection = true; foreach ($packageCollections as $collectionId => $collection): ?>
                        <button class="solar-package-tab" id="package-tab-<?= e($collectionId) ?>" type="button" role="tab" aria-controls="package-panel-<?= e($collectionId) ?>" aria-selected="<?= $isFirstCollection ? 'true' : 'false' ?>" tabindex="<?= $isFirstCollection ? '0' : '-1' ?>">
                            <span><?= e($collection['name']) ?></span><span class="solar-package-tab-count" aria-label="3 packages">03</span>
                        </button>
                    <?php $isFirstCollection = false; endforeach; ?>
                </div>
            </div>
        </header>

        <?php $isFirstCollection = true; foreach ($packageCollections as $collectionId => $collection): ?>
            <div class="solar-package-panel" id="package-panel-<?= e($collectionId) ?>" role="tabpanel" aria-labelledby="package-tab-<?= e($collectionId) ?>" tabindex="0"<?= $isFirstCollection ? '' : ' hidden' ?>>
                <div class="solar-package-grid">
                    <?php foreach ($collection['products'] as $package): ?>
                        <?php require BASE_PATH . '/resources/views/partials/solar-package-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php $isFirstCollection = false; endforeach; ?>

        <div class="solar-packages-footer">
            <a class="solar-catalog-link" href="<?= e(url('/shop')) ?>">Browse Product Catalog <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>
<script src="<?= e(url('/assets/package-tabs.js')) ?>" defer></script>
