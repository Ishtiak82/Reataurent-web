<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

// --- Admin gate ---
if (empty($_SESSION['user_id']) || (($_SESSION['role'] ?? 'user') !== 'admin')) {
  header('Location: login.php');
  exit;
}

// --- Fetch accepted (confirmed) reservations only ---
$confirmed = $pdo->query("
  SELECT r.id, r.name, r.email, r.phone, r.date, r.time, r.guests, r.created_at, r.status,
         u.username, u.fullname
  FROM reservations r
  LEFT JOIN users u ON u.id = r.user_id
  WHERE r.status = 'confirmed'
  ORDER BY r.date DESC, r.time DESC, r.id DESC
")->fetchAll();

$countConfirmed = is_array($confirmed) ? count($confirmed) : 0;
$adminName = $_SESSION['fullname'] ?? $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* Minimal card styling in case not present in style.css */
    .cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;margin-top:.75rem}
    .card{background:#fff;border-radius:10px;padding:14px;box-shadow:0 10px 30px rgba(0,0,0,.07)}
    .card h4{margin:.25rem 0 .5rem}
    .meta{color:#666;font-size:.92rem;margin:.15rem 0}
    .badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:.85rem;color:#fff}
    .badge-ok{background:#22c55e}
    .section-head{display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-top:1.25rem}
    .chip{display:inline-flex;align-items:center;gap:.35rem;padding:.45rem .75rem;border-radius:999px;border:1px solid #ddd;background:#fff}
  </style>
</head>
<body>

<header>
  <?php require __DIR__ . '/partials/nav_admin.php'; ?>
</header>

<main class="container" style="padding:1.5rem 20px;">
  <h2 style="margin:0">Admin Dashboard</h2>
  <p style="margin:.25rem 0 1rem;">Welcome, <?= htmlspecialchars($adminName, ENT_QUOTES) ?>.</p>

  <div class="section-head">
    <h3 style="margin:0">Accepted Reservations</h3>
    <span class="chip">Total <b><?= (int)$countConfirmed ?></b></span>
  </div>

  <?php if (!$confirmed): ?>
    <p>No accepted (confirmed) reservations yet.</p>
  <?php else: ?>
    <div class="cards">
      <?php foreach ($confirmed as $r): ?>
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <h4><?= htmlspecialchars($r['name']) ?></h4>
            <span class="badge badge-ok">Confirmed</span>
          </div>

          <?php if (!empty($r['username']) || !empty($r['fullname'])): ?>
            <p class="meta"><strong>User:</strong>
              <?= htmlspecialchars($r['username'] ?? 'guest') ?>
              <?= !empty($r['fullname']) ? ' ('.htmlspecialchars($r['fullname']).')' : '' ?>
            </p>
          <?php endif; ?>

          <p class="meta"><strong>Email:</strong> <?= htmlspecialchars($r['email']) ?></p>
          <p class="meta"><strong>Phone:</strong> <?= htmlspecialchars($r['phone']) ?></p>
          <p class="meta">
            <strong>Date:</strong> <?= htmlspecialchars($r['date']) ?>
            &nbsp; <strong>Time:</strong> <?= htmlspecialchars($r['time']) ?>
          </p>
          <p class="meta"><strong>Guests:</strong> <?= (int)$r['guests'] ?></p>
          <p class="meta"><strong>Created:</strong> <?= htmlspecialchars((string)$r['created_at']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>


</body>

</html>
