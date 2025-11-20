<?php
// partials/nav.php  (self-contained with base styles so it looks good
// even if css/style.css has no nav rules)

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$active   = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) ?: 'index.php';
$isLogged = !empty($_SESSION['user_id']);
$name     = $_SESSION['fullname'] ?? $_SESSION['username'] ?? 'Profile';
$username = $_SESSION['username'] ?? '';
$initial  = strtoupper(mb_substr($name, 0, 1, 'UTF-8'));
$role     = $_SESSION['role'] ?? 'user'; // 'admin' if assigned at login
$menuId   = 'user-menu-' . substr(session_id(), -6);
?>
<nav class="nav" id="mainNav" role="navigation" aria-label="Primary">
  <div class="inner">
    <a class="logo" href="index.php" aria-label="Fusion of Flavours - Home">
      <h1>Fusion of Flavours</h1>
    </a>

    <ul class="nav-links">
      <li><a class="<?= $active==='index.php' ? 'active' : '' ?>" href="index.php">Home</a></li>
      <li><a class="<?= $active==='reservations.php' ? 'active' : '' ?>" href="reservations.php">Reservations</a></li>
      <li><a class="<?= $active==='menu.php' ? 'active' : '' ?>" href="menu.php">Menu</a></li>

      <?php if ($isLogged): ?>
        <li><a class="<?= $active==='order.php' ? 'active' : '' ?>" href="order.php">Order Now</a></li>

        <!-- USER DROPDOWN -->
        <li class="nav-profile dropdown">
          <button type="button"
                  class="dropdown-toggle"
                  aria-haspopup="true"
                  aria-expanded="false"
                  aria-controls="<?= $menuId ?>">
            <span class="avatar" title="<?= htmlspecialchars($name, ENT_QUOTES) ?>">
              <?= htmlspecialchars($initial) ?>
            </span>
            <span class="nav-username"><?= htmlspecialchars($username, ENT_QUOTES) ?></span>
            <svg class="chev" viewBox="0 0 20 20" width="14" height="14" aria-hidden="true">
              <path d="M5 7l5 6 5-6" fill="none" stroke="currentColor" stroke-width="2"/>
            </svg>
          </button>
          <ul id="<?= $menuId ?>" class="dropdown-menu" role="menu">
            <li><a href="bookings.php">Bookings</a></li>
            <li><a href="orders.php">Orders</a></li>
            <?php if ($role === 'admin'): ?>
              <li class="sep"></li>
              <li><a href="admin.php">Admin</a></li>
            <?php endif; ?>
            <li class="sep"></li>
            <li><a class="logout-link" href="logout.php">Logout</a></li>
          </ul>
        </li>
      <?php else: ?>
        <li><a class="<?= $active==='login.php' ? 'active' : '' ?>" href="login.php">Login</a></li>
        <li><a class="<?= $active==='registration.php' ? 'active' : '' ?>" href="registration.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<style>
/* ===== Base look (tweak --nav-pad-y to change height) ===== */
:root{
  --nav-bg:#1a1a1a;
  --nav-accent:#d4af37;
  --nav-text:#ffffff;
  --nav-max:1200px;
  --nav-pad-y:10px;   /* decrease this to reduce navbar height */
  --nav-gap:20px;
}

#mainNav{
  background:var(--nav-bg);
  color:var(--nav-text);
  padding:var(--nav-pad-y) 0;
  box-shadow:0 2px 10px rgba(0,0,0,.1);
}
#mainNav .inner{
  max-width:var(--nav-max);
  margin:0 auto;
  padding:0 20px;
  display:flex;
  align-items:center;
  gap:16px;
}
#mainNav .logo{ text-decoration:none; }
#mainNav .logo h1{
  margin:0;
  color:var(--nav-accent);
  font-size:1.25rem;   /* change if you want smaller logo text */
  line-height:1;
}

#mainNav .nav-links{
  list-style:none;
  display:flex;
  align-items:center;
  gap:var(--nav-gap);
  margin-left:auto;
  margin-bottom:0;
  padding-left:0;
}
#mainNav .nav-links a{
  color:var(--nav-text);
  text-decoration:none;
  padding:.35rem .6rem;
  border-radius:.35rem;
  transition:.2s ease;
  display:inline-block;
}
#mainNav .nav-links a:hover{ color:var(--nav-accent); background:rgba(255,255,255,.06); }
#mainNav .nav-links a.active{ color:var(--nav-accent); background:rgba(255,255,255,.06); }

/* Avatar & profile bits */
#mainNav .nav-profile{ position:relative; }
#mainNav .avatar{
  display:inline-grid; place-items:center;
  width:28px; height:28px; border-radius:50%;
  background:var(--nav-accent); color:#111; font-weight:800;
}
#mainNav .nav-username{ margin:0 .25rem 0 .45rem; font-weight:600; }

/* Dropdown */
#mainNav .dropdown-toggle{
  background:transparent; border:0; color:#fff; cursor:pointer;
  display:flex; align-items:center; padding:.35rem .45rem; border-radius:.35rem;
}
#mainNav .dropdown-toggle:hover{ background:rgba(255,255,255,.06); }
#mainNav .chev{ opacity:.85; }

#mainNav .dropdown-menu{
  display:none; position:absolute; right:0; top:calc(100% + 8px);
  min-width:180px; background:#fff; color:#111;
  border-radius:10px; padding:.4rem 0; z-index:50;
  box-shadow:0 12px 30px rgba(0,0,0,.15);
}
#mainNav .dropdown.open .dropdown-menu{ display:block; }
#mainNav .dropdown-menu li{ list-style:none; }
#mainNav .dropdown-menu a{
  display:block; padding:.6rem .9rem; color:#111; text-decoration:none;
}
#mainNav .dropdown-menu a:hover{ background:#f4f6f8; }
#mainNav .dropdown-menu .sep{ height:1px; background:#e8eaee; margin:.35rem 0; }
#mainNav .logout-link{ color:#b00020 !important; }

/* Responsive: wrap links on small screens */
@media (max-width: 768px){
  #mainNav .inner{ flex-wrap:wrap; }
  #mainNav .nav-links{ width:100%; justify-content:flex-start; gap:14px; }
}
</style>

<script>
(function(){
  const nav = document.getElementById('mainNav');
  if (!nav) return;
  const dropdown = nav.querySelector('.nav-profile.dropdown');
  if (!dropdown) return;

  const btn = dropdown.querySelector('.dropdown-toggle');

  function closeMenu(){
    dropdown.classList.remove('open');
    btn.setAttribute('aria-expanded','false');
  }

  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    const willOpen = !dropdown.classList.contains('open');
    closeMenu();
    if (willOpen){
      dropdown.classList.add('open');
      btn.setAttribute('aria-expanded','true');
    }
  });

  document.addEventListener('click', (e) => {
    if (!dropdown.contains(e.target)) closeMenu();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeMenu();
  });
})();
</script>
