<?php
// partials/nav_admin.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$active   = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) ?: 'admin.php';
$username = $_SESSION['username'] ?? 'Admin';
$initial  = strtoupper(mb_substr($username, 0, 1, 'UTF-8'));
?>
<nav class="nav admin">
  <div class="logo"><h1>Admin Panel</h1></div>

  <ul class="nav-links">
    <li><a href="admin.php" class="<?= $active==='admin.php' ? 'active' : '' ?>">Dashboard</a></li>
    <li><a href="admin_bookings.php" class="<?= $active==='admin_bookings.php' ? 'active' : '' ?>">Booking Requests</a></li>

    <!-- Orders section -->
   
    <li><a href="rec_ord.php" class="<?= $active==='rec_ord.php' ? 'active' : '' ?>">Received Orders</a></li>

  

    <li class="spacer"></li>

    <li class="nav-profile">
      <span class="avatar" title="<?= htmlspecialchars($username, ENT_QUOTES) ?>"><?= $initial ?></span>
      <span class="nav-username"><?= htmlspecialchars($username, ENT_QUOTES) ?></span>
      <a class="logout-link" href="logout.php">Logout</a>
    </li>
  </ul>
</nav>

<style>
/* minimal styles; move to css/style.css if you prefer */
.nav{display:flex;justify-content:space-between;align-items:center;background:#333;color:#fff;padding:1rem 20px}
.nav .logo h1{margin:0;color:#d4af37;font-size:1.25rem}
.nav .nav-links{display:flex;gap:1rem;align-items:center;list-style:none;margin:0;padding:0}
.nav .nav-links a{color:#fff;text-decoration:none;padding:.4rem .6rem;border-radius:.35rem}
.nav .nav-links a:hover{background:rgba(255,255,255,.1)}
.nav .nav-links a.active{background:#d4af37;color:#111}
.nav .spacer{flex:1}
.nav .nav-profile{display:flex;align-items:center;gap:.5rem}
.nav .avatar{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:#d4af37;color:#111;font-weight:800}
.nav .logout-link{opacity:.9}
.nav .logout-link:hover{opacity:1;text-decoration:underline}
</style>
