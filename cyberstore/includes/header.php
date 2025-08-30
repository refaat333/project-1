
<?php require_once __DIR__ . '/utils.php'; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?= e($title ?? 'متجر الأمان الرقمي') ?></title>
  <link rel="stylesheet" href="assets/css/styles.css"/>
  <script defer src="assets/js/app.js"></script>
</head>
<body>
  <nav>
    <div class="container">
      <div class="brand">
        <img src="assets/img/logo.svg" alt="Logo" />
        <a href="index.php" style="color:#e6e9ff; font-size:18px;">متجر الأمان الرقمي</a>
      </div>
      <div class="links">
        <a href="products.php">الدورات والمنتجات</a>
        <a href="articles.php">المقالات</a>
        <a href="about.php">عن المتجر</a>
        <a href="cart.php" class="btn ghost">السلة (<span data-cart-count>0</span>)</a>
      </div>
    </div>
  </nav>
  <div class="container">
