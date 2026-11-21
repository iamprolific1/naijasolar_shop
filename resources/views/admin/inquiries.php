<section class="admin-inquiry-workspace" aria-labelledby="inquiries-title">
    <div class="admin-page-heading"><div><span class="eyebrow green">SALES FOLLOW-UP</span><h1 id="inquiries-title">Customer enquiries</h1><p>Review package questions and follow up with each customer.</p></div><span class="admin-inquiry-total"><?= (int) $queue['total'] ?> entr<?= (int) $queue['total'] === 1 ? 'y' : 'ies' ?></span></div>
    <?php if (!empty($notice)): ?><p class="admin-alert success" role="status"><?= e($notice) ?></p><?php endif; ?>
    <?php if (!empty($error)): ?><p class="admin-alert error" role="alert"><?= e($error) ?></p><?php endif; ?>

    <nav class="admin-inquiry-filters" aria-label="Filter enquiries">
        <?php $filterLabels = ['all' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'in_discussion' => 'In Discussion', 'quoted' => 'Quoted', 'converted' => 'Converted', 'closed' => 'Closed']; ?>
        <?php foreach ($filterLabels as $value => $label): ?><a href="<?= e(url('/admin/inquiries?status=' . rawurlencode($value))) ?>"<?= $queue['status'] === $value ? ' aria-current="page"' : '' ?>><?= e($label) ?></a><?php endforeach; ?>
    </nav>

    <?php if ($queue['items'] === []): ?>
        <div class="admin-inquiry-empty"><h2>No enquiries here yet</h2><p>New product and general enquiries will appear here.</p></div>
    <?php else: ?>
        <div class="admin-inquiry-list">
            <?php foreach ($queue['items'] as $inquiry): ?>
                <article class="admin-inquiry-card">
                    <header class="admin-inquiry-card-head"><div><span class="admin-inquiry-reference"><?= e($inquiry['inquiry_reference']) ?></span><time datetime="<?= e(date(DATE_ATOM, strtotime((string) $inquiry['created_at']))) ?>"><?= e(date('M j, Y · g:i a', strtotime((string) $inquiry['created_at']))) ?></time></div><span class="admin-inquiry-status status-<?= e($inquiry['enquiry_status']) ?>"><?= e(ucwords(str_replace('_', ' ', $inquiry['enquiry_status']))) ?></span></header>
                    <div class="admin-inquiry-customer"><div><span class="admin-inquiry-label">CUSTOMER</span><strong><?= e($inquiry['customer_name']) ?></strong></div><a href="tel:<?= e(preg_replace('/[^+0-9]/', '', (string) $inquiry['customer_phone'])) ?>"><?= e($inquiry['customer_phone']) ?></a><?php if (!empty($inquiry['customer_email'])): ?><a href="mailto:<?= e($inquiry['customer_email']) ?>"><?= e($inquiry['customer_email']) ?></a><?php endif; ?><span><?= e($inquiry['customer_city']) ?>, <?= e($inquiry['customer_state']) ?> · <?= e(ucfirst($inquiry['property_type'])) ?></span></div>
                    <div class="admin-inquiry-product"><span class="admin-inquiry-label">SELECTED SOLAR PACKAGE</span><?php if (!empty($inquiry['product_name_snapshot'])): ?><strong><?= e($inquiry['product_name_snapshot']) ?></strong><span><?= e($inquiry['product_brand_snapshot']) ?> · <?= e($inquiry['product_capacity_value_snapshot']) ?> <?= e($inquiry['product_capacity_unit_snapshot']) ?></span><?php else: ?><strong>General enquiry</strong><?php endif; ?></div>
                    <p class="admin-inquiry-topic"><span class="admin-inquiry-label">TOPIC</span><?= e(ucfirst(str_replace('_', ' ', $inquiry['enquiry_type']))) ?></p>
                    <div class="admin-inquiry-message"><span class="admin-inquiry-label">CUSTOMER MESSAGE</span><p><?= nl2br(e($inquiry['customer_message'])) ?></p></div>
                    <form class="admin-inquiry-status-form" method="post" action="<?= e(url('/admin/inquiries/' . (int) $inquiry['id'] . '/status')) ?>">
                        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                        <label for="inquiry-status-<?= (int) $inquiry['id'] ?>">Enquiry status</label>
                        <select id="inquiry-status-<?= (int) $inquiry['id'] ?>" name="status"><?php foreach ($statuses as $status): ?><option value="<?= e($status) ?>"<?= $inquiry['enquiry_status'] === $status ? ' selected' : '' ?>><?= e(ucwords(str_replace('_', ' ', $status))) ?></option><?php endforeach; ?></select>
                        <button class="admin-action" type="submit">Update status</button>
                        <?php if (!empty($inquiry['updated_by_name'])): ?><small>Last updated by <?= e($inquiry['updated_by_name']) ?></small><?php endif; ?>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ($queue['pages'] > 1): ?><nav class="admin-pagination" aria-label="Enquiry pages"><?php if ($queue['page'] > 1): ?><a href="<?= e(url('/admin/inquiries?status=' . rawurlencode($queue['status']) . '&page=' . ($queue['page'] - 1))) ?>">← Previous</a><?php endif; ?><span>Page <?= (int) $queue['page'] ?> of <?= (int) $queue['pages'] ?></span><?php if ($queue['page'] < $queue['pages']): ?><a href="<?= e(url('/admin/inquiries?status=' . rawurlencode($queue['status']) . '&page=' . ($queue['page'] + 1))) ?>">Next →</a><?php endif; ?></nav><?php endif; ?>
    <?php endif; ?>
</section>
