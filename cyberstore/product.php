
<?php $slug = $_GET['slug'] ?? ''; $p = product_by_slug($slug); 
if (!$p) { header('Location: products.php'); exit; }
$title = $p['title']; include 'includes/header.php'; ?>
<div class="section">
  <div class="card">
    <img src="<?= e($p['image']) ?>" alt="" style="width:100%; max-height:400px; object-fit:cover; background:#0e1330; border-bottom:1px solid #242a59"/>
    <div class="p">
      <span class="badge"><?= e($p['type']) ?></span>
      <h1 style="margin:.25rem 0 0 0;"><?= e($p['title']) ?></h1>
      <p style="color:var(--muted)"><?= e($p['content']) ?></p>
      <ul>
        <?php foreach (($p['includes'] ?? []) as $i): ?><li>• <?= e($i) ?></li><?php endforeach; ?>
      </ul>
      <div style="display:flex; gap:10px; align-items:center; margin-top:8px;">
        <div class="price">$<?= number_format($p['price'], 2) ?></div>
        <form method="post" action="cart.php" style="display:flex; gap:8px;">
          <input type="hidden" name="action" value="add"/>
          <input type="hidden" name="slug" value="<?= e($p['slug']) ?>"/>
          <input type="number" name="qty" min="1" value="1" style="width:120px"/>
          <button class="btn secondary">أضف للسلة</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
