
<?php $title=" عروض الدورات والمنتجات"; include 'includes/header.php'; $q = trim($_GET['q'] ?? ''); 
$all = array_filter(read_products(), function($p) use ($q) {
  if ($q === '') return true;
  return stripos($p['title'], $q) !== false || stripos($p['short'], $q) !== false;
});
?>
<div class="section">
  <form class="searchbar" method="get">
    <input id="q" name="q" placeholder="ابحث عن: تصيد، كلمات مرور، أطفال..." value="<?= e($q) ?>"/>
    <button class="btn">بحث</button>
  </form>
</div>
<div class="grid products section">
  <?php foreach ($all as $p): ?>
    <div class="card">
      <img src="<?= e($p['image']) ?>" alt="" style="width:100%; aspect-ratio:16/9; object-fit:cover; background:#0e1330; border-bottom:1px solid #242a59"/>
      <div class="p">
        <span class="badge"><?= e($p['type']) ?></span>
        <h3><a href="product.php?slug=<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h3>
        <p style="color:var(--muted)"><?= e($p['short']) ?></p>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
          <div class="price">$<?= number_format($p['price'], 2) ?></div>
          <form method="post" action="cart.php">
            <input type="hidden" name="action" value="add"/>
            <input type="hidden" name="slug" value="<?= e($p['slug']) ?>"/>
            <button class="btn secondary">أضف للسلة</button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
