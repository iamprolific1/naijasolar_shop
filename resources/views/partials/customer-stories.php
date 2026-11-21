<?php $stories = is_array($testimonials ?? null) ? $testimonials : ['count' => 0, 'average' => null, 'items' => []]; ?>
<section class="customer-stories" aria-labelledby="customer-stories-title">
    <div class="customer-stories-shell">
        <header class="stories-heading">
            <div>
                <span class="eyebrow stories-eyebrow"><span aria-hidden="true"></span>FROM THE COMMUNITY</span>
                <h2 id="customer-stories-title">Real experiences.<br><span>Reliable power.</span></h2>
                <p>Hear from customers whose solar systems were reviewed and verified by our team.</p>
            </div>
            <?php if ($stories['count'] > 0): ?>
                <?php $overallStoryStars = (int) round((float) $stories['average']); ?>
                <aside class="stories-proof" aria-label="Verified customer review summary">
                    <span class="stories-proof-label">VERIFIED CUSTOMER RATING</span>
                    <strong><?= e(number_format((float) $stories['average'], 1)) ?><span>/5</span></strong>
                    <div class="stories-stars" role="img" aria-label="Average rating <?= e(number_format((float) $stories['average'], 1)) ?> out of 5 stars"><span aria-hidden="true"><?= str_repeat('★', $overallStoryStars) ?><span class="story-unfilled"><?= str_repeat('☆', 5 - $overallStoryStars) ?></span></span></div>
                    <span class="stories-proof-count">Based on <?= (int) $stories['count'] ?> verified <?= (int) $stories['count'] === 1 ? 'story' : 'stories' ?></span>
                </aside>
            <?php endif; ?>
        </header>

        <?php if ($stories['items'] !== []): ?>
            <div class="stories-grid">
                <?php foreach ($stories['items'] as $index => $story): ?>
                    <article class="story-card<?= $index === 0 ? ' story-featured' : '' ?>">
                        <div class="story-card-top">
                            <span class="story-quote-mark" aria-hidden="true">“</span>
                            <div class="story-rating" role="img" aria-label="Rated <?= (int) $story['rating'] ?> out of 5 stars"><span aria-hidden="true"><?= str_repeat('★', (int) $story['rating']) ?><span class="story-unfilled"><?= str_repeat('☆', 5 - (int) $story['rating']) ?></span></span></div>
                        </div>
                        <?php if (!empty($story['title'])): ?><h3><?= e($story['title']) ?></h3><?php endif; ?>
                        <blockquote><?= nl2br(e($story['comment'])) ?></blockquote>
                        <?php $customerInitial = function_exists('mb_substr') ? mb_substr((string) $story['customer_name'], 0, 1, 'UTF-8') : substr((string) $story['customer_name'], 0, 1); ?>
                        <footer class="story-attribution"><span class="story-avatar" aria-hidden="true"><?= e(strtoupper($customerInitial)) ?></span><span><strong><?= e($story['customer_name']) ?></strong><?php if (!empty($story['product_name'])): ?><small><?= e($story['product_name']) ?></small><?php else: ?><small>Verified NaijaSolarShop customer</small><?php endif; ?></span></footer>
                    </article>
                <?php endforeach; ?>
            </div>
            <a class="stories-share-link" href="<?= e(url('/reviews/new')) ?>">Share your experience <span aria-hidden="true">→</span></a>
        <?php else: ?>
            <div class="stories-empty">
                <div class="stories-empty-mark" aria-hidden="true">“</div>
                <div><span class="stories-empty-label">THE FIRST STORY IS STILL BEING WRITTEN</span><p>We publish customer feedback only after the review has been verified and approved.</p></div>
                <a href="<?= e(url('/reviews/new')) ?>">Share your experience <span aria-hidden="true">→</span></a>
            </div>
        <?php endif; ?>
    </div>
</section>
