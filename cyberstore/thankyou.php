
<?php require_once __DIR__ . '/includes/utils.php';
// حفظ الطلب محليا (ملف JSON بسيط)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $order = [
    'id' => uniqid('order_', true),
    'at' => date('c'),
    'buyer' => [
      'name' => $_POST['name'] ?? '',
      'email' => $_POST['email'] ?? '',
      'country' => $_POST['country'] ?? '',
      'phone' => $_POST['phone'] ?? '',
      'notes' => $_POST['notes'] ?? ''
    ],
    'items' => cart_items(),
    'total' => cart_total()
  ];
  $ordersPath = __DIR__ . '/data/orders';
  if (!is_dir($ordersPath)) mkdir($ordersPath, 0775, true);
  file_put_contents($ordersPath . '/' . $order['id'] . '.json', json_encode($order, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
  // تفريغ السلة
  $_SESSION['cart'] = [];
  $saved_id = $order['id'];
}
$title="تم تأكيد الطلب"; include 'includes/header.php'; ?>
<div class="section">
  <div class="card p">
    <h2>شكرًا لثقتك!</h2>
    <p>تم استلام طلبك بنجاح. رقم الطلب: <strong><?= e($saved_id ?? '—') ?></strong></p>
    <p>سوف يصلك بريد إلكتروني بخصوص الوصول للمواد الرقمية خلال 24 ساعة (نموذج تجريبي).</p>
    <a href="products.php" class="btn">متابعة التسوق</a>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
