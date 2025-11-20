<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$uid = (int)$_SESSION['user_id'];

// ---- counts per status (for tabs) ----
$counts = ['pending'=>0,'confirmed'=>0,'declined'=>0];
$cq = $pdo->prepare("SELECT status, COUNT(*) c FROM reservations WHERE user_id = :uid GROUP BY status");
$cq->execute([':uid'=>$uid]);
foreach ($cq->fetchAll() as $row) {
  $s = $row['status'] ?? '';
  if (isset($counts[$s])) $counts[$s] = (int)$row['c'];
}
$total = array_sum($counts);

// ---- filter handling ----
$allowed = ['pending','confirmed','declined'];
$status  = strtolower(trim($_GET['status'] ?? 'all'));
if ($status !== 'all' && !in_array($status, $allowed, true)) {
  $status = 'all';
}

// ---- fetch rows ----
if ($status === 'all') {
  $stmt = $pdo->prepare("
    SELECT id, name, email, phone, date, time, guests, status, created_at
    FROM reservations
    WHERE user_id = :uid
    ORDER BY date DESC, time DESC, id DESC
  ");
  $stmt->execute([':uid'=>$uid]);
} else {
  $stmt = $pdo->prepare("
    SELECT id, name, email, phone, date, time, guests, status, created_at
    FROM reservations
    WHERE user_id = :uid AND status = :st
    ORDER BY date DESC, time DESC, id DESC
  ");
  $stmt->execute([':uid'=>$uid, ':st'=>$status]);
}
$rows = $stmt->fetchAll();

// helper for badge color
function statusClass(string $s): string {
  return match($s){
    'confirmed' => 'badge badge-ok',
    'pending'   => 'badge badge-warn',
    'declined'  => 'badge badge-bad',
    default     => 'badge'
  };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Reservations - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .subnav { display:flex; gap:.5rem; align-items:center; flex-wrap:wrap; margin:.75rem 0 1rem }
    .chip { display:inline-flex; align-items:center; gap:.35rem; padding:.45rem .75rem; border-radius:999px; border:1px solid #ddd; text-decoration:none; color:#333; background:#fff; }
    .chip.active { border-color:#d4af37; background:#fff8e1; }
    .chip b { font-weight:700; }
    .cards { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:16px; margin-top:14px; }
    .card { background:#fff; border-radius:10px; padding:14px; box-shadow:0 10px 30px rgba(0,0,0,.07) }
    .badge { display:inline-block; padding:3px 8px; border-radius:999px; font-size:.85rem; color:#fff; }
    .badge-ok { background:#22c55e; }
    .badge-warn { background:#f59e0b; }
    .badge-bad { background:#ef4444; }
    .meta { color:#666; font-size:.92rem; margin:.25rem 0 .5rem; }
    .empty { background:#eef6ff; border:1px solid #cfe2ff; padding:12px; border-radius:8px; margin-top:12px; }
    .toolbar { display:flex; justify-content:space-between; align-items:end; gap:1rem; flex-wrap:wrap; }
  </style>
</head>
<body>
<header>
  <?php require __DIR__ . '/partials/nav.php'; ?>
</header>

<main class="container" style="padding:1.5rem 20px;">
  <div class="toolbar">
    <h2 style="margin:0">Your Reservations</h2>
    <a href="reservations.php" class="chip" title="Make a new reservation">+ New Reservation</a>
  </div>

  <nav class="subnav" aria-label="Reservation filters">
    <?php
      // small helper to render chips with active state
      function chip($label,$queryKey,$isActive,$count=null){
        $href = $queryKey === 'all' ? 'bookings.php' : 'bookings.php?status='.$queryKey;
        $cls  = 'chip'.($isActive ? ' active' : '');
        $cnt  = $count!==null ? " <b>{$count}</b>" : '';
        echo "<a class=\"$cls\" href=\"$href\">$label$cnt</a>";
      }
      chip('All', 'all', $status==='all', $total);
      chip('Pending', 'pending', $status==='pending', $counts['pending']);
      chip('Confirmed', 'confirmed', $status==='confirmed', $counts['confirmed']);
      chip('Declined', 'declined', $status==='declined', $counts['declined']);
    ?>
  </nav>

  <?php if (!$rows): ?>
    <div class="empty">
      <?php if ($status==='all'): ?>
        You don’t have any reservations yet.
      <?php elseif ($status==='pending'): ?>
        You currently have no pending reservation requests.
      <?php elseif ($status==='confirmed'): ?>
        You don’t have any confirmed reservations yet.
      <?php else: ?>
        You don’t have any declined reservations.
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="cards">
      <?php foreach ($rows as $r): ?>
        <div class="card">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:.5rem;">
            <h4 style="margin:0"><?= htmlspecialchars($r['name']) ?></h4>
            <span class="<?= statusClass($r['status']) ?>"><?= htmlspecialchars(ucfirst($r['status'])) ?></span>
          </div>
          <p class="meta">
            <strong>Date:</strong> <?= htmlspecialchars($r['date']) ?>
            &nbsp; | &nbsp;
            <strong>Time:</strong> <?= htmlspecialchars($r['time']) ?>
          </p>
          <p class="meta"><strong>Guests:</strong> <?= (int)$r['guests'] ?></p>
          <p class="meta" title="Requested on">
            <strong>Requested:</strong> <?= htmlspecialchars($r['created_at']) ?>
          </p>
          <!-- Optional: show contact details you captured -->
          <!-- <p class="meta"><strong>Email:</strong> <?= htmlspecialchars($r['email']) ?>, <strong>Phone:</strong> <?= htmlspecialchars($r['phone']) ?></p> -->
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>


</body>
</html>
