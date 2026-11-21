<?php $reviews = $reviewPage['reviews'] ?? []; $reviewCount = (int) ($reviewPage['count'] ?? 0); $filteredCount = (int) ($reviewPage['filteredCount'] ?? $reviewCount); $filters = $reviewPage['filters'] ?? ['rating' => 0, 'product' => '']; $hasFilters = (int) $filters['rating'] > 0 || (string) $filters['product'] !== ''; ?>
<section class="public-reviews-page" aria-labelledby="public-reviews-title">
    <div class="public-reviews-shell">
        <a class="reviews-breadcrumb" href="<?= e(url('/')) ?>">← Back to home</a>
        <header class="public-reviews-heading">
            <div>
                <span class="eyebrow stories-eyebrow"><span aria-hidden="true"></span>REAL CUSTOMER EXPERIENCES</span>
                <h1 id="public-reviews-title">Stories from the switch to solar.</h1>
                <p>Every review shown here has been checked by our team and approved by the customer for public display.</p>
            </div>
            <?php if ($reviewCount > 0): ?>
                <?php $overallReviewStars = (int) round((float) $reviewPage['average']); ?>
                <aside class="public-reviews-summary" aria-label="Verified customer rating summary">
                    <span>OVERALL VERIFIED CUSTOMER RATING</span>
                    <strong><?= e(number_format((float) $reviewPage['average'], 1)) ?><small>/5</small></strong>
                    <div class="public-review-stars" role="img" aria-label="Average rating <?= e(number_format((float) $reviewPage['average'], 1)) ?> out of 5 stars"><?= str_repeat('★', $overallReviewStars) ?><span aria-hidden="true"><?= str_repeat('☆', 5 - $overallReviewStars) ?></span></div>
                    <small>From <?= $reviewCount ?> verified <?= $reviewCount === 1 ? 'review' : 'reviews' ?></small>
                </aside>
            <?php endif; ?>
        </header>

        <form class="public-review-filters" method="get" action="<?= e(url('/reviews')) ?>" aria-label="Filter customer reviews">
            <label for="review-filter-rating">Rating <select id="review-filter-rating" name="rating"><option value="">All ratings</option><?php for ($ratingOption = 5; $ratingOption >= 1; $ratingOption--): ?><option value="<?= $ratingOption ?>"<?= (int) $filters['rating'] === $ratingOption ? ' selected' : '' ?>><?= $ratingOption ?> star<?= $ratingOption === 1 ? '' : 's' ?></option><?php endfor; ?></select></label>
            <label for="review-filter-product">Product <select id="review-filter-product" name="product"><option value="">All products</option><?php foreach (($reviewProducts ?? []) as $reviewProduct): ?><option value="<?= e($reviewProduct['id']) ?>"<?= (string) $filters['product'] === (string) $reviewProduct['id'] ? ' selected' : '' ?>><?= e($reviewProduct['name']) ?></option><?php endforeach; ?></select></label>
            <button type="submit">Apply filters</button><?php if ($hasFilters): ?><a href="<?= e(url('/reviews')) ?>">Clear filters</a><?php endif; ?>
        </form>
        <div class="public-reviews-list-heading"><h2>Customer reviews</h2><?php if ($reviewCount > 0): ?><span><?= $filteredCount ?> shown · <?= $reviewCount ?> total verified</span><?php endif; ?></div>
        <?php if ($reviews === []): ?>
            <div class="public-reviews-empty"><span aria-hidden="true">“</span><div><?php if ($hasFilters && $reviewCount > 0): ?><h2>No reviews match these filters.</h2><p>Try another rating or product to see more customer experiences.</p><a class="button button-dark" href="<?= e(url('/reviews')) ?>">Clear filters</a><?php else: ?><h2>The first story is still being written.</h2><p>We publish customer feedback only after authenticity is verified and the customer has agreed to public display.</p><a class="button button-dark" href="<?= e(url('/reviews/new')) ?>">Share your experience <span aria-hidden="true">→</span></a><?php endif; ?></div></div>
        <?php else: ?>
            <div class="public-reviews-list">
                <?php foreach ($reviews as $review): ?>
                    <article class="public-review-card">
                        <aside class="public-review-byline">
                            <span class="public-review-stars" role="img" aria-label="Rated <?= (int) $review['rating'] ?> out of 5 stars"><?= str_repeat('★', (int) $review['rating']) ?><span aria-hidden="true"><?= str_repeat('☆', 5 - (int) $review['rating']) ?></span></span>
                            <strong><?= e($review['customer_name']) ?></strong>
                            <?php if (!empty($review['product_name'])): ?><span><?= e($review['product_name']) ?></span><?php else: ?><span>NaijaSolarShop customer</span><?php endif; ?>
                            <time datetime="<?= e(date(DATE_ATOM, strtotime((string) $review['created_at']))) ?>"><?= e(date('M j, Y', strtotime((string) $review['created_at']))) ?></time>
                        </aside>
                        <div class="public-review-copy">
                            <?php if (!empty($review['title'])): ?><h3><?= e($review['title']) ?></h3><?php endif; ?>
                            <blockquote><?= nl2br(e($review['comment'])) ?></blockquote>
                            <span class="public-review-verified">✓ Verified and approved</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if ($reviewPage['pages'] > 1): ?>
                <nav class="public-reviews-pagination" aria-label="Customer review pages">
                    <?php $previousQuery = http_build_query(array_filter(['page' => $reviewPage['page'] - 1, 'rating' => $filters['rating'] ?: null, 'product' => $filters['product'] ?: null])); $nextQuery = http_build_query(array_filter(['page' => $reviewPage['page'] + 1, 'rating' => $filters['rating'] ?: null, 'product' => $filters['product'] ?: null])); ?>
                    <?php if ($reviewPage['page'] > 1): ?><a rel="prev" href="<?= e(url('/reviews?' . $previousQuery)) ?>">← Newer reviews</a><?php else: ?><span></span><?php endif; ?>
                    <span>Page <?= (int) $reviewPage['page'] ?> of <?= (int) $reviewPage['pages'] ?></span>
                    <?php if ($reviewPage['page'] < $reviewPage['pages']): ?><a rel="next" href="<?= e(url('/reviews?' . $nextQuery)) ?>">Older reviews →</a><?php else: ?><span></span><?php endif; ?>
                </nav>
            <?php endif; ?>
            <a class="public-review-share" href="<?= e(url('/reviews/new')) ?>">Share your experience <span aria-hidden="true">→</span></a>
        <?php endif; ?>
    </div>
</section>
