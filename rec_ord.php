<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

/* --- Admin-only --- */
if (empty($_SESSION['user_id']) || (($_SESSION['role'] ?? 'user') !== 'admin')) {
  header('Location: login.php');
  exit;
}

/* --- Handle "Mark Delivered" --- */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['order_id'])) {
  $orderId = (int)$_POST['order_id'];
  if ($orderId > 0) {
    $u = $pdo->prepare("UPDATE orders SET status='delivered' WHERE id=:id");
    $u->execute([':id' => $orderId]);
    header('Location: rec_ord.php?ok=1');
    exit;
  }
}

/* --- Fetch orders (newest first) --- */
$stmt = $pdo->query("
  SELECT o.id, o.user_id, o.total_amount, o.status, o.created_at,
         u.username, u.fullname
  FROM orders o
  LEFT JOIN users u ON u.id = o.user_id
  ORDER BY o.created_at DESC, o.id DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* --- Helper for badge class --- */
function badgeClass(?string $status): string {
  $s = strtolower((string)$status);
  if ($s === 'delivered') return 'badge badge-ok';
  return 'badge badge-warn'; // processing
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Orders - Admin</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    .cards{ display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:16px }
    .card{ background:#fff; border-radius:10px; padding:14px; box-shadow:0 10px 30px rgba(0,0,0,.07) }
    .card h4{ margin:.2rem 0 .4rem }
    .meta{ color:#666; font-size:.93rem; margin:.2rem 0 }
    .amount{ font-weight:700 }
    .badge{ display:inline-block; padding:3px 8px; border-radius:999px; font-size:.85rem; color:#fff }
    .badge-ok{ background:#22c55e }   /* delivered */
    .badge-warn{ background:#f59e0b } /* processing */
    .actions{ margin-top:.6rem }
    .btn{ border:0; border-radius:6px; padding:.5rem .75rem; cursor:pointer }
    .btn-ok{ background:#111; color:#fff }
    .success{ background:#d4edda; color:#155724; padding:.75rem; border:1px solid #c3e6cb; border-radius:8px; margin:.8rem 0 }
  </style>
</head>
<body>
<header>
  <?php require __DIR__ . '/partials/nav_admin.php'; ?>
</header>

<main class="container" style="padding:1.5rem 20px;">
  <h2 style="margin:0 0 .25rem">Orders</h2>

  <?php if (isset($_GET['ok'])): ?>
    <div class="success">Order marked as delivered.</div>
  <?php endif; ?>

  <?php if (!$orders): ?>
    <p>No orders yet.</p>
  <?php else: ?>
    <div class="cards">
    <?php foreach ($orders as $o): ?>
      <?php
        $isDelivered   = (strtolower((string)$o['status']) === 'delivered');
        $displayStatus = $isDelivered ? 'delivered' : 'processing';
      ?>
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <h4>Order #<?= (int)$o['id'] ?></h4>
          <span class="<?= badgeClass($displayStatus) ?>"><?= htmlspecialchars($displayStatus) ?></span>
        </div>

        <p class="meta"><strong>User:</strong>
          <?= htmlspecialchars($o['username'] ?? 'guest') ?>
          <?= !empty($o['fullname']) ? ' ('.htmlspecialchars($o['fullname']).')' : '' ?>
        </p>
        <p class="meta"><strong>Placed:</strong> <?= htmlspecialchars((string)$o['created_at']) ?></p>
        <p class="meta amount">Total: <?= number_format((float)$o['total_amount'], 2) ?> BDT</p>

        <?php if (!$isDelivered): ?>
          <form method="post" class="actions">
            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
            <button class="btn btn-ok" type="submit">Mark Delivered</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
