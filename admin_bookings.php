<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

// --- Admin gate ---
if (empty($_SESSION['user_id']) || (($_SESSION['role'] ?? 'user') !== 'admin')) {
  header('Location: login.php');
  exit;
}

// --- Handle actions ---
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $action = $_POST['action'] ?? '';
  $id     = (int)($_POST['id'] ?? 0);

  if ($id > 0 && in_array($action, ['confirm','decline'], true)) {
    $newStatus = $action === 'confirm' ? 'confirmed' : 'declined';
    $u = $pdo->prepare('UPDATE reservations SET status = :s WHERE id = :id');
    $u->execute([':s' => $newStatus, ':id' => $id]);
    header('Location: admin_bookings.php?ok=1');
    exit;
  }
}

// --- Counts per status (chips) ---
$counts = ['pending'=>0,'confirmed'=>0,'declined'=>0];
$cq = $pdo->query("SELECT status, COUNT(*) c FROM reservations GROUP BY status");
foreach ($cq->fetchAll() as $row) {
  $s = $row['status'] ?? '';
  if (isset($counts[$s])) $counts[$s] = (int)$row['c'];
}
$total = array_sum($counts);

// --- Fetch lists ---
$pending = $pdo->query("
  SELECT r.*, u.username, u.fullname
  FROM reservations r
  LEFT JOIN users u ON u.id = r.user_id
  WHERE r.status = 'pending'
  ORDER BY r.date ASC, r.time ASC, r.id ASC
")->fetchAll();

$confirmed = $pdo->query("
  SELECT r.*, u.username, u.fullname
  FROM reservations r
  LEFT JOIN users u ON u.id = r.user_id
  WHERE r.status = 'confirmed'
  ORDER BY r.date DESC, r.time DESC, r.id DESC
")->fetchAll();

$declined = $pdo->query("
  SELECT r.*, u.username, u.fullname
  FROM reservations r
  LEFT JOIN users u ON u.id = r.user_id
  WHERE r.status = 'declined'
  ORDER BY r.date DESC, r.time DESC, r.id DESC
")->fetchAll();

function badgeClass(string $s): string {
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
  <title>Booking Requests - Admin</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .subnav { display:flex; gap:.5rem; align-items:center; flex-wrap:wrap; margin:.75rem 0 1rem }
    .chip { display:inline-flex; align-items:center; gap:.35rem; padding:.45rem .75rem; border-radius:999px; border:1px solid #ddd; text-decoration:none; color:#333; background:#fff; }
    .chip b { font-weight:700; }
    .cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
    .card{background:#fff;border-radius:10px;padding:14px;box-shadow:0 10px 30px rgba(0,0,0,.07)}
    .card h4{margin:.25rem 0 .5rem}
    .meta{color:#666;font-size:.92rem;margin:.15rem 0}
    .action-row{display:flex;gap:10px;margin-top:10px}
    .btn{cursor:pointer;border:none;border-radius:6px;padding:8px 12px}
    .btn-ok{background:#22c55e;color:#fff}
    .btn-danger{background:#e11d48;color:#fff}
    .badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:.85rem;color:#fff}
    .badge-ok{background:#22c55e}
    .badge-warn{background:#f59e0b}
    .badge-bad{background:#ef4444}
    .section-head{display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-top:1.25rem}
  </style>
</head>
<body>
<header>
  <?php require __DIR__ . '/partials/nav_admin.php'; ?>
</header>

<main class="container" style="padding:1.5rem 20px;">
  <h2 style="margin:0 0 .25rem">Booking Management</h2>

  <?php if (isset($_GET['ok'])): ?>
    <div class="success" style="margin:.75rem 0;">Updated successfully.</div>
  <?php endif; ?>

  <nav class="subnav" aria-label="Summary">
    <span class="chip">All <b><?= $total ?></b></span>
    <span class="chip">Pending <b><?= $counts['pending'] ?></b></span>
    <span class="chip">Confirmed <b><?= $counts['confirmed'] ?></b></span>
    <span class="chip">Declined <b><?= $counts['declined'] ?></b></span>
  </nav>

  <!-- Pending -->
  <section>
    <div class="section-head">
      <h3 style="margin:0">Pending Requests</h3>
      <?php if ($counts['pending']): ?><span class="badge badge-warn">Pending: <?= $counts['pending'] ?></span><?php endif; ?>
    </div>
    <?php if (!$pending): ?>
      <p>No pending requests.</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($pending as $r): ?>
          <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <h4><?= htmlspecialchars($r['name']) ?></h4>
              <span class="<?= badgeClass('pending') ?>">Pending</span>
            </div>
            <p class="meta"><strong>User:</strong> <?= htmlspecialchars($r['username'] ?? 'guest') ?> <?= $r['fullname'] ? '('.htmlspecialchars($r['fullname']).')' : '' ?></p>
            <p class="meta"><strong>Email:</strong> <?= htmlspecialchars($r['email']) ?></p>
            <p class="meta"><strong>Phone:</strong> <?= htmlspecialchars($r['phone']) ?></p>
            <p class="meta"><strong>Date:</strong> <?= htmlspecialchars($r['date']) ?> &nbsp; <strong>Time:</strong> <?= htmlspecialchars($r['time']) ?></p>
            <p class="meta"><strong>Guests:</strong> <?= (int)$r['guests'] ?></p>
            <form method="post" class="action-row">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button name="action" value="confirm" class="btn btn-ok">Confirm</button>
              <button name="action" value="decline" class="btn btn-danger" onclick="return confirm('Decline this request?');">Decline</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

 

  <!-- Declined -->
  <section>
    <div class="section-head">
      <h3 style="margin:0">Declined</h3>
      <?php if ($counts['declined']): ?><span class="badge badge-bad">Total: <?= $counts['declined'] ?></span><?php endif; ?>
    </div>
    <?php if (!$declined): ?>
      <p>No declined bookings.</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($declined as $r): ?>
          <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <h4><?= htmlspecialchars($r['name']) ?></h4>
              <span class="<?= badgeClass('declined') ?>">Declined</span>
            </div>
            <p class="meta"><strong>User:</strong> <?= htmlspecialchars($r['username'] ?? 'guest') ?> <?= $r['fullname'] ? '('.htmlspecialchars($r['fullname']).')' : '' ?></p>
            <p class="meta"><strong>Date:</strong> <?= htmlspecialchars($r['date']) ?> &nbsp; <strong>Time:</strong> <?= htmlspecialchars($r['time']) ?></p>
            <p class="meta"><strong>Guests:</strong> <?= (int)$r['guests'] ?></p>
            <p class="meta"><strong>Created:</strong> <?= htmlspecialchars($r['created_at']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
