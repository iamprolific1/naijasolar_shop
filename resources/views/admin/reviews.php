<section class="admin-workspace" aria-labelledby="reviews-title">
    <div class="admin-page-heading"><div><span class="eyebrow green">CUSTOMER FEEDBACK</span><h1 id="reviews-title">Review moderation</h1><p>Check authenticity before approving a review for publication.</p></div><a class="admin-public-link" href="<?= e(url('/')) ?>">View storefront ↗</a></div>
    <?php if (!empty($notice)): ?><p class="admin-alert success" role="status"><?= e($notice) ?></p><?php endif; ?>
    <?php if (!empty($error)): ?><p class="admin-alert error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <nav class="review-filters" aria-label="Filter reviews">
        <?php foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All reviews'] as $key => $label): ?><a class="<?= $queue['status'] === $key ? 'active' : '' ?>" href="<?= e(url('/admin/reviews?status=' . $key)) ?>"<?= $queue['status'] === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a><?php endforeach; ?>
        <span><?= (int) $queue['total'] ?> review<?= (int) $queue['total'] === 1 ? '' : 's' ?></span>
    </nav>
    <?php if ($queue['reviews'] === []): ?><div class="admin-empty"><h2>No reviews in this view</h2><p>New customer feedback appears here for moderation.</p></div><?php endif; ?>
    <div class="admin-review-list">
    <?php foreach ($queue['reviews'] as $review): ?>
        <article class="admin-review-card">
            <header class="admin-review-header"><div><span class="admin-review-id">Review #<?= (int) $review['id'] ?></span><span class="admin-date"><?= e(date('M j, Y · g:i a', strtotime((string) $review['created_at']))) ?></span></div><div class="admin-statuses"><span class="status status-<?= e($review['publication_status']) ?>"><?= e(ucfirst($review['publication_status'])) ?></span><span class="status status-<?= e($review['verification_status']) ?>"><?= e(ucfirst($review['verification_status'])) ?></span></div></header>
            <div class="admin-review-meta"><strong><?= e($review['customer_name']) ?></strong><span><?= e($review['customer_email'] ?: 'No email supplied') ?></span><span><?= (int) $review['rating'] ?>/5 stars</span><span><?= $review['publication_consent_at'] ? 'Publication consent recorded' : 'Publication consent missing' ?></span><?php if ($review['product_name']): ?><span><?= e($review['product_name']) ?> · <?= e($review['product_brand']) ?></span><?php endif; ?><?php if ($review['order_reference_submitted']): ?><span>Submitted order reference: <?= e($review['order_reference_submitted']) ?></span><?php endif; ?></div>
            <?php if ($review['title']): ?><h2 class="admin-review-title"><?= e($review['title']) ?></h2><?php endif; ?><p class="admin-review-comment"><?= nl2br(e($review['comment'])) ?></p>
            <?php if ($review['verification_status'] === 'verified'): ?><p class="admin-verification-info">Checked by <?= e($review['verified_by_name'] ?? 'admin') ?> via <?= e(str_replace('_', ' ', (string) $review['verification_method'])) ?> on <?= e(date('M j, Y', strtotime((string) $review['verified_at']))) ?>.</p><?php endif; ?>
            <?php if ($review['admin_notes']): ?><details class="admin-existing-note"><summary>Previous moderation note</summary><p><?= nl2br(e($review['admin_notes'])) ?></p></details><?php endif; ?>
            <?php $history = $queue['history'][(int) $review['id']] ?? []; ?>
            <details class="admin-moderation-history"><summary>Moderation history (<?= count($history) ?>)</summary>
                <?php if ($history === []): ?><p class="admin-history-empty">No moderation actions have been recorded.</p><?php else: ?><ol><?php foreach ($history as $event): ?><li><div class="admin-history-heading"><strong><?= e($event['admin_name']) ?> · <?= e(ucfirst($event['action'])) ?></strong><time datetime="<?= e(date(DATE_ATOM, strtotime((string) $event['created_at']))) ?>"><?= e(date('M j, Y · g:i a', strtotime((string) $event['created_at']))) ?></time></div><p>Publication: <?= e($event['previous_publication_status']) ?> → <?= e($event['new_publication_status']) ?> · Verification: <?= e($event['previous_verification_status']) ?> → <?= e($event['new_verification_status']) ?><?php if ($event['verification_method']): ?> · Method: <?= e(str_replace('_', ' ', (string) $event['verification_method'])) ?><?php endif; ?></p><?php if ($event['note']): ?><blockquote><?= nl2br(e($event['note'])) ?></blockquote><?php endif; ?></li><?php endforeach; ?></ol><?php endif; ?>
            </details>
            <form method="post" action="<?= e(url('/admin/reviews/' . (int) $review['id'] . '/moderate')) ?>" class="admin-moderation-form">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <label class="admin-note-field"><span>Internal note <small>(private)</small></span><textarea name="note" rows="2" maxlength="2000" placeholder="Evidence checked or moderation rationale"></textarea></label>
                <div class="admin-action-row">
                    <?php if ($review['publication_status'] === 'pending' && $review['verification_status'] === 'unverified'): ?><label class="admin-method-field"><span>Verification method</span><select name="verification_method"><option value="">Choose method</option><option value="order_reference">Order reference</option><option value="installation_record">Installation record</option><option value="customer_follow_up">Customer follow-up</option><option value="other">Other documented evidence</option></select></label><button class="admin-action verify" name="action" value="verify">Verify authenticity</button><?php endif; ?>
                    <?php if ($review['publication_status'] === 'pending' && $review['verification_status'] === 'verified'): ?><button class="admin-action approve" name="action" value="approve">Approve for publication</button><?php endif; ?>
                    <?php if ($review['publication_status'] !== 'rejected'): ?><button class="admin-action reject" name="action" value="reject">Reject</button><?php endif; ?>
                    <?php if ($review['publication_status'] === 'rejected'): ?><button class="admin-action" name="action" value="reopen">Reopen</button><?php endif; ?>
                    <?php if ($review['verification_status'] === 'verified'): ?><button class="admin-action" name="action" value="unverify">Revoke verification</button><?php endif; ?>
                </div>
            </form>
        </article>
    <?php endforeach; ?>
    </div>
    <?php if ($queue['pages'] > 1): ?><nav class="admin-pagination" aria-label="Review pages"><?php if ($queue['page'] > 1): ?><a href="<?= e(url('/admin/reviews?status=' . $queue['status'] . '&page=' . ($queue['page'] - 1))) ?>">← Newer</a><?php endif; ?><span>Page <?= (int) $queue['page'] ?> of <?= (int) $queue['pages'] ?></span><?php if ($queue['page'] < $queue['pages']): ?><a href="<?= e(url('/admin/reviews?status=' . $queue['status'] . '&page=' . ($queue['page'] + 1))) ?>">Older →</a><?php endif; ?></nav><?php endif; ?>
</section>
