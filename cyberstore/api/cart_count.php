
<?php require_once __DIR__ . '/../includes/utils.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['count' => cart_count()]);
