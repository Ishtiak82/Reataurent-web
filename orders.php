<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

// Fetch orders for the logged-in user
$ordersStmt = $pdo->prepare('
  SELECT id, total_amount, status, created_at
  FROM orders
  WHERE user_id = :u
  ORDER BY id DESC
');
$ordersStmt->execute([':u' => (int)$_SESSION['user_id']]);
$orders = $ordersStmt->fetchAll(PDO::FETCH_ASSOC);

// Helper: fetch line items
function fetchLines(PDO $pdo, int $orderId): array {
  $q = $pdo->prepare('
    SELECT oi.qty, oi.unit_price, oi.line_total, it.name
    FROM order_items oi
    LEFT JOIN items it ON it.id = oi.item_id
    WHERE oi.order_id = :o
    ORDER BY oi.id ASC
  ');
  $q->execute([':o' => $orderId]);
  return $q->fetchAll(PDO::FETCH_ASSOC);
}

// Helper: normalize & style status
function statusMeta(?string $raw): array {
  $s = strtolower(trim((string)$raw));
  if ($s === 'delivered') return ['Delivered', 'b-delivered'];
  if ($s === 'processing' || $s === '') return ['Processing', 'b-processing'];
  if ($s === 'cancelled') return ['Cancelled', 'b-cancelled'];
  // fallback
  return [ucfirst($s) ?: 'Processing', 'b-processing'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Orders - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
    .card{background:#fff;border-radius:10px;padding:14px;box-shadow:0 10px 30px rgba(0,0,0,.07)}
    .muted{color:#666}
    .badge{padding:3px 8px;border-radius:999px;font-size:.85rem;color:#fff;white-space:nowrap}
    .b-processing{background:#f59e0b}  /* amber */
    .b-delivered{background:#22c55e}   /* green */
    .b-cancelled{background:#ef4444}   /* red */
    .tot{margin-top:8px;font-weight:800;text-align:right}
    .status-row{margin-top:6px;color:#333;font-weight:600;display:flex;gap:8px;align-items:center}
  </style>
</head>
<body>
<header><?php require __DIR__ . '/partials/nav.php'; ?></header>

<main class="container" style="padding:1.5rem 20px;">
  <h2>Your Orders</h2>

  <?php if (!$orders): ?>
    <p>You haven’t placed any orders yet. <a href="order.php">Order now</a>.</p>
  <?php else: ?>
    <div class="cards">
      <?php foreach ($orders as $o): ?>
        <?php
          [$statusLabel, $statusClass] = statusMeta($o['status'] ?? null);
          $lines = fetchLines($pdo, (int)$o['id']);
        ?>
        <div class="card">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <strong>Order #<?= (int)$o['id'] ?></strong>
            <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($statusLabel) ?></span>
          </div>

          <div class="muted"><?= htmlspecialchars((string)$o['created_at']) ?></div>

          <div class="status-row">
            <span>Status:</span>
            <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($statusLabel) ?></span>
          </div>

          <?php if ($lines): ?>
            <ul style="margin:10px 0 0 18px;">
              <?php foreach ($lines as $l): ?>
                <li>
                  <?= htmlspecialchars((string)$l['name']) ?>
                  — <?= (int)$l['qty'] ?> × <?= number_format((float)$l['unit_price'], 2) ?>
                  (<?= number_format((float)$l['line_total'], 2) ?>)
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="muted" style="margin-top:10px;">No line items recorded for this order.</p>
          <?php endif; ?>

          <div class="tot">
            Total: <?= number_format((float)$o['total_amount'], 2) ?> BDT
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

</body>
</html>
