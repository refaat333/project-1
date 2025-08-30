
<?php require_once __DIR__ . '/includes/utils.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'add') {
    add_to_cart($_POST['slug'] ?? '', intval($_POST['qty'] ?? 1));
  } elseif ($action === 'update') {
    $slug = $_POST['slug'] ?? '';
    $qty = max(0, intval($_POST['qty'] ?? 1));
    if ($qty === 0) { unset($_SESSION['cart'][$slug]); }
    else { $_SESSION['cart'][$slug] = $qty; }
  } elseif ($action === 'clear') {
    $_SESSION['cart'] = [];
  }
}
$title="السلة"; include 'includes/header.php'; $items = cart_items(); ?>
<div class="section">
  <h2>السلة</h2>
  <?php if (empty($items)): ?>
    <p>سلتك فارغة. <a href="products.php">تسوق الآن</a></p>
  <?php else: ?>
    <table class="table">
      <thead><tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><a href="product.php?slug=<?= e($it['slug']) ?>"><?= e($it['title']) ?></a></td>
          <td>$<?= number_format($it['price'], 2) ?></td>
          <td>
            <form method="post" action="cart.php" style="display:flex; gap:8px; align-items:center;">
              <input type="hidden" name="action" value="update"/>
              <input type="hidden" name="slug" value="<?= e($it['slug']) ?>"/>
              <input type="number" name="qty" min="0" value="<?= intval($it['qty']) ?>" style="width:90px"/>
              <button class="btn">تحديث</button>
            </form>
          </td>
          <td>$<?= number_format($it['total'], 2) ?></td>
          <td>
            <form method="post" action="cart.php">
              <input type="hidden" name="action" value="update"/>
              <input type="hidden" name="slug" value="<?= e($it['slug']) ?>"/>
              <input type="hidden" name="qty" value="0"/>
              <button class="btn ghost">إزالة</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div style="display:flex; gap:10px; justify-content:space-between; align-items:center; margin-top:10px;">
      <div style="font-size:20px;">الإجمالي: <strong>$<?= number_format(cart_total(), 2) ?></strong></div>
      <div style="display:flex; gap:10px;">
        <form method="post" action="cart.php"><input type="hidden" name="action" value="clear"/><button class="btn ghost">تفريغ السلة</button></form>
        <a class="btn secondary" href="checkout.php">إتمام الشراء</a>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
