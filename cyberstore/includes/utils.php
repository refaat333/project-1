
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function read_products() {
  $path = __DIR__ . '/../data/products.json';
  if (!file_exists($path)) return [];
  $json = file_get_contents($path);
  $data = json_decode($json, true);
  return is_array($data) ? $data : [];
}

function save_products($products) {
  $path = __DIR__ . '/../data/products.json';
  file_put_contents($path, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function product_by_slug($slug) {
  foreach (read_products() as $p) {
    if ($p['slug'] === $slug) return $p;
  }
  return null;
}

function add_to_cart($slug, $qty=1) {
  $qty = max(1, intval($qty));
  $_SESSION['cart'] = $_SESSION['cart'] ?? [];
  $_SESSION['cart'][$slug] = ($_SESSION['cart'][$slug] ?? 0) + $qty;
}

function cart_items() {
  $cart = $_SESSION['cart'] ?? [];
  $all = read_products();
  $items = [];
  foreach ($cart as $slug => $qty) {
    foreach ($all as $p) {
      if ($p['slug'] === $slug) {
        $p['qty'] = $qty;
        $p['total'] = $qty * floatval($p['price']);
        $items[] = $p;
        break;
      }
    }
  }
  return $items;
}

function cart_count() {
  $c = 0;
  foreach (($_SESSION['cart'] ?? []) as $q) $c += $q;
  return $c;
}

function cart_total() {
  $sum = 0;
  foreach (cart_items() as $it) $sum += $it['total'];
  return $sum;
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
