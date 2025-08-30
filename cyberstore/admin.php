
<?php require_once __DIR__ . '/includes/utils.php';
$key = $_GET['key'] ?? '';
if ($key !== 'demo') { http_response_code(403); echo 'ممنوع — أضف ?key=demo لعرض المثال'; exit; }
$products = read_products();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $slug = trim($_POST['slug'] ?? '');
  $price = floatval($_POST['price'] ?? 0);
  $type = trim($_POST['type'] ?? 'course');
  $short = trim($_POST['short'] ?? '');
  $content = trim($_POST['content'] ?? '');
  if ($title && $slug && $price > 0) {
    $products[] = [
      'id' => (max(array_column($products, 'id')) ?? 0) + 1,
      'slug' => $slug,
      'title' => $title,
      'type' => $type,
      'price' => $price,
      'short' => $short,
      'content' => $content,
      'includes' => [],
      'download' => '',
      'image' => 'assets/img/logo.svg'
    ];
    save_products($products);
    header('Location: admin.php?key=demo&ok=1'); exit;
  }
}
$title="لوحة الإدارة (تجريبية)"; include 'includes/header.php'; ?>
<div class="section">
  <div class="card p">
    <h2>إضافة منتج</h2>
    <form method="post" class="grid" style="grid-template-columns:1fr 1fr; gap:14px;">
      <div><label>العنوان</label><input name="title" required/></div>
      <div><label>المعرف (slug)</label><input name="slug" required placeholder="example-slug"/></div>
      <div><label>السعر</label><input name="price" type="number" step="0.01" required/></div>
      <div><label>النوع</label>
        <select name="type">
          <option value="course">دورة</option>
          <option value="ebook">كتاب إلكتروني</option>
          <option value="consultation">استشارة</option>
        </select>
      </div>
      <div style="grid-column:1/-1;"><label>وصف قصير</label><input name="short"/></div>
      <div style="grid-column:1/-1;"><label>تفاصيل المنتج</label><textarea name="content" rows="4"></textarea></div>
      <div style="grid-column:1/-1; text-align:end;"><button class="btn">حفظ</button></div>
    </form>
  </div>
</div>
<div class="section">
  <h3>جميع المنتجات (<?= count($products) ?>)</h3>
  <table class="table">
    <thead><tr><th>العنوان</th><th>السعر</th><th>النوع</th><th>الرابط</th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= e($p['title']) ?></td>
          <td>$<?= number_format($p['price'], 2) ?></td>
          <td><?= e($p['type']) ?></td>
          <td><a href="product.php?slug=<?= e($p['slug']) ?>" target="_blank">عرض</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
