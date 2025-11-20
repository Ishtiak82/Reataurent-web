<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

// If already logged in, route by role
if (!empty($_SESSION['user_id'])) {
  if (($_SESSION['role'] ?? 'user') === 'admin') {
    header('Location: admin.php');
  } else {
    header('Location: index.php');
  }
  exit;
}

$error = '';
$justRegistered = isset($_GET['registered']);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $identity = trim($_POST['username'] ?? ''); // username or email
  $password = $_POST['password'] ?? '';

  if ($identity === '' || $password === '') {
    $error = 'Please enter username/email and password.';
  } else {
    $q = $pdo->prepare(
      'SELECT id, username, fullname, email, phone, role, password_hash
       FROM users
       WHERE username = :u OR email = :e
       LIMIT 1'
    );
    $q->execute([':u' => $identity, ':e' => $identity]);
    $user = $q->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
      session_regenerate_id(true);
      $_SESSION['user_id']  = (int)$user['id'];
      $_SESSION['username'] = $user['username'] ?? '';
      $_SESSION['fullname'] = $user['fullname'] ?? '';
      $_SESSION['email']    = $user['email'] ?? '';
      $_SESSION['phone']    = $user['phone'] ?? '';
      $_SESSION['role']     = $user['role'] ?? 'user';

      if (($_SESSION['role'] ?? 'user') === 'admin') {
        header('Location: admin.php');
      } else {
        header('Location: index.php');
      }
      exit;
    } else {
      $error = 'Invalid credentials.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>Login - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    /* Page layout: header / main / footer */
    html, body { height: 100%; }
    body{
      margin:0;
      min-height:100vh;
      display:grid;
      grid-template-rows: auto 1fr auto; /* header, main (fills), footer */
      background:#f7f8fa;
    }

    /* Center the card inside the main area */
    main.login-container{
      display:grid;
      place-items:center; /* perfect vertical + horizontal centering */
      padding: clamp(16px, 6vh, 48px) 16px;
    }

    /* Card */
    .login-box{
      background:#fff;
      padding:2rem;
      border-radius:12px;
      max-width:460px;
      width:100%;
      box-shadow:0 10px 30px rgba(0,0,0,.08);
    }
    .login-box h2{margin:0 0 1.25rem}

    /* Form */
    .form-group{margin-bottom:1rem}
    .form-group label{display:block;font-weight:600;margin-bottom:.35rem}
    .form-group input{
      width:100%;
      padding:.75rem;
      border:1px solid #ddd;
      border-radius:8px;
      font-size:1rem;
      background:#fff;
    }

    /* Buttons */
    .btn-primary{
      width:100%;
      padding:.9rem 1rem;
      border:0;
      border-radius:8px;
      font-weight:700;
      cursor:pointer;
      background:#d4af37;
      color:#111;
    }
    .btn-primary:hover{filter:brightness(.95)}
    .btn-secondary{
      display:block;
      text-align:center;
      margin-top:.75rem;
      padding:.75rem 1rem;
      border-radius:8px;
      border:2px solid #d4af37;
      color:#d4af37;
      text-decoration:none;
      font-weight:600;
    }
    .btn-secondary:hover{background:#d4af37;color:#111}

    /* Alerts */
    .success,.error{
      padding:.85rem 1rem;
      border-radius:8px;
      margin:.75rem 0;
      font-weight:600
    }
    .success{background:#e8f6ee;color:#176a3a;border:1px solid #c7ead5}
    .error{background:#fdeaea;color:#8b1e1e;border:1px solid #f5c7c7}

    /* Footer look (works with sticky-bottom partial too) */
    footer{padding:1.25rem 0;text-align:center;color:#fff;background:#2c3e50}
  </style>
</head>
<body>

<header>
  <?php require __DIR__ . '/partials/nav.php'; ?>
</header>

<main class="login-container">
  <div class="login-box">
    <h2>Login to Your Account</h2>

    <?php if ($justRegistered): ?>
      <div class="success">Registration successful. You can log in now.</div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="form-group">
        <label for="username">Username or Email</label>
        <input
          type="text"
          id="username"
          name="username"
          value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
          required
          autocomplete="username"
        />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          required
          autocomplete="current-password"
        />
      </div>

      <button class="btn-primary" type="submit">Login</button>
    </form>

    <a href="registration.php" class="btn-secondary">Create an account</a>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
