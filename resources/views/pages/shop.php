<?php
$title='Explore Our Solar Collection';
$from=$totalProducts? (($currentPage-1)*$perPage+1):0;
$to=min($currentPage*$perPage,$totalProducts);
$queryArgs=array_filter($filters,static fn($v)=>$v!=='');
$pageItems=[];for($n=1;$n<=$totalPages;$n++){if($n===1||$n===$totalPages||abs($n-$currentPage)<=1)$pageItems[]=$n;}
?>
<section class="section page-section shop-page">
 <header class="shop-intro"><span class="eyebrow green">OUR SOLAR SYSTEMS</span><h1>Explore Our Solar Collection</h1><p class="lead">Discover trusted solar equipment from leading brands, carefully selected to power homes and businesses across Nigeria.</p></header>
 <form class="catalog-tools" method="get" action="<?= e(url('/shop')) ?>" id="catalog-form">
  <label class="catalog-search"><span class="sr-only">Search products</span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search solar products, brands or capacity..." autocomplete="off"><button type="button" class="search-clear" aria-label="Clear search"<?= $filters['q']===''?' hidden':'' ?>>×</button></label>
  <div class="catalog-selects">
   <label>Collection<select name="tier"><option value="">All collections</option><?php foreach(['Elite','Prime','Core'] as $tier): ?><option value="<?= e($tier) ?>"<?= $filters['tier']===$tier?' selected':'' ?>><?= e($tier) ?></option><?php endforeach; ?></select></label>
   <label>Brand<select name="brand"><option value="">All brands</option><?php foreach(['Deye','Growatt','Felicity'] as $brand): ?><option value="<?= e($brand) ?>"<?= $filters['brand']===$brand?' selected':'' ?>><?= e($brand) ?></option><?php endforeach; ?></select></label>
   <label>Capacity<select name="capacity"><option value="">All capacities</option><?php foreach($capacities as $capacity): ?><option value="<?= e($capacity) ?>"<?= $filters['capacity']===$capacity?' selected':'' ?>><?= e($capacity) ?> kVA</option><?php endforeach; ?></select></label>
  </div>
  <div class="catalog-filter-footer"><div class="active-filters" aria-label="Active filters">
   <?php foreach(['q'=>'Search','tier'=>'Collection','brand'=>'Brand','capacity'=>'Capacity'] as $key=>$label): if($filters[$key]!==''): $clear=$queryArgs;unset($clear[$key]); ?><a class="filter-chip" href="<?= e(url('/shop'.($clear?'?'.http_build_query($clear):''))) ?>"><?= e($label) ?>: <?= e($filters[$key]) ?><span aria-hidden="true">×</span></a><?php endif; endforeach; ?>
  </div><?php if($queryArgs): ?><a class="catalog-reset" href="<?= e(url('/shop')) ?>">Reset filters</a><?php endif; ?></div>
 </form>
 <div class="catalog-results-head"><p aria-live="polite">Showing <strong><?= $from ?>–<?= $to ?></strong> of <strong><?= $totalProducts ?></strong> products</p><span>Pricing confirmed on request where not yet published.</span></div>
 <?php if(!$products): ?><div class="empty catalog-empty"><h2>No matching solar packages</h2><p>Try another product, brand or capacity.</p><a class="button button-yellow" href="<?= e(url('/shop')) ?>">Clear all filters</a></div>
 <?php else: ?><div class="product-grid catalog-grid"><?php foreach($products as $product) require BASE_PATH.'/resources/views/partials/product-card.php'; ?></div><?php endif; ?>
 <?php if($totalPages>1): ?><nav class="catalog-pagination" aria-label="Product pages">
  <?php $prev=$queryArgs;$prev['page']=max(1,$currentPage-1);$next=$queryArgs;$next['page']=min($totalPages,$currentPage+1); ?>
  <a class="page-direction<?= $currentPage===1?' is-disabled':'' ?>" href="<?= $currentPage===1?'#':e(url('/shop?'.http_build_query($prev))) ?>"<?= $currentPage===1?' aria-disabled="true" tabindex="-1"':'' ?>>← <span>Previous</span></a>
  <?php $last=0;foreach($pageItems as $n):if($last&&$n>$last+1): ?><span class="page-ellipsis" aria-hidden="true">…</span><?php endif;$args=$queryArgs;$args['page']=$n; ?><a class="page-number" href="<?= e(url('/shop?'.http_build_query($args))) ?>"<?= $n===$currentPage?' aria-current="page"':'' ?>><?= $n ?></a><?php $last=$n;endforeach; ?>
  <a class="page-direction<?= $currentPage===$totalPages?' is-disabled':'' ?>" href="<?= $currentPage===$totalPages?'#':e(url('/shop?'.http_build_query($next))) ?>"<?= $currentPage===$totalPages?' aria-disabled="true" tabindex="-1"':'' ?>><span>Next</span> →</a>
 </nav><?php endif; ?>
</section>
<script src="<?= e(asset('shop-discovery.js')) ?>" defer></script>
