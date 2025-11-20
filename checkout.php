<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

function fetchItem(PDO $pdo, int $id) {
  $q = $pdo->prepare('SELECT id, name, price FROM items WHERE id = :id AND is_active = 1 LIMIT 1');
  $q->execute([':id' => $id]);
  return $q->fetch(PDO::FETCH_ASSOC) ?: null;
}

$cart = $_SESSION['cart'] ?? [];
$lines = [];
$total = 0.0;

foreach ($cart as $id => $qty) {
  $id = (int)$id; $qty = (int)$qty;
  if ($qty < 1) continue;
  $row = fetchItem($pdo, $id);
  if (!$row) continue;
  $unit = (float)$row['price'];
  $line = $unit * $qty;
  $total += $line;
  $lines[] = ['item_id'=>$id,'name'=>$row['name'],'qty'=>$qty,'unit_price'=>$unit,'line_total'=>$line];
}

$placedId = null;
$err = '';

if (isset($_POST['place_order']) && $_POST['place_order'] === '1') {
  if (!$lines) {
    $err = 'Your cart is empty.';
  } else {
    try {
      $pdo->beginTransaction();

      $ins = $pdo->prepare('INSERT INTO orders (user_id, total_amount, status) VALUES (:u, :t, :s)');
      $ins->execute([':u'=>(int)$_SESSION['user_id'], ':t'=>$total, ':s'=>'pending']);
      $orderId = (int)$pdo->lastInsertId();

      $ins2 = $pdo->prepare('
        INSERT INTO order_items (order_id, item_id, qty, unit_price, line_total)
        VALUES (:o,:i,:q,:p,:l)
      ');
      foreach ($lines as $ln) {
        $ins2->execute([
          ':o'=>$orderId, ':i'=>$ln['item_id'], ':q'=>$ln['qty'],
          ':p'=>$ln['unit_price'], ':l'=>$ln['line_total']
        ]);
      }

      $pdo->commit();
      $_SESSION['cart'] = []; // empty cart
      $placedId = $orderId;
    } catch (Throwable $e) {
      $pdo->rollBack();
      $err = 'Could not place order. Please try again.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><?php require __DIR__ . '/partials/nav.php'; ?></header>

<main class="container" style="padding:1.5rem 20px;">
  <h2>Checkout</h2>

  <?php if ($placedId): ?>
    <div class="success">Order placed successfully! Your Order ID is <strong>#<?= (int)$placedId ?></strong>.</div>
    <p><a href="orders.php">View your orders</a></p>
  <?php else: ?>
    <?php if ($err): ?><div class="error"><?= htmlspecialchars($err, ENT_QUOTES) ?></div><?php endif; ?>

    <?php if (!$lines): ?>
      <p>Your cart is empty. <a href="order.php">Order now</a>.</p>
    <?php else: ?>
      <div style="overflow:auto">
        <table style="width:100%; border-collapse:collapse; background:#fff; border-radius:8px">
          <thead>
            <tr style="background:#f8f9fa">
              <th style="text-align:left; padding:10px">Item</th>
              <th style="text-align:right; padding:10px">Qty</th>
              <th style="text-align:right; padding:10px">Price (BDT)</th>
              <th style="text-align:right; padding:10px">Line Total (BDT)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lines as $ln): ?>
              <tr>
                <td style="padding:10px"><?= htmlspecialchars($ln['name']) ?></td>
                <td style="padding:10px; text-align:right"><?= (int)$ln['qty'] ?></td>
                <td style="padding:10px; text-align:right"><?= number_format($ln['unit_price'],2) ?></td>
                <td style="padding:10px; text-align:right"><?= number_format($ln['line_total'],2) ?></td>
              </tr>
            <?php endforeach; ?>
            <tr>
              <td colspan="3" style="padding:10px; text-align:right; font-weight:800;">Total</td>
              <td style="padding:10px; text-align:right; font-weight:800;"><?= number_format($total,2) ?> BDT</td>
            </tr>
          </tbody>
        </table>
      </div>

      <form method="post" style="margin-top:12px">
        <input type="hidden" name="place_order" value="1">
        <button type="submit">Confirm Order</button>
        <a class="btn-secondary" href="order.php">Back to Menu</a>
      </form>
    <?php endif; ?>
  <?php endif; ?>
</main>
</body>
</html>
