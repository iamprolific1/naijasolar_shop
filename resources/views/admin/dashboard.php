<section class="admin-dashboard" aria-labelledby="dashboard-title">
    <div class="admin-page-heading"><div><span class="eyebrow green">OPERATIONS OVERVIEW</span><h1 id="dashboard-title">Dashboard</h1><p>A current view of your catalogue and customer follow-up.</p></div><a class="button button-yellow" href="<?= e(url('/admin/products/create')) ?>">Add new product</a></div>
    <div class="admin-dashboard-grid">
        <article class="admin-metric-card"><span>Active products</span><strong><?= number_format((int)$metrics['active_products']) ?></strong></article>
        <article class="admin-metric-card"><span>Total enquiries</span><strong><?= number_format((int)$metrics['inquiries']) ?></strong></article>
        <article class="admin-metric-card"><span>New enquiries</span><strong><?= number_format((int)$metrics['new_inquiries']) ?></strong></article>
        <article class="admin-metric-card"><span>Verified approved reviews</span><strong><?= number_format((int)$metrics['approved_reviews']) ?></strong></article>
        <article class="admin-metric-card"><span>Active newsletter subscribers</span><strong><?= number_format((int)$metrics['active_subscribers']) ?></strong></article>
    </div>
    <div class="admin-dashboard-columns">
        <section class="admin-dashboard-panel"><h2>Recent customer enquiries</h2><?php if (!$recentInquiries): ?><p class="admin-empty-inline">No customer enquiries have been submitted yet.</p><?php else: ?><div class="admin-dashboard-list"><?php foreach($recentInquiries as $item): ?><a href="<?= e(url('/admin/inquiries')) ?>"><span><strong><?= e($item['customer_name']) ?></strong><small><?= e($item['product_name_snapshot']?:'General enquiry') ?> · <?= e($item['customer_city']) ?></small></span><small><?= e(date('M j, Y',strtotime((string)$item['created_at']))) ?></small></a><?php endforeach; ?></div><?php endif; ?><a class="admin-dashboard-link" href="<?= e(url('/admin/inquiries')) ?>">Open enquiry queue →</a></section>
        <section class="admin-dashboard-panel"><h2>Recently added products</h2><?php if (!$recentProducts): ?><p class="admin-empty-inline">No products are in the catalogue yet.</p><?php else: ?><div class="admin-dashboard-list"><?php foreach($recentProducts as $item): ?><div><span><strong><?= e($item['name']) ?></strong><small><?= e($item['brand']) ?> · <?= e($item['capacity_value']) ?> <?= e($item['capacity_unit']) ?></small></span><small><?= $item['price_ngn']===null?'Price on request':'₦'.number_format((int)$item['price_ngn']) ?></small></div><?php endforeach; ?></div><?php endif; ?><a class="admin-dashboard-link" href="<?= e(url('/admin/products')) ?>">Manage products →</a></section>
    </div>
</section>
