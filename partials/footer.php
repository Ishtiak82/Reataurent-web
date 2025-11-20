<?php declare(strict_types=1); ?>
<style>


/* Sticky layout: header | main | footer */
html, body { height: 100%; }
body {
  min-height: 100dvh;
  display: grid;
  grid-template-rows: auto 1fr auto; /* header, content, footer */
}

/* Footer look */
.site-footer {
  background: #2c3e50;
  color: #fff;
  border-top: 1px solid rgba(255,255,255,.08);
  text-align: center;
  padding: 16px 20px;
}

/* (Optional) keep top toolbars single-line */
.subnav, .toolbar { flex-wrap: nowrap; }

  /* Sticky footer layout (safe to include once via the footer partial) */
  html, body { height: 100%; }
  body {
    min-height: 100svh;          /* handles mobile dynamic viewport */
    display: flex;
    flex-direction: column;
  }
  /* Footer styles */
  .site-footer {
    margin-top: auto;            /* pushes footer to the bottom */
    background: #2c3e50;
    color: #fff;
    border-top: 1px solid rgba(255,255,255,.08);
  }
  .site-footer .inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 16px 20px;
    text-align: center;
  }


  
</style>

<?php // partials/footer.php (no <style> here) ?>
<footer class="site-footer">
  <div class="container">
    <p>&copy; <?= date('Y'); ?> Fusion of Flavours. All rights reserved.</p>
  </div>
</footer>

