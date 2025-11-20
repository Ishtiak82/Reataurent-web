<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
  $_SESSION['cart'] = []; // structure: [ item_id => qty ]
}

function getItem(PDO $pdo, int $id) {
  $q = $pdo->prepare('SELECT id, name, price, image_url FROM items WHERE id = :id AND is_active = 1 LIMIT 1');
  $q->execute([':id' => $id]);
  return $q->fetch(PDO::FETCH_ASSOC) ?: null;
}

function cartSummary(PDO $pdo): array {
  $itemsOut = [];
  $total = 0.0;

  foreach ($_SESSION['cart'] as $id => $qty) {
    $id = (int)$id; $qty = (int)$qty;
    if ($qty < 1) continue;
    $row = getItem($pdo, $id);
    if (!$row) continue;

    $unit = (float)$row['price'];
    $line = $unit * $qty;
    $total += $line;

    $itemsOut[] = [
      'id'        => $row['id'],
      'name'      => $row['name'],
      'price'     => number_format($unit, 2, '.', ''),
      'qty'       => $qty,
      'lineTotal' => number_format($line, 2, '.', ''),
      'image'     => $row['image_url'] ?? ''
    ];
  }

  return [
    'items' => $itemsOut,
    'total' => number_format($total, 2, '.', '')
  ];
}

try {
  switch ($action) {
    case 'add': {
      $id  = (int)($_POST['id'] ?? 0);
      $qty = max(1, (int)($_POST['qty'] ?? 1));
      if ($id < 1 || !getItem($pdo, $id)) {
        echo json_encode(['ok' => false, 'msg' => 'Invalid item.']); exit;
      }
      $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
      echo json_encode(['ok' => true, 'cart' => cartSummary($pdo)]); exit;
    }
    case 'update': {
      $id  = (int)($_POST['id'] ?? 0);
      $qty = (int)($_POST['qty'] ?? 0);
      if ($id < 1) { echo json_encode(['ok'=>false,'msg'=>'Invalid item']); exit; }
      if ($qty <= 0) unset($_SESSION['cart'][$id]);
      else $_SESSION['cart'][$id] = $qty;
      echo json_encode(['ok'=>true,'cart'=>cartSummary($pdo)]); exit;
    }
    case 'remove': {
      $id = (int)($_POST['id'] ?? 0);
      unset($_SESSION['cart'][$id]);
      echo json_encode(['ok'=>true,'cart'=>cartSummary($pdo)]); exit;
    }
    case 'clear': {
      $_SESSION['cart'] = [];
      echo json_encode(['ok'=>true,'cart'=>cartSummary($pdo)]); exit;
    }
    case 'list':
    default: {
      echo json_encode(['ok'=>true,'cart'=>cartSummary($pdo)]); exit;
    }
  }
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'msg'=>'Server error']); 
}
