
<?php $title="متجر الأمان الرقمي"; include 'includes/header.php'; $all = read_products(); ?>
<section class="hero">
  <div class="panel">
    <span class="badge">تعليم سيبراني • متجر رقمي</span>
    <h1>واجه مخاوفك الرقمية بثقة 💪</h1>
    <p>دورات، وادوات جاهزه, أدلة، واستشارات لمساعدتك على الحماية من التصيد والاختراق وابتزاز حمايه البيانات. محتوى عربي عملي ومباشر.</p>
    <div style="display:flex; gap:10px; margin-top:10px;">
      <a href="products.php" class="btn">ابدأ الآن</a>
      <a href="articles.php" class="btn ghost">تعلّم مجانًا</a>
    </div>
  </div>
  <div class="panel">
    <div class="kpis">
      <div class="kpi"><div class="num">+1,200</div><div>متعلم</div></div>
      <div class="kpi"><div class="num">95%</div><div>رضا المتدربين</div></div>
      <div class="kpi"><div class="num">24/7</div><div>وصول للمحتوى</div></div>
      <div class="kpi"><div class="num">0</div><div>تعقيد غير ضروري</div></div>
    </div>
    <div class="section">
      <h3>منتجات مميزة</h3>
      <div class="grid products">
        <?php foreach (array_slice($all, 0, 3) as $p): ?>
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
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
