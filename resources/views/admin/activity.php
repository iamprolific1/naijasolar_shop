<section class="admin-workspace" aria-labelledby="activity-title">
    <div class="admin-page-heading"><div><span class="eyebrow green">AUDIT TRAIL</span><h1 id="activity-title">Moderation activity</h1><p>Review the decisions made across customer feedback.</p></div><a class="admin-public-link" href="<?= e(url('/admin/reviews')) ?>">← Review queue</a></div>
    <?php if (!empty($filterNotice)): ?><p class="admin-alert error" role="status"><?= e($filterNotice) ?></p><?php endif; ?>
    <form class="admin-activity-filters" method="get" action="<?= e(url('/admin/activity')) ?>">
        <label>From date<input type="date" name="from" value="<?= e($activity['filters']['from']) ?>"></label>
        <label>To date<input type="date" name="to" value="<?= e($activity['filters']['to']) ?>"></label>
        <label>Action<select name="action"><option value="">All actions</option><?php foreach (['verify'=>'Verify','approve'=>'Approve','reject'=>'Reject','unverify'=>'Revoke verification','reopen'=>'Reopen'] as $actionValue => $actionLabel): ?><option value="<?= e($actionValue) ?>"<?= $activity['filters']['action'] === $actionValue ? ' selected' : '' ?>><?= e($actionLabel) ?></option><?php endforeach; ?></select></label>
        <label>Administrator<select name="admin_id"><option value="">All administrators</option><?php foreach ($administratorOptions as $option): ?><option value="<?= (int) $option['id'] ?>"<?= (int) $activity['filters']['admin_id'] === (int) $option['id'] ? ' selected' : '' ?>><?= e($option['display_name']) ?></option><?php endforeach; ?></select></label>
        <button type="submit">Filter activity</button>
        <?php if ($activity['filters']['from'] !== '' || $activity['filters']['to'] !== '' || $activity['filters']['action'] !== '' || $activity['filters']['admin_id'] > 0): ?><a href="<?= e(url('/admin/activity')) ?>">Clear</a><?php endif; ?>
    </form>

    <div class="admin-activity-summary"><h2>Audit events</h2><span><?= (int) $activity['total'] ?> result<?= (int) $activity['total'] === 1 ? '' : 's' ?></span></div>
    <?php if ($activity['events'] === []): ?><div class="admin-empty"><h2>No moderation events found</h2><p>Try widening the date range or clearing some filters.</p></div><?php else: ?>
        <ol class="admin-activity-list">
            <?php foreach ($activity['events'] as $event): ?>
                <li class="admin-activity-event">
                    <div class="admin-activity-event-heading"><div><span class="admin-activity-action action-<?= e($event['action']) ?>"><?= e(ucfirst($event['action'])) ?></span><strong><?= e($event['admin_name']) ?></strong><span>Review #<?= (int) $event['review_id'] ?> · <?= e($event['customer_name']) ?><?= $event['product_name'] ? ' · ' . e($event['product_name']) : '' ?></span></div><time datetime="<?= e(date(DATE_ATOM, strtotime((string) $event['created_at']))) ?>"><?= e(date('M j, Y · g:i a', strtotime((string) $event['created_at']))) ?></time></div>
                    <p>Publication: <strong><?= e($event['previous_publication_status']) ?></strong> → <strong><?= e($event['new_publication_status']) ?></strong><span aria-hidden="true"> · </span>Verification: <strong><?= e($event['previous_verification_status']) ?></strong> → <strong><?= e($event['new_verification_status']) ?></strong><?php if ($event['verification_method']): ?><span> · Method: <?= e(str_replace('_', ' ', (string) $event['verification_method'])) ?></span><?php endif; ?></p>
                    <?php if ($event['note']): ?><blockquote><?= nl2br(e($event['note'])) ?></blockquote><?php endif; ?>
                    <a class="admin-activity-review-link" href="<?= e(url('/admin/reviews?status=' . rawurlencode((string) $event['new_publication_status']))) ?>">Open review queue <span aria-hidden="true">→</span></a>
                </li>
            <?php endforeach; ?>
        </ol>
        <?php if ($activity['pages'] > 1): ?><nav class="admin-pagination" aria-label="Activity pages">
            <?php $baseFilters = array_filter(['from'=>$activity['filters']['from'] ?: null,'to'=>$activity['filters']['to'] ?: null,'action'=>$activity['filters']['action'] ?: null,'admin_id'=>$activity['filters']['admin_id'] ?: null]); ?>
            <?php if ($activity['page'] > 1): ?><a rel="prev" href="<?= e(url('/admin/activity?' . http_build_query($baseFilters + ['page' => $activity['page'] - 1]))) ?>">← Newer events</a><?php endif; ?><span>Page <?= (int) $activity['page'] ?> of <?= (int) $activity['pages'] ?></span><?php if ($activity['page'] < $activity['pages']): ?><a rel="next" href="<?= e(url('/admin/activity?' . http_build_query($baseFilters + ['page' => $activity['page'] + 1]))) ?>">Older events →</a><?php endif; ?>
        </nav><?php endif; ?>
    <?php endif; ?>
</section>
