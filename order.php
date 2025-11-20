<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';
$items = $pdo->query("SELECT id,name,category,price,image_url FROM items WHERE is_active = 1 ORDER BY category,name")->fetchAll();
?>










<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Now - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:16px; }
    .card { background:#fff; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,.07); overflow:hidden; display:flex; flex-direction:column; }
    .card img { width:100%; height:160px; object-fit:cover; }
    .card .body { padding:12px; display:flex; flex-direction:column; gap:6px; }
    .price { color:#d4af37; font-weight:700; }
    .qtyrow { display:flex; gap:8px; align-items:center; }
    .qtyrow input { width:64px; padding:8px; }
    .btn { cursor:pointer; border:0; border-radius:8px; padding:10px 12px; background:#d4af37; color:#fff; font-weight:600; }
    .btn.secondary { background:#222; }
    .layout { display:grid; grid-template-columns: 1fr 340px; gap:24px; align-items:start; }
    @media (max-width: 992px) { .layout { grid-template-columns: 1fr; } }
    .cart { position:sticky; top: calc(var(--nav-h, 56px) + 16px); background:#fff; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,.07); padding:14px; }
    .cart h3 { margin-bottom:10px; }
    .cart ul { list-style:none; display:flex; flex-direction:column; gap:10px; }
    .cart .row { display:flex; align-items:center; justify-content:space-between; gap:8px; }
    .cart .name { font-weight:600; }
    .cart .muted { color:#666; font-size:.92rem; }
    .cart .total { display:flex; justify-content:space-between; font-weight:800; border-top:1px solid #eee; padding-top:10px; margin-top:10px; }
    .cart .tinybtn { background:#eee; color:#333; border-radius:6px; border:0; padding:4px 8px; cursor:pointer; }
    .cart .actions { display:flex; gap:8px; margin-top:12px; }
  </style>
</head>
<body>
<header><?php require __DIR__ . '/partials/nav.php'; ?></header>

<main class="container" style="padding:1.5rem 20px;">
  <h2>Order Now</h2>

  <div class="layout" id="orderLayout">
    <!-- Catalog -->
    <section>
      <div class="grid">
        <?php foreach ($items as $it): ?>
          <div class="card">
            <?php if ($it['image_url']): ?>
              <img src="<?= htmlspecialchars($it['image_url'], ENT_QUOTES) ?>" alt="<?= htmlspecialchars($it['name'], ENT_QUOTES) ?>">
            <?php endif; ?>
            <div class="body">
              <div style="display:flex; justify-content:space-between; align-items:center;">
                <strong><?= htmlspecialchars($it['name']) ?></strong>
                <span class="price"><?= number_format((float)$it['price'],2) ?> BDT</span>
              </div>
              <small class="muted"><?= htmlspecialchars($it['category'] ?? '') ?></small>
              <div class="qtyrow">
                <input type="number" min="1" step="1" value="1" id="qty-<?= (int)$it['id'] ?>">
                <button class="btn" data-add="<?= (int)$it['id'] ?>">Add to cart</button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Cart -->
    <aside class="cart" id="cartBox" aria-live="polite">
      <h3>Your Cart</h3>
      <ul id="cartList"></ul>
      <div class="total"><span>Total</span><span id="cartTotal">0.00 BDT</span></div>
      <div class="actions">
        <button class="btn secondary" id="clearCart">Clear</button>
        <form method="post" action="checkout.php" style="margin:0; margin-left:auto;">
          <button class="btn" type="submit" name="place_order" value="1">Place Order</button>
        </form>
      </div>
      <small class="muted">You’ll review on the next page before finalizing.</small>
    </aside>
  </div>
</main>

<script>
const api = (action, data={}) =>
  fetch('php/cart_api.php', {
    method: 'POST',
    headers: {'Accept':'application/json'},
    body: new URLSearchParams({action, ...data})
  }).then(r => r.json());

function renderCart(cart){
  const ul = document.getElementById('cartList');
  ul.innerHTML = '';
  (cart.items || []).forEach(it => {
    const li = document.createElement('li');
    li.className = 'row';
    li.innerHTML = `
      <span class="name">${it.name}<br><span class="muted">${it.qty} × ${it.price} BDT</span></span>
      <span>
        <button class="tinybtn" data-dec="${it.id}">−</button>
        <button class="tinybtn" data-inc="${it.id}">+</button>
        <button class="tinybtn" data-del="${it.id}">✕</button>
      </span>
    `;
    ul.appendChild(li);
  });
  document.getElementById('cartTotal').textContent = (cart.total || '0.00') + ' BDT';
}

function refresh(){ api('list').then(res => { if(res.ok) renderCart(res.cart); }); }

document.addEventListener('click', (e) => {
  const add = e.target.closest('[data-add]');
  if (add){
    const id = add.getAttribute('data-add');
    const qty = document.getElementById('qty-'+id)?.value || 1;
    api('add', {id, qty}).then(res => { if(res.ok) renderCart(res.cart); });
  }
  const inc = e.target.closest('[data-inc]');
  if (inc){
    const id = inc.getAttribute('data-inc');
    api('add', {id, qty: 1}).then(res => { if(res.ok) renderCart(res.cart); });
  }
  const dec = e.target.closest('[data-dec]');
  if (dec){
    const id = dec.getAttribute('data-dec');
    // fetch current list to know qty, then reduce by 1
    api('list').then(res => {
      if(!res.ok) return;
      const item = (res.cart.items||[]).find(x=>String(x.id)===String(id));
      const newQty = Math.max(0, (item? parseInt(item.qty,10):1) - 1);
      api('update', {id, qty:newQty}).then(r => { if(r.ok) renderCart(r.cart); });
    });
  }
  const del = e.target.closest('[data-del]');
  if (del){
    const id = del.getAttribute('data-del');
    api('remove', {id}).then(res => { if(res.ok) renderCart(res.cart); });
  }
});

document.getElementById('clearCart').addEventListener('click', () => {
  api('clear').then(res => { if(res.ok) renderCart(res.cart); });
});

refresh();
</script>

</body>
</html>
